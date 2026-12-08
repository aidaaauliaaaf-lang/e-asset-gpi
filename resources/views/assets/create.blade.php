
@extends('layouts.app')

@section('content')

{{-- HEADER HALAMAN --}}
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1">Tambah Aset</h2>
        <p class="text-muted mb-0">
            Tambahkan data aset baru PT Golden Piping Indonesia.
        </p>
    </div>

    <a href="{{ route('assets.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        Kembali
    </a>
</div>

{{-- ERROR VALIDASI --}}
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>
            <i class="bi bi-exclamation-circle-fill me-1"></i>
            Periksa kembali data berikut:
        </strong>

        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

        <button type="button" class="btn-close"
                data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- FORM TAMBAH ASET --}}
<div class="card border-0 shadow-sm">

    <div class="card-header bg-white py-3">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-3 d-flex align-items-center justify-content-center"
                 style="width:45px;height:45px;background:#FCE7E7;color:#D71920;">
                <i class="bi bi-box-seam-fill fs-4"></i>
            </div>

            <div>
                <h5 class="fw-bold mb-1">Informasi Aset</h5>
                <small class="text-muted">
                    Lengkapi identitas dan informasi aset perusahaan.
                </small>
            </div>
        </div>
    </div>

    <div class="card-body p-4">

        <form action="{{ route('assets.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            {{-- IDENTITAS ASET --}}
            <h6 class="fw-bold mb-3"
                style="color:#D71920;font-size:12px;letter-spacing:1px;">
                <i class="bi bi-card-list me-1"></i>
                IDENTITAS ASET
            </h6>

            <div class="row g-3">

                {{-- JENIS ASET --}}
                <div class="col-md-6">
                    <label for="jenis_aset" class="form-label fw-semibold">
                        Jenis Aset <span class="text-danger">*</span>
                    </label>

                    <select id="jenis_aset"
                            name="jenis_aset"
                            class="form-select @error('jenis_aset') is-invalid @enderror"
                            required>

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

                    @error('jenis_aset')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- KODE ASET --}}
                <div class="col-md-6">
                    <label for="kode_aset" class="form-label fw-semibold">
                        Kode Aset <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           id="kode_aset"
                           name="kode_aset"
                           class="form-control @error('kode_aset') is-invalid @enderror"
                           value="{{ old('kode_aset') }}"
                           placeholder="Contoh: GPI-BRG-001"
                           maxlength="255"
                           required>

                    @error('kode_aset')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <small class="text-muted">
                        Masukkan kode secara manual dan pastikan tidak sama dengan aset lain.
                    </small>
                </div>

                {{-- NAMA ASET --}}
                <div class="col-md-6">
                    <label for="nama_aset" class="form-label fw-semibold">
                        Nama Aset <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           id="nama_aset"
                           name="nama_aset"
                           class="form-control @error('nama_aset') is-invalid @enderror"
                           value="{{ old('nama_aset') }}"
                           placeholder="Masukkan nama aset"
                           maxlength="255"
                           required>

                    @error('nama_aset')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- KATEGORI --}}
                <div class="col-md-6">
                    <label for="kategori" class="form-label fw-semibold">
                        Kategori <span class="text-danger">*</span>
                    </label>

                    <select id="kategori"
                            name="kategori"
                            class="form-select @error('kategori') is-invalid @enderror"
                            required>

                        <option value="">-- Pilih Kategori Aset --</option>

                        @foreach($kategoriAset as $kategori)
                            <option value="{{ $kategori }}"
                                @selected(old('kategori') === $kategori)>
                                {{ $kategori }}
                            </option>
                        @endforeach

                    </select>

                    @error('kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- TANGGAL PEMBELIAN --}}
                <div class="col-md-6">
                    <label for="tanggal_pembelian" class="form-label fw-semibold">
                        Tanggal Pembelian
                    </label>

                    <input type="date"
                           id="tanggal_pembelian"
                           name="tanggal_pembelian"
                           class="form-control @error('tanggal_pembelian') is-invalid @enderror"
                           value="{{ old('tanggal_pembelian') }}">

                    @error('tanggal_pembelian')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- LOKASI --}}
                <div class="col-md-6">
                    <label for="lokasi" class="form-label fw-semibold">
                        Lokasi
                    </label>

                    <input type="text"
                           id="lokasi"
                           name="lokasi"
                           class="form-control @error('lokasi') is-invalid @enderror"
                           value="{{ old('lokasi') }}"
                           placeholder="Masukkan lokasi aset">

                    @error('lokasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- DIVISI --}}
                <div class="col-md-6">
                    <label for="divisi" class="form-label fw-semibold">
                        Divisi
                    </label>

                    <select id="divisi"
                            name="divisi"
                            class="form-select @error('divisi') is-invalid @enderror">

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

                    @error('divisi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- PENANGGUNG JAWAB --}}
                <div class="col-md-6">
                    <label for="penanggung_jawab" class="form-label fw-semibold">
                        Penanggung Jawab
                    </label>

                    <input type="text"
                           id="penanggung_jawab"
                           name="penanggung_jawab"
                           class="form-control @error('penanggung_jawab') is-invalid @enderror"
                           value="{{ old('penanggung_jawab') }}"
                           placeholder="Masukkan nama penanggung jawab">

                    @error('penanggung_jawab')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr class="my-4">

            {{-- KONDISI DAN STATUS --}}
            <h6 class="fw-bold mb-3"
                style="color:#D71920;font-size:12px;letter-spacing:1px;">
                <i class="bi bi-clipboard-check me-1"></i>
                KONDISI DAN STATUS ASET
            </h6>

            <div class="row g-3">

                {{-- KONDISI --}}
                <div class="col-md-6">
                    <label for="kondisi" class="form-label fw-semibold">
                        Kondisi <span class="text-danger">*</span>
                    </label>

                    <select id="kondisi"
                            name="kondisi"
                            class="form-select @error('kondisi') is-invalid @enderror"
                            required>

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

                    @error('kondisi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- STATUS --}}
                <div class="col-md-6">
                    <label for="status" class="form-label fw-semibold">
                        Status <span class="text-danger">*</span>
                    </label>

                    <select id="status"
                            name="status"
                            class="form-select @error('status') is-invalid @enderror"
                            required>

                        <option value="Aktif"
                            @selected(old('status', 'Aktif') === 'Aktif')>
                            Aktif
                        </option>

                        <option value="Tidak Aktif"
                            @selected(old('status') === 'Tidak Aktif')>
                            Tidak Aktif
                        </option>

                    </select>

                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr class="my-4">

            {{-- FOTO DAN KETERANGAN --}}
            <h6 class="fw-bold mb-3"
                style="color:#D71920;font-size:12px;letter-spacing:1px;">
                <i class="bi bi-image me-1"></i>
                FOTO DAN KETERANGAN
            </h6>

            <div class="row g-3">

                {{-- FOTO --}}
                <div class="col-12">
                    <label for="foto" class="form-label fw-semibold">
                        Foto Aset
                    </label>

                    <input type="file"
                           id="foto"
                           name="foto"
                           class="form-control @error('foto') is-invalid @enderror"
                           accept="image/jpeg,image/png,image/webp">

                    @error('foto')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <small class="text-muted d-block mt-2">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </small>

                    <div class="mt-3">
                        <img id="fotoPreview"
                             src=""
                             alt="Preview foto aset"
                             class="img-thumbnail d-none"
                             style="max-width:220px;max-height:180px;object-fit:contain;">
                    </div>
                </div>

                {{-- KETERANGAN --}}
                <div class="col-12">
                    <label for="keterangan" class="form-label fw-semibold">
                        Keterangan
                    </label>

                    <textarea id="keterangan"
                              name="keterangan"
                              class="form-control @error('keterangan') is-invalid @enderror"
                              rows="4"
                              placeholder="Tambahkan keterangan aset">{{ old('keterangan') }}</textarea>

                    @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            {{-- TOMBOL --}}
            <div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top">

                <button type="submit"
                        class="btn text-white"
                        style="background:#D71920;border-color:#D71920;">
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
        const inputFoto = document.getElementById('foto');
        const preview = document.getElementById('fotoPreview');

        if (!inputFoto || !preview) {
            return;
        }

        inputFoto.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) {
                preview.src = '';
                preview.classList.add('d-none');
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Format foto harus JPG, PNG, atau WEBP.');
                this.value = '';
                preview.src = '';
                preview.classList.add('d-none');
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran foto maksimal 2 MB.');
                this.value = '';
                preview.src = '';
                preview.classList.add('d-none');
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                preview.src = event.target.result;
                preview.classList.remove('d-none');
            };

            reader.readAsDataURL(file);
        });
    });
</script>
@endpush
