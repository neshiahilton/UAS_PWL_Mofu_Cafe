<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - Mofu Cafe</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #faf6f3;
        }

        .register-card {
            border-radius: 22px;
            padding: 40px;               
            border: none;
        }

        .brand {
            text-align: center;
            font-size: 36px;            
            font-weight: bold;
            font-family: PoetsenOne; 
            color: #8b6b61;
            margin-bottom: 15px;
        }

        h5 {
            font-size: 20px;             
            margin-bottom: 20px;
        }

        .form-label {
            font-size: 15px;
        }

        .form-control {
            border-radius: 28px;
            background-color: #f0eaea;
            border: none;
            padding: 14px 20px;          
            font-size: 15px;
        }

        .btn-mofu {
            border-radius: 28px;
            padding: 14px;               
            background: linear-gradient(to bottom, #603C2C, #C67C5A);
            color: white;
            font-size: 16px;             
            font-weight: 500;
        }

        .btn-mofu:hover {
            opacity: 0.9;
        }
    </style>
</head>

<body>
<div class="container min-vh-100 d-flex align-items-center justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow register-card">

            <div class="brand">Mofu Cafe</div>
            <h5>Register</h5>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('register.process') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="name" class="form-control" placeholder="Nama" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Konfirmasi Password" required>
                </div>

                <button type="submit" class="btn btn-mofu w-100">
                    Daftar
                </button>
            </form>

            <p class="mt-4 text-center fs-6">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="fw-semibold text-primary">Login</a>
            </p>

        </div>
    </div>
</div>
</body>
</html>