<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    /**
     * Daftar jenis laporan.
     */
    private function reportTypes()
    {
        return [
            'aset' => [
                'title' => 'Laporan Data Aset',
                'table' => 'assets',
                'date_column' => 'tanggal_pembelian',
                'filename' => 'laporan-data-aset.pdf',
            ],

            'mutasi' => [
                'title' => 'Laporan Mutasi Aset',
                'table' => 'asset_mutations',
                'date_column' => 'created_at',
                'filename' => 'laporan-mutasi-aset.pdf',
            ],

            'pemeliharaan' => [
                'title' => 'Laporan Maintenance Aset',
                'table' => 'maintenances',
                'date_column' => 'created_at',
                'filename' => 'laporan-maintenance-aset.pdf',
            ],
        ];
    }

    /**
     * Membuat query laporan beserta filter tanggal.
     */
    private function buildReportQuery(
        string $table,
        string $dateColumn,
        ?string $dari,
        ?string $sampai
    ) {
        if (!Schema::hasTable($table)) {
            abort(404, "Tabel {$table} tidak ditemukan.");
        }

        $columns = Schema::getColumnListing($table);

        $query = DB::table($table);

        if (in_array($dateColumn, $columns, true)) {
            if ($dari) {
                $query->whereDate($dateColumn, '>=', $dari);
            }

            if ($sampai) {
                $query->whereDate($dateColumn, '<=', $sampai);
            }

            $query->orderByDesc($dateColumn);
        } elseif ($dari || $sampai) {
            abort(
                422,
                "Kolom tanggal {$dateColumn} tidak tersedia pada tabel {$table}."
            );
        }

        return [
            'query' => $query,
            'columns' => $columns,
        ];
    }

    /**
     * Menampilkan halaman laporan.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'jenis' => [
                'nullable',
                Rule::in(['aset', 'mutasi', 'pemeliharaan']),
            ],
            'dari' => ['nullable', 'date'],
            'sampai' => [
                'nullable',
                'date',
                'after_or_equal:dari',
            ],
        ]);

        $jenis = $validated['jenis'] ?? 'aset';
        $dari = $validated['dari'] ?? null;
        $sampai = $validated['sampai'] ?? null;

        $reports = $this->reportTypes();
        $report = $reports[$jenis];

        $rows = collect();
        $columns = [];
        $total = 0;
        $warning = null;

        $table = $report['table'];
        $dateColumn = $report['date_column'];

        if (!Schema::hasTable($table)) {
            $warning = "Tabel {$table} belum ditemukan di database.";
        } else {
            $columns = Schema::getColumnListing($table);

            if (!in_array($dateColumn, $columns, true)) {
                if ($dari || $sampai) {
                    $warning = "Kolom tanggal {$dateColumn} tidak ditemukan.";
                }

                $query = DB::table($table);
            } else {
                $query = DB::table($table);

                if ($dari) {
                    $query->whereDate($dateColumn, '>=', $dari);
                }

                if ($sampai) {
                    $query->whereDate($dateColumn, '<=', $sampai);
                }

                $query->orderByDesc($dateColumn);
            }

            $total = (clone $query)->count();

            $rows = $query->limit(500)->get();
        }

        // Statistik keseluruhan tanpa filter.
        $statistics = [
            'aset' => Schema::hasTable('assets')
                ? DB::table('assets')->count()
                : 0,

            'mutasi' => Schema::hasTable('asset_mutations')
                ? DB::table('asset_mutations')->count()
                : 0,

            'pemeliharaan' => Schema::hasTable('maintenances')
                ? DB::table('maintenances')->count()
                : 0,
        ];

        return view('reports.index', compact(
            'jenis',
            'dari',
            'sampai',
            'report',
            'rows',
            'columns',
            'total',
            'warning',
            'statistics'
        ));
    }

    /**
     * Download PDF sesuai jenis laporan dan filter tanggal.
     */
    public function downloadPdf(Request $request, string $jenis)
    {
        $validated = $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => [
                'nullable',
                'date',
                'after_or_equal:dari',
            ],
        ]);

        $reports = $this->reportTypes();

        if (!isset($reports[$jenis])) {
            abort(404, 'Jenis laporan tidak ditemukan.');
        }

        $report = $reports[$jenis];

        $dari = $validated['dari'] ?? null;
        $sampai = $validated['sampai'] ?? null;

        $result = $this->buildReportQuery(
            $report['table'],
            $report['date_column'],
            $dari,
            $sampai
        );

        $query = $result['query'];
        $columns = $result['columns'];

        // Hitung total setelah filter diterapkan.
        $total = (clone $query)->count();
