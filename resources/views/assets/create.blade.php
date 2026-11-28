
@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Tambah Aset</h2>
        <p class="text-muted mb-0">Tambahkan data aset baru</p>
    </div>
    <a href="{{ route('assets.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali data berikut:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('assets.store') }}" method="POST"
              enctype="multipart/form-data">
            @csrf

            <div class="row g-3">

                {{-- Jenis Aset --}}
                <div class="col-md-6">
                    <label class="form-label">Jenis Aset *</label>
                    <select name="jenis_aset" id="jenis_aset"
                            class="form-select" required>
                        <option value="">-- Pilih Jenis Aset --</option>
                        <option value="bergerak"
                            @selected(old('jenis_aset') === 'bergerak')>
                            Aset Bergerak
                        </option>
                        <option value="tidak_bergerak"
                            @selected(old('jenis_aset') === 'tidak_bergerak')>
                            Aset Tidak Bergerak
                        </option>
                    </select>
                </div>

                {{-- Preview Kode Aset --}}
                <div class="col-md-6">
                    <label class="form-label">Kode Aset</label>
                    <input type="text"
                           id="kode_aset_preview"
                           class="form-control"
                           value="Pilih jenis aset terlebih dahulu"
                           readonly>
                    <small class="text-muted">
                        Kode dibuat otomatis saat data disimpan.
                    </small>
                </div>

                {{-- Nama Aset --}}
                <div class="col-md-6">
                    <label class="form-label">Nama Aset *</label>
                    <input type="text"
                           name="nama_aset"
                           class="form-control"
                           value="{{ old('nama_aset') }}"
                           placeholder="Masukkan nama aset"
                           required>
                </div>

                {{-- Kategori Dropdown --}}
                <div class="col-md-6">
                    <label class="form-label">Kategori *</label>
                    <select name="kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori Aset --</option>

                        @foreach($kategoriAset as $kategori)
                            <option value="{{ $kategori }}"
                                @selected(old('kategori') === $kategori)>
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
                           value="{{ old('tanggal_pembelian') }}">
                </div>

                {{-- Lokasi --}}
                <div class="col-md-6">
                    <label class="form-label">Lokasi</label>
                    <input type="text"
                           name="lokasi"
                           class="form-control"
                           value="{{ old('lokasi') }}"
                           placeholder="Masukkan lokasi aset">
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
                                @selected(old('divisi') === $divisi)>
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
                           value="{{ old('penanggung_jawab') }}"
                           placeholder="Masukkan nama penanggung jawab">
                </div>

                {{-- Kondisi --}}
                <div class="col-md-6">
                    <label class="form-label">Kondisi *</label>
                    <select name="kondisi" class="form-select" required>
                        <option value="Baik"
                            @selected(old('kondisi', 'Baik') === 'Baik')>
                            Baik
                        </option>
                        <option value="Rusak Ringan"
                            @selected(old('kondisi') === 'Rusak Ringan')>
                            Rusak Ringan
                        </option>
                        <option value="Rusak Berat"
                            @selected(old('kondisi') === 'Rusak Berat')>
                            Rusak Berat
                        </option>
                    </select>
                </div>

                {{-- Status --}}
                <div class="col-md-6">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-select" required>
                        <option value="Aktif"
                            @selected(old('status', 'Aktif') === 'Aktif')>
                            Aktif
                        </option>
                        <option value="Tidak Aktif"
                            @selected(old('status') === 'Tidak Aktif')>
                            Tidak Aktif
                        </option>
                    </select>
                </div>

                {{-- Foto Aset --}}
                <div class="col-12">
                    <label class="form-label">Foto Aset</label>
                    <input type="file"
                           name="foto"
                           class="form-control"
                           accept="image/jpeg,image/png,image/webp">
                    <small class="text-muted">
                        Format JPG, PNG, atau WEBP; maksimal 2 MB.
                    </small>
                </div>

                {{-- Keterangan --}}
                <div class="col-12">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan"
                              class="form-control"
                              rows="3"
                              placeholder="Tambahkan keterangan aset">{{ old('keterangan') }}</textarea>
                </div>

            </div>

            {{-- Tombol --}}
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-dark">
                    <i class="bi bi-save me-1"></i>
                    Simpan Aset
                </button>

                <a href="{{ route('assets.index') }}"
                   class="btn btn-outline-secondary">
                    Batal
                </a>
            </div>

        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const jenisAset = document.getElementById('jenis_aset');
    const preview = document.getElementById('kode_aset_preview');

    function updateKodePreview() {
        if (jenisAset.value === 'bergerak') {
            preview.value = 'GPI-BRG-XXX (Otomatis)';
        } else if (jenisAset.value === 'tidak_bergerak') {
            preview.value = 'GPI-TBG-XXX (Otomatis)';
        } else {
            preview.value = 'Pilih jenis aset terlebih dahulu';
        }
    }

    jenisAset.addEventListener('change', updateKodePreview);
    updateKodePreview();
});
</script>
@endpush
