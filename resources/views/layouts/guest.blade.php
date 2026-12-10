
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Autentikasi | Perpus Gaskeun</title>

    <!-- Bootstrap CSS -->
    <link href="{{ asset('assetsUser/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assetsUser/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">

    <!-- Template CSS -->
    <link href="{{ asset('assetsUser/css/main.css') }}" rel="stylesheet">

    <style>
        body.auth-page {
            min-height: 100vh;
            background: #f5f8fc;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 15px;
        }
        .auth-container {
            width: 100%;
            max-width: 460px;
        }
        .auth-card {
            background: #fff;
            border-radius: 15px;
            padding: 35px;
            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.08);
        }
        .auth-logo {
            width: 100px;
            height: 100px;
            object-fit: contain;
            margin-bottom: 12px;
        }
        .auth-brand {
            text-align: center;
            margin-bottom: 25px;
        }
        .auth-brand h4 {
            font-weight: 700;
            margin-bottom: 5px;
            color: var(--heading-color, #2c4964);
        }
        .auth-brand p {
            color: #777;
            font-size: 14px;
            margin-bottom: 0;
        }
        .auth-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--heading-color, #2c4964);
            margin-bottom: 5px;
        }
        .auth-description {
            color: #777;
            font-size: 14px;
            margin-bottom: 25px;
        }
        .auth-form .form-label {
            font-weight: 600;
            font-size: 14px;
            color: #444;
        }
        .auth-form .form-control {
            padding: 11px 14px;
            border-radius: 7px;
            font-size: 14px;
        }
        .auth-form .form-control:focus {
            border-color: var(--accent-color, #1977cc);
            box-shadow: 0 0 0 0.2rem rgba(25, 119, 204, 0.12);
        }
        .auth-button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 7px;
            background: var(--accent-color, #1977cc);
            color: #fff;
            font-weight: 600;
            transition: 0.3s;
        }
        .auth-button:hover {
            background: #166ab5;
            color: #fff;
        }
        .auth-link {
            color: var(--accent-color, #1977cc);
            text-decoration: none;
            font-weight: 600;
        }
        .auth-link:hover {
            text-decoration: underline;
        }
        .auth-footer {
            text-align: center;
            margin-top: 22px;
            font-size: 14px;
            color: #777;
        }
        @media (max-width: 480px) {
            .auth-card {
                padding: 25px 20px;
            }
        }
    </style>
</head>
<body class="auth-page">

    <div class="auth-container">
        <div class="auth-card">

            <div class="auth-brand">
                <a href="{{ route('user.beranda') }}">
                    <img src="{{ asset('assetsUser/img/perpus_logo_aja.png') }}" alt="Logo Perpus Gaskeun" class="auth-logo">
                </a>
            </div>

            {{ $slot }}

        </div>

        <div class="auth-footer">
            <a href="{{ route('user.beranda') }}" class="auth-link">
                <i class="bi bi-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>
    </div>

    <script src="{{ asset('assetsUser/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
