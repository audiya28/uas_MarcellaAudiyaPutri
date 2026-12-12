<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Rekam Medis SI UNPAM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/app.css') }}" rel="stylesheet">
</head>
<body>
    <div class="login-wrapper">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-10 col-lg-8 col-xl-7">
                    <div class="card login-card">
                        <div class="row g-0">
                            <div class="col-md-5 login-banner p-4 p-lg-5 d-flex flex-column justify-content-center text-center text-md-start">
                                <div>
                                    @if(!empty($profilePhotoUrl))
                                        <img src="{{ $profilePhotoUrl }}"
                                             alt="Foto Profil Admin"
                                             class="rounded-circle mb-3 shadow"
                                             style="width: 96px; height: 96px; object-fit: cover; border: 3px solid rgba(255, 255, 255, 0.7);">
                                    @else
                                        <div class="bg-white bg-opacity-25 rounded-3 d-inline-flex align-items-center justify-content-center mb-3"
                                             style="width: 48px; height: 48px;">
                                            <i class="bi bi-heart-pulse-fill fs-4"></i>
                                        </div>
                                    @endif
                                    <h4 class="fw-bold mb-2">MedCare Admin</h4>
                                    <p class="small text-white text-opacity-85 mb-0">
                                        Sistem Pengelolaan Data Rekam Medis Pasien Berbasis Web.
                                    </p>
                                </div>
                            </div>

                            <div class="col-md-7 p-4 p-lg-5">
                                <div class="mb-4">
                                    <h4 class="fw-bold mb-1">Masuk ke Dashboard</h4>
                                    <p class="text-muted small mb-0">Silakan masukkan username dan password Anda.</p>
                                </div>

                                @if(session('success'))
                                    <div class="alert alert-success alert-dismissible fade show small" role="alert">
                                        <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif

                                @if(session('error'))
                                    <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                                        <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif

                                @if($errors->any())
                                    <div class="alert alert-danger small" role="alert">
                                        <i class="bi bi-exclamation-circle-fill me-1"></i>
                                        {{ $errors->first() }}
                                    </div>
                                @endif

                                <form action="{{ route('login.process') }}" method="POST" novalidate>
                                    @csrf

                                    <div class="mb-3">
                                        <label for="username" class="form-label fw-semibold small">Username</label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="bi bi-person text-muted"></i>
                                            </span>
                                            <input type="text"
                                                   id="username"
                                                   name="username"
                                                   value="{{ old('username') }}"
                                                   class="form-control @error('username') is-invalid @enderror"
                                                   placeholder="Masukkan username"
                                                   autofocus
                                                   required>
                                        </div>
                                        @error('username')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="password" class="form-label fw-semibold small">Password</label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="bi bi-lock text-muted"></i>
                                            </span>
                                            <input type="password"
                                                   id="password"
                                                   name="password"
                                                   class="form-control @error('password') is-invalid @enderror"
                                                   placeholder="Masukkan password"
                                                   required>
                                            <button class="btn btn-outline-secondary" type="button" id="togglePasswordBtn" title="Lihat Password">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                        @error('password')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                            <label class="form-check-label small text-muted" for="remember">
                                                Ingat sesi login
                                            </label>
                                        </div>
                                        <a href="{{ route('home') }}" class="small text-decoration-none text-teal fw-semibold">
                                            <i class="bi bi-arrow-left me-1"></i>Beranda Publik
                                        </a>
                                    </div>

                                    <button type="submit" class="btn btn-teal w-100 py-2 fw-semibold rounded-3">
                                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                                    </button>
                                </form>

                                <div class="text-center mt-4 pt-3 border-top small text-muted">
                                    &copy; 2026 MedCare &mdash; Sistem Informasi Rekam Medis Pasien.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>
</body>
</html>
