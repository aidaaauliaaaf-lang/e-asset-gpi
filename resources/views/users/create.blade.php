
@extends('layouts.app')

@section('content')

{{-- HEADER HALAMAN --}}
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1">Tambah Pengguna</h2>
        <p class="text-muted mb-0">
            Buat akun dan tentukan hak akses pengguna E-Asset.
        </p>
    </div>

    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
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

{{-- FORM TAMBAH PENGGUNA --}}
<div class="card border-0 shadow-sm">

    <div class="card-header bg-white py-3">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-3 d-flex align-items-center justify-content-center"
                 style="width:45px;height:45px;background:#FCE7E7;color:#D71920;">
                <i class="bi bi-person-vcard-fill fs-4"></i>
            </div>

            <div>
                <h5 class="fw-bold mb-1">Informasi Akun</h5>
                <small class="text-muted">
                    Lengkapi identitas, hak akses, dan keamanan akun pengguna.
                </small>
            </div>
        </div>
    </div>

    <div class="card-body p-4">

        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            {{-- IDENTITAS PENGGUNA --}}
            <div class="mb-4">
                <h6 class="fw-bold mb-3"
                    style="color:#D71920;font-size:12px;letter-spacing:1px;">
                    <i class="bi bi-person-lines-fill me-1"></i>
                    IDENTITAS PENGGUNA
                </h6>

                <div class="row g-3">

                    {{-- NAMA --}}
                    <div class="col-12">
                        <label for="name" class="form-label fw-semibold">
                            Nama Lengkap <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap"
                            maxlength="255"
                            autocomplete="name"
                            required
                        >

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- USERNAME --}}
                    <div class="col-12">
                        <label for="username" class="form-label fw-semibold">
                            Username <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            id="username"
                            name="username"
                            class="form-control @error('username') is-invalid @enderror"
                            value="{{ old('username') }}"
                            placeholder="Masukkan username"
                            maxlength="255"
                            autocomplete="username"
                            required
                        >

                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- ROLE --}}
                    <div class="col-12">
                        <label for="role" class="form-label fw-semibold">
                            Role Pengguna <span class="text-danger">*</span>
                        </label>

                        <select
                            id="role"
                            name="role"
                            class="form-select @error('role') is-invalid @enderror"
                            required
                        >
                            <option value="">-- Pilih hak akses --</option>

                            <option value="admin" @selected(old('role') === 'admin')>
                                Admin — Pengelolaan sistem
                            </option>

                            <option value="pimpinan" @selected(old('role') === 'pimpinan')>
                                Pimpinan — Melihat laporan
                            </option>

                            <option value="karyawan" @selected(old('role') === 'karyawan')>
                                Karyawan — Input dan melihat aset
                            </option>
                        </select>

                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted d-block mt-2">
                            Hak akses menentukan menu dan fitur yang dapat dibuka pengguna.
                        </small>
                    </div>

                </div>
            </div>

            {{-- INFORMASI ROLE --}}
            <div class="alert mb-4"
                 style="background:#FFF7F7;border:1px solid #F3C7C9;color:#7F1D1D;">
                <i class="bi bi-shield-lock-fill me-1"></i>
                <strong>Perhatian:</strong>
                Pilih role sesuai tanggung jawab pengguna. Admin memiliki akses
                pengelolaan, sedangkan Pimpinan dan Karyawan memiliki batasan
                akses masing-masing.
            </div>

            <hr class="my-4">

            {{-- KEAMANAN AKUN --}}
            <div class="mb-3">
                <h6 class="fw-bold mb-3"
                    style="color:#D71920;font-size:12px;letter-spacing:1px;">
                    <i class="bi bi-lock-fill me-1"></i>
                    KEAMANAN AKUN
                </h6>

                <div class="row g-3">

                    {{-- PASSWORD --}}
                    <div class="col-md-6">
                        <label for="password" class="form-label fw-semibold">
                            Password <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Buat password"
                                minlength="8"
                                autocomplete="new-password"
                                required
                            >

                            <button
                                class="btn btn-outline-secondary"
                                type="button"
                                onclick="togglePassword('password', this)"
                                aria-label="Tampilkan atau sembunyikan password"
                            >
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>

                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Gunakan minimal 8 karakter.
                        </small>
                    </div>

                    {{-- KONFIRMASI PASSWORD --}}
                    <div class="col-md-6">
                        <label for="password_confirmation"
                               class="form-label fw-semibold">
                            Konfirmasi Password <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control"
                                placeholder="Ulangi password"
                                minlength="8"
                                autocomplete="new-password"
                                required
                            >

                            <button
                                class="btn btn-outline-secondary"
                                type="button"
                                onclick="togglePassword('password_confirmation', this)"
                                aria-label="Tampilkan atau sembunyikan konfirmasi password"
                            >
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                </div>
            </div>

            {{-- TOMBOL --}}
            <div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top">

                <button type="submit"
                        class="btn text-white"
                        style="background:#D71920;border-color:#D71920;">
                    <i class="bi bi-person-check-fill me-1"></i>
                    Simpan Pengguna
                </button>

                <a href="{{ route('users.index') }}"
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
    function togglePassword(id, button) {
        const input = document.getElementById(id);
        const icon = button.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }
</script>
@endpush
