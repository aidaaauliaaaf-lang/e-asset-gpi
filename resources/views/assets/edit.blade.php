
@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Edit Aset</h2>
        <p class="text-muted mb-0">Perbarui data dan foto aset</p>
    </div>

    <a href="{{ route('assets.show', $asset) }}" class="btn btn-secondary">
        ← Kembali
    </a>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa data berikut:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card shadow-sm border-0">

    <div class="card-header bg-dark text-white">
        <strong>Form Edit Data Aset</strong>
    </div>

    <div class="card-body">

        <form action="{{ route('assets.update', $asset) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="row g-3">

                {{-- Jenis Aset --}}
                <div class="col-md-6">
                    <label class="form-label">
                        Jenis Aset <span class="text-danger">*</span>
                    </label>

                    <select name="jenis_aset" class="form-select" required>
                        <option value="bergerak"
                            @selected(old('jenis_aset', $asset->jenis_aset) === 'bergerak')>
                            Aset Bergerak
                        </option>

                        <option value="tidak_bergerak"
                            @selected(old('jenis_aset', $asset->jenis_aset) === 'tidak_bergerak')>
                            Aset Tidak Bergerak
                        </option>
                    </select>
                </div>

                {{-- Kode Aset --}}
                <div class="col-md-6">
                    <label class="form-label">
                        Kode Aset <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="kode_aset"
                           class="form-control"
                           value="{{ old('kode_aset', $asset->kode_aset) }}"
                           required>
                </div>

                {{-- Nama Aset --}}
                <div class="col-md-6">
                    <label class="form-label">
                        Nama Aset <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="nama_aset"
                           class="form-control"
                           value="{{ old('nama_aset', $asset->nama_aset) }}"
                           required>
                </div>

                {{-- Kategori --}}
                <div class="col-md-6">
                    <label class="form-label">
                        Kategori <span class="text-danger">*</span>
                    </label>

                    <select name="kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori Aset --</option>

                        @foreach($kategoriAset as $kategori)
                            <option value="{{ $kategori }}"
                                @selected(old('kategori', $asset->kategori) === $kategori)>
                                {{ $kategori }}
                            </option>
                        @endforeach

                    </select>
                </div>

                {{-- Tanggal Pembelian --}}
                <div class="col-md-6">
                    <label class="form-label">Tanggal Pembelian</label>

                    <input type="date"
                           name="tanggal_pembelian"
                           class="form-control"
                           value="{{ old('tanggal_pembelian', optional($asset->tanggal_pembelian)->format('Y-m-d')) }}">
                </div>

                {{-- Lokasi --}}
                <div class="col-md-6">
                    <label class="form-label">Lokasi</label>

                    <input type="text"
                           name="lokasi"
                           class="form-control"
                           value="{{ old('lokasi', $asset->lokasi) }}">
                </div>

                {{-- Divisi --}}
                <div class="col-md-6">
                    <label class="form-label">Divisi</label>

                    <select name="divisi" class="form-select">
                        <option value="">-- Pilih Divisi --</option>

                        @foreach([
                            'Produksi/Pabrik',
                            'Logistik Legok Lama',
                            'Admin Marketing',
                            'Keamanan',
                            'Finance/Accounting',
                            'Logistik Pabrik',
                            'Proyek',
                            'Sale/Marketing',
                            'IT',
                            'Marketing Infrastruktur',
                            'Marketing Project',
                            'Purchasing',
                            'Graphic Design',
                            'Marketing Swasta',
                            'Admin Gudang',
                            'General Affair',
                            'HRD',
                            'Logistik',
                            'QualIty Control',
                            'Kebersihan',
                            'Multimedia'
                        ] as $divisi)

                            <option value="{{ $divisi }}"
                                @selected(old('divisi', $asset->divisi) === $divisi)>
                                {{ $divisi }}
                            </option>

                        @endforeach
                    </select>
                </div>

                {{-- Penanggung Jawab --}}
                <div class="col-md-6">
                    <label class="form-label">Penanggung Jawab</label>

                    <input type="text"
                           name="penanggung_jawab"
                           class="form-control"
                           value="{{ old('penanggung_jawab', $asset->penanggung_jawab) }}">
                </div>

                {{-- Kondisi --}}
                <div class="col-md-6">
                    <label class="form-label">
                        Kondisi <span class="text-danger">*</span>
                    </label>

                    <select name="kondisi" class="form-select" required>
                        <option value="Baik"
                            @selected(old('kondisi', $asset->kondisi) === 'Baik')>
                            Baik
                        </option>

                        <option value="Rusak Ringan"
                            @selected(old('kondisi', $asset->kondisi) === 'Rusak Ringan')>
                            Rusak Ringan
                        </option>

                        <option value="Rusak Berat"
                            @selected(old('kondisi', $asset->kondisi) === 'Rusak Berat')>
                            Rusak Berat
                        </option>
                    </select>
                </div>

                {{-- Status --}}
                <div class="col-md-6">
                    <label class="form-label">
                        Status <span class="text-danger">*</span>
                    </label>

                    <select name="status" class="form-select" required>
                        <option value="Aktif"
                            @selected(old('status', $asset->status) === 'Aktif')>
                            Aktif
                        </option>

                        <option value="Tidak Aktif"
                            @selected(old('status', $asset->status) === 'Tidak Aktif')>
                            Tidak Aktif
                        </option>
                    </select>
                </div>

                {{-- Foto Aset Saat Ini --}}
                <div class="col-12">
                    <hr>
                    <h5 class="fw-bold mb-3">Foto Aset</h5>

                    <label class="form-label">Foto Saat Ini</label>

                    <div class="mb-3">
                        @if($asset->foto && Storage::disk('public')->exists($asset->foto))
                            <img
                                src="{{ asset('storage/' . $asset->foto) }}"
                                alt="Foto {{ $asset->nama_aset }}"
                                id="fotoPreview"
                                class="img-thumbnail"
                                style="width: 220px; height: 180px; object-fit: contain;"
                            >
                        @else
                            <div id="fotoKosong"
                                 class="border rounded d-flex flex-column align-items-center justify-content-center text-muted"
                                 style="width: 220px; height: 180px;">
                                <i class="bi bi-image fs-1"></i>
                                <span class="small">Belum ada foto aset</span>
                            </div>

                            <img
                                src=""
                                alt="Preview foto baru"
                                id="fotoPreview"
                                class="img-thumbnail d-none"
                                style="width: 220px; height: 180px; object-fit: contain;"
                            >
                        @endif
                    </div>

                    <label class="form-label">Ganti Foto Aset</label>

                    <input
                        type="file"
                        name="foto"
                        id="foto"
                        class="form-control"
                        accept="image/jpeg,image/png,image/webp"
                    >

                    <small class="text-muted">
                        Pilih foto baru jika ingin mengganti foto lama.
                        Format JPG, PNG, atau WEBP; maksimal 2 MB.
                    </small>
                </div>

                {{-- Keterangan --}}
                <div class="col-12">
                    <label class="form-label">Keterangan</label>

                    <textarea name="keterangan"
                              class="form-control"
                              rows="4">{{ old('keterangan', $asset->keterangan) }}</textarea>
                </div>

            </div>

            <hr>

            {{-- Tombol --}}
            <div class="d-flex justify-content-end gap-2">

                <a href="{{ route('assets.show', $asset) }}"
                   class="btn btn-secondary">
                    Batal
                </a>

                <button type="submit" class="btn btn-dark">
                    <i class="bi bi-save me-1"></i>
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const inputFoto = document.getElementById('foto');
    const preview = document.getElementById('fotoPreview');
    const fotoKosong = document.getElementById('fotoKosong');

    inputFoto.addEventListener('change', function (event) {

        const file = event.target.files[0];

        if (!file) {
            return;
        }

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Format foto harus JPG, PNG, atau WEBP.');
            inputFoto.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            inputFoto.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (e) {
            preview.src = e.target.result;
            preview.classList.remove('d-none');

            if (fotoKosong) {
                fotoKosong.classList.add('d-none');
            }
        };

        reader.readAsDataURL(file);
    });

});
</script>
@endpush