<<<<<<< HEAD
=======

        // Ambil maksimal 500 data sesuai filter.
        $rows = $query->limit(500)->get();
>>>>>>> 32c7df8 (Fix filter tanggal laporan dan tampilan PDF)

        // Kolom yang tidak perlu di PDF (hemat memori, qr_code sama dengan kode_aset).
        $columns = array_values(array_diff($columns, ['qr_code', 'foto']));
        $rows = $query->select($columns)->limit(1000)->get();

        $pdf = new \FPDF('L', 'mm', 'A4');
        $pdf->SetAutoPageBreak(true, 12);
        $pdf->SetMargins(10, 10, 10);
        $pdf->AddPage();

        $txt = fn ($v) => iconv('UTF-8', 'windows-1252//TRANSLIT//IGNORE', (string) $v) ?: '';

        $pdf->SetFont('Helvetica', 'B', 14);
        $pdf->Cell(0, 7, $txt($report['title']), 0, 1, 'C');
        $pdf->SetFont('Helvetica', '', 9);
        $pdf->Cell(0, 5, $txt('PT Golden Piping Indonesia'), 0, 1, 'C');
        $pdf->Cell(0, 5, $txt('Periode: ' . ($dari ? date('d-m-Y', strtotime($dari)) : 'Semua tanggal')
            . ' sampai ' . ($sampai ? date('d-m-Y', strtotime($sampai)) : 'Sekarang')
            . '   |   Total data: ' . $total), 0, 1, 'C');
        $pdf->Ln(3);

        $hidden = ['id', 'created_at', 'updated_at', 'deleted_at', 'foto', 'qr_code'];
        $cols = array_values(array_filter($columns, fn ($c) => !in_array($c, $hidden, true)));
        $count = max(1, count($cols));
        $width = 277 / $count;
        $fontSize = $count > 10 ? 6 : ($count > 7 ? 7 : 8);
        $maxChars = max(6, (int) floor($width / ($fontSize * 0.2)));

        $header = function () use ($pdf, $cols, $width, $fontSize, $txt) {
            $pdf->SetFont('Helvetica', 'B', $fontSize);
            $pdf->SetFillColor(233, 236, 239);
            foreach ($cols as $c) {
                $pdf->Cell($width, 6, $txt(\Illuminate\Support\Str::limit(ucwords(str_replace('_', ' ', $c)), 24, '')), 1, 0, 'C', true);
            }
            $pdf->Ln();
            $pdf->SetFont('Helvetica', '', $fontSize);
        };

        $header();

        if ($rows->isEmpty()) {
            $pdf->Cell(277, 8, 'Tidak ada data laporan.', 1, 1, 'C');
        }

        foreach ($rows as $row) {
            if ($pdf->GetY() > 190) {
                $pdf->AddPage();
                $header();
            }
            foreach ($cols as $c) {
                $val = \Illuminate\Support\Str::limit((string) ($row->$c ?? '-'), $maxChars, '..');
                $pdf->Cell($width, 6, $txt($val), 1, 0, 'L');
            }
            $pdf->Ln();
        }

        $pdf->SetFont('Helvetica', 'I', 7);
        $pdf->Ln(2);
        $pdf->Cell(0, 4, $txt('Dokumen dibuat oleh Sistem Informasi E-Asset'), 0, 1, 'R');

        return response($pdf->Output('S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $report['filename'] . '"',
        ]);
    }

    /**
     * Kompatibilitas dengan route PDF aset lama.
     */
    public function asetPdf(Request $request)
    {
        return $this->downloadPdf($request, 'aset');
    }
}
