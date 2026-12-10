{{-- Halaman Profil dipakai bersama oleh admin dan user. Layout dipilih sesuai role. --}}
@extends(Auth::user()->isAdmin() ? 'layout.admin' : 'layout.user')

@section('title', 'Profil Saya')
@section('subtitle', 'Ubah nama, email, dan password akun Anda')

@section('content')
    @php
        $admin = Auth::user()->isAdmin();
    @endphp

    {{-- Layout user butuh judul halaman dan container sendiri; layout admin sudah punya --}}
    @unless ($admin)
        @include('user._page-title', [
            'judul' => 'Profil Saya',
            'deskripsi' => 'Ubah nama, email, dan password akun Anda.',
        ])
    @endunless

    <section class="{{ $admin ? '' : 'section pt-4' }}">
        <div class="{{ $admin ? '' : 'container' }}">
            <div class="row g-4">

                {{-- ===== Informasi Profil ===== --}}
                <div class="col-lg-6">
                    <div class="card card-round h-100 shadow-sm border-0">
                        <div class="card-header bg-white">
                            <h5 class="card-title mb-0">Informasi Profil</h5>
                        </div>
                        <div class="card-body">
                            @if (session('status') === 'profile-updated')
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    Profil berhasil diperbarui.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('profile.update') }}">
                                @csrf
                                @method('PATCH')

                                <div class="mb-3">
                                    <label for="name" class="form-label">Nama</label>
                                    <input type="text" id="name" name="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name', $user->name) }}" required autocomplete="name">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" id="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email', $user->email) }}" required autocomplete="username">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Role</label>
                                    <input type="text" class="form-control" value="{{ ucfirst($user->role) }}" disabled>
                                </div>

                                <button type="submit" class="btn btn-primary">Simpan Profil</button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- ===== Ubah Password ===== --}}
                <div class="col-lg-6">
                    <div class="card card-round h-100 shadow-sm border-0">
                        <div class="card-header bg-white">
                            <h5 class="card-title mb-0">Ubah Password</h5>
                        </div>
                        <div class="card-body">
                            @if (session('status') === 'password-updated')
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    Password berhasil diubah.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                                </div>
                            @endif

                            {{-- Error form ini disimpan di "bag" bernama updatePassword (lihat PasswordController) --}}
                            <form method="POST" action="{{ route('password.update') }}">
                                @csrf
                                @method('PUT')

                                <div class="mb-3">
                                    <label for="current_password" class="form-label">Password Saat Ini</label>
                                    <input type="password" id="current_password" name="current_password"
                                        class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                                        autocomplete="current-password">
                                    @error('current_password', 'updatePassword')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label">Password Baru</label>
                                    <input type="password" id="password" name="password"
                                        class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                                        autocomplete="new-password">
                                    @error('password', 'updatePassword')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                                    <input type="password" id="password_confirmation" name="password_confirmation"
                                        class="form-control" autocomplete="new-password">
                                </div>

                                <button type="submit" class="btn btn-primary">Ubah Password</button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
