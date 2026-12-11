<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $report['title'] ?? 'Laporan E-Asset' }}</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px 25px 35px 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #222;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
            border-bottom: 2px solid #222;
            padding-bottom: 10px;
        }

        .company {
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .report-title {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .period {
            font-size: 9px;
        }

        .information {
            margin-bottom: 12px;
            font-size: 9px;
            line-height: 1.6;
        }

        table {
            width: 100%;
<<<<<<< HEAD
            table-layout: fixed;
=======
            border-collapse: collapse;
            table-layout: auto;
>>>>>>> 32c7df8 (Fix filter tanggal laporan dan tampilan PDF)
        }

        th, td {
            border: 1px solid #555;
<<<<<<< HEAD
            padding: 3px; font-size: 8px;
            text-align: left;
            vertical-align: top;
=======
            padding: 5px 4px;
            vertical-align: middle;
>>>>>>> 32c7df8 (Fix filter tanggal laporan dan tampilan PDF)
            word-wrap: break-word;
        }

        th {
            background-color: #e9ecef;
            text-align: center;
            font-weight: bold;
        }

<<<<<<< HEAD
=======
        td {
            font-size: 8px;
        }

        .center {
            text-align: center;
        }

        .footer {
            margin-top: 12px;
            text-align: right;
            font-size: 8px;
            font-style: italic;
        }

>>>>>>> 32c7df8 (Fix filter tanggal laporan dan tampilan PDF)
        .empty {
            text-align: center;
            padding: 20px;
        }

        .page-number {
            position: fixed;
            bottom: -20px;
            left: 0;
            right: 0;
            text-align: right;
            font-size: 8px;
        }
    </style>
</head>

<body>

@php
    // Kolom yang tidak perlu dicetak.
    $displayColumns = array_values(array_filter(
        $columns,
        fn($column) => !in_array($column, [
            'id',
            'created_at',
            'updated_at',
            'deleted_at',
            'foto',
            'dokumen'
        ], true)
    ));

    // Nama kolom untuk PDF.
    $columnLabels = [
        'kode_aset' => 'Kode Aset',
        'jenis_aset' => 'Jenis Aset',
        'nama_aset' => 'Nama Aset',
        'tanggal_pembelian' => 'Tanggal Pembelian',
        'kategori' => 'Kategori',
        'lokasi' => 'Lokasi',
        'divisi' => 'Divisi',
        'penanggung_jawab' => 'Penanggung Jawab',
        'kondisi' => 'Kondisi',
        'status' => 'Status',
        'qr_code' => 'QR Code',
        'keterangan' => 'Keterangan',

        'asset_id' => 'ID Aset',
        'lokasi_asal' => 'Lokasi Asal',
        'lokasi_tujuan' => 'Lokasi Tujuan',
        'divisi_asal' => 'Divisi Asal',
        'divisi_tujuan' => 'Divisi Tujuan',
        'penanggung_jawab_lama' => 'Penanggung Jawab Lama',
        'penanggung_jawab_baru' => 'Penanggung Jawab Baru',
        'tanggal_mutasi' => 'Tanggal Mutasi',

        'tanggal_maintenance' => 'Tanggal Maintenance',
        'tanggal_pemeliharaan' => 'Tanggal Maintenance',
        'jenis_maintenance' => 'Jenis Maintenance',
        'jenis_pemeliharaan' => 'Jenis Maintenance',
        'tanggal_maintenance_berikutnya' => 'Maintenance Berikutnya',
    ];

    // Format periode laporan.
    if ($dari && $sampai) {
        $periode = \Carbon\Carbon::parse($dari)->format('d-m-Y')
            . ' sampai '
            . \Carbon\Carbon::parse($sampai)->format('d-m-Y');
    } elseif ($dari) {
        $periode = 'Mulai '
            . \Carbon\Carbon::parse($dari)->format('d-m-Y');
    } elseif ($sampai) {
        $periode = 'Sampai '
            . \Carbon\Carbon::parse($sampai)->format('d-m-Y');
    } else {
        $periode = 'Semua tanggal';
    }

    $tanggalCetak = now()->format('d-m-Y H:i');
@endphp

    {{-- HEADER --}}
    <div class="header">
        <div class="company">
            PT GOLDEN PIPING INDONESIA
        </div>

        <div class="report-title">
            {{ $report['title'] ?? 'Laporan E-Asset' }}
        </div>

        <div class="period">
            Periode: {{ $periode }}
            &nbsp; | &nbsp;
            Total Data: {{ number_format($total, 0, ',', '.') }}
        </div>
    </div>

    {{-- INFORMASI LAPORAN --}}
    <div class="information">
        <strong>Tanggal Cetak:</strong>
        {{ $tanggalCetak }}
        <br>

        <strong>Jenis Laporan:</strong>
        {{ $report['title'] ?? '-' }}
        <br>

        <strong>Periode Filter:</strong>
        {{ $periode }}
        <br>

        <strong>Total Data:</strong>
        {{ number_format($total, 0, ',', '.') }} data
    </div>

    {{-- TABEL LAPORAN --}}
    <table>
        <thead>
            <tr>
                <th width="25px">No</th>

                @foreach($displayColumns as $column)
                    <th>
                        {{ $columnLabels[$column] ?? ucwords(str_replace('_', ' ', $column)) }}
                    </th>
                @endforeach
            </tr>
        </thead>

        <tbody>
            @forelse($rows as $index => $row)
                <tr>
<<<<<<< HEAD
                    @foreach ($columns as $column)
                        @if (!in_array($column, ['id', 'created_at', 'updated_at', 'deleted_at', 'foto']))
                            <td>
                                {{ \Illuminate\Support\Str::limit((string) ($row->$column ?? '-'), 60) }}
                            </td>
                        @endif
=======
                    <td class="center">
                        {{ $index + 1 }}
                    </td>

                    @foreach($displayColumns as $column)
                        @php
                            $value = $row->{$column} ?? null;
                        @endphp

                        <td>
                            @if($value === null || $value === '')
                                -

                            @elseif(
                                str_contains($column, 'tanggal') ||
                                str_ends_with($column, '_at')
                            )
                                {{ \Carbon\Carbon::parse($value)->format('d-m-Y') }}

                            @else
                                {{ is_scalar($value) ? $value : json_encode($value) }}
                            @endif
                        </td>
>>>>>>> 32c7df8 (Fix filter tanggal laporan dan tampilan PDF)
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td
                        colspan="{{ count($displayColumns) + 1 }}"
                        class="empty"
                    >
                        Tidak ada data untuk periode yang dipilih.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- FOOTER --}}
    <div class="footer">
        Dokumen dibuat oleh Sistem Informasi E-Asset
        <br>
        PT Golden Piping Indonesia
    </div>

</body>
</html>
