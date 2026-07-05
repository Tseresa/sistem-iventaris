<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Sistem Inventaris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1a237e, #0d47a1, #1565c0);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .brand-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #1a237e, #0d47a1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
        }
        .btn-kirim {
            background: linear-gradient(135deg, #1a237e, #0d47a1);
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-weight: 600;
        }
        .btn-kirim:hover {
            background: linear-gradient(135deg, #0d47a1, #1565c0);
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(13,71,161,0.4);
        }
        .form-control {
            border-radius: 8px;
            padding: 12px 15px;
            border: 1.5px solid #e0e0e0;
        }
        .form-control:focus {
            border-color: #1a237e;
            box-shadow: 0 0 0 3px rgba(26,35,126,0.1);
        }
        .input-group-text {
            border-radius: 8px 0 0 8px;
            background: #f5f5f5;
            border: 1.5px solid #e0e0e0;
            color: #1a237e;
        }
        .info-box {
            background: #e8eaf6;
            border-left: 4px solid #1a237e;
            border-radius: 8px;
            padding: 12px 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card p-4">

                {{-- Header --}}
                <div class="text-center mb-4">
                    <div class="brand-icon">
                        <i class="bi bi-key text-white fs-3"></i>
                    </div>
                    <h4 class="fw-bold text-dark">Lupa Password?</h4>
                    <p class="text-muted small">
                        Masukkan email kamu dan kami akan kirimkan link reset password.
                    </p>
                </div>

                {{-- Pesan Sukses --}}
                @if(session('status'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i>
                        {{ session('status') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- Error --}}
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        @foreach($errors->all() as $error)
                            <div class="small">{{ $error }}</div>
                        @endforeach
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- Info --}}
                <div class="info-box mb-4">
                    <p class="small text-primary mb-0">
                        <i class="bi bi-info-circle me-1"></i>
                        Link reset password akan dikirim ke email kamu. Pastikan email yang dimasukkan benar.
                    </p>
                </div>

                {{-- Form --}}
                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-dark">Email</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-envelope"></i>
                            </span>
                            <input type="email" name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}"
                                   placeholder="contoh@email.com"
                                   autofocus>
                        </div>
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-kirim btn-primary w-100 text-white">
                        <i class="bi bi-send me-2"></i> Kirim Link Reset
                    </button>
                </form>

                {{-- Back to Login --}}
                <div class="text-center mt-4">
                    <a href="{{ route('login') }}"
                       class="text-primary small text-decoration-none">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Login
                    </a>
                </div>

            </div>

            {{-- Footer --}}
            <p class="text-center text-white opacity-75 small mt-3">
                &copy; 2026 Sistem Inventaris
            </p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>