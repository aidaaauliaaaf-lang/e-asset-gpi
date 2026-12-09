<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class AssetController extends Controller
{
    /**
     * Daftar kategori aset.
     */
    private const KATEGORI_ASET = [
        'Perangkat IT & Elektronik',
        'Elektronik Kantor & Tata Udara (HVAC)',
        'Furnitur & Perlengkapan Kantor',
        'Mesin Proyek & Produksi',
        'Peralatan Kerja & Alat Ukur',
    ];

    /**
     * Menampilkan daftar aset.
     */
    public function index(Request $request)
    {
        $query = Asset::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('kode_aset', 'like', "%{$search}%")
                    ->orWhere('nama_aset', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%")
                    ->orWhere('divisi', 'like', "%{$search}%");
            });
        }

        $assets = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('assets.index', compact('assets'));
    }

    /**
     * Form tambah aset.
     */
    public function create()
    {
        return view('assets.create', [
            'kategoriAset' => self::KATEGORI_ASET,
        ]);
    }

    /**
     * Menyimpan aset baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_aset' => [
                'required',
                Rule::in(['bergerak', 'tidak_bergerak']),
            ],

            'kode_aset' => [
                'required',
                'string',
                'max:255',
                'unique:assets,kode_aset',
            ],

            'nama_aset' => 'required|string|max:255',

            'kategori' => [
                'required',
                Rule::in(self::KATEGORI_ASET),
            ],

            'tanggal_pembelian' => 'nullable|date',
            'lokasi' => 'nullable|string|max:255',
            'divisi' => 'nullable|string|max:255',
            'penanggung_jawab' => 'nullable|string|max:255',

            'kondisi' => [
                'required',
                Rule::in([
                    'Baik',
                    'Rusak Ringan',
                    'Rusak Berat',
                ]),
            ],

            'status' => [
                'required',
                Rule::in(['Aktif', 'Tidak Aktif']),
            ],

            'keterangan' => 'nullable|string',

            // Maksimal ukuran foto 5 MB.
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        // QR Code mengikuti kode aset yang diinput Admin.
        $validated['qr_code'] = $validated['kode_aset'];

        // Upload foto aset.
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')
                ->store('assets', 'public');
        }

        Asset::create($validated);

        return redirect()->route('assets.index')
            ->with(
                'success',
                'Data aset berhasil ditambahkan dengan kode: '
                . $validated['kode_aset']
            );
    }

    /**
     * Menampilkan detail aset.
     */
    public function show(Asset $asset)
    {
        return view('assets.show', compact('asset'));
    }

    /**
     * Form edit aset.
     */
    public function edit(Asset $asset)
    {
        return view('assets.edit', [
            'asset' => $asset,
            'kategoriAset' => self::KATEGORI_ASET,
        ]);
    }

    /**
     * Memperbarui data aset.
     */
    public function update(Request $request, Asset $asset)
    {
        $validated = $request->validate([
            'jenis_aset' => [
                'required',
                Rule::in(['bergerak', 'tidak_bergerak']),
            ],

            'kode_aset' => [
                'required',
                'string',
                'max:255',
                Rule::unique('assets', 'kode_aset')
                    ->ignore($asset->id),
            ],

            'nama_aset' => 'required|string|max:255',

            'kategori' => [
                'required',
                Rule::in(self::KATEGORI_ASET),
            ],

            'tanggal_pembelian' => 'nullable|date',
            'lokasi' => 'nullable|string|max:255',
            'divisi' => 'nullable|string|max:255',
            'penanggung_jawab' => 'nullable|string|max:255',

            'kondisi' => [
                'required',
                Rule::in([
                    'Baik',
                    'Rusak Ringan',
                    'Rusak Berat',
                ]),
            ],

            'status' => [
                'required',
                Rule::in(['Aktif', 'Tidak Aktif']),
            ],

            'keterangan' => 'nullable|string',

            // Maksimal ukuran foto 5 MB.
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        // QR Code mengikuti kode aset terbaru.
        $validated['qr_code'] = $validated['kode_aset'];

        // Mengganti foto jika ada foto baru.
        if ($request->hasFile('foto')) {

            if ($asset->foto) {
                Storage::disk('public')->delete($asset->foto);
            }

            $validated['foto'] = $request->file('foto')
                ->store('assets', 'public');
        }

        $asset->update($validated);

        return redirect()->route('assets.index')
            ->with('success', 'Data aset berhasil diperbarui.');
    }

    /**
     * Menghapus aset.
     */
    public function destroy(Asset $asset)
    {
        if ($asset->foto) {
            Storage::disk('public')->delete($asset->foto);
        }

        $asset->delete();

        return redirect()->route('assets.index')
            ->with('success', 'Data aset berhasil dihapus.');
    }
}
