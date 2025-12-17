<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Mofu Cafe</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --mofu-primary: #7096b6;
            --mofu-dark: #303f56;  
            --mofu-light-bg: #e0f2f7; 
            --mofu-text-light: #f4f4f4;
            --mofu-text-dark: #2f3e46;
            --mofu-input-bg: #f8f9fa; 
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--mofu-light-bg);
            /* Pusatkan semua konten */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .login-container { /* Digunakan juga untuk register */
            max-width: 900px;
            width: 100%;
        }

        .login-card { /* Digunakan juga untuk register */
            display: flex;
            border-radius: 20px; /* Sudut melengkung */
            overflow: hidden; /* Penting agar panelnya ikut melengkung */
            background-color: #fff;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        /* Panel Kiri (Branding/Welcome) - Kita akan pakai untuk Register juga */
        .login-panel-left {
            flex: 1; /* Lebar panel kiri */
            background-color: var(--mofu-primary);
            color: var(--mofu-text-light);
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            /* Kita sembunyikan di HP agar tidak sempit */
            display: none;
        }

        @media (min-width: 768px) {
            .login-panel-left {
                display: flex; /* Tampilkan lagi di tablet/desktop */
            }
        }

        .login-panel-left h2 {
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .login-panel-left p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Panel Kanan (Form) */
        .login-panel-right { /* Digunakan juga untuk register */
            flex: 1; /* Lebar panel kanan */
            padding: 40px;
        }

        @media (min-width: 768px) {
            .login-panel-right {
                padding: 50px;
            }
        }
        
        .login-panel-right h4 {
            font-weight: 600;
            color: var(--mofu-text-dark);
        }

        /* Grup Input dengan Ikon */
        .input-group-icon {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
            z-index: 10; /* Pastikan ikon di atas input */
        }

        .input-group-icon .form-control {
            padding-left: 50px; /* Kasih ruang untuk ikon */
            border-radius: 10px;
            border: 1px solid #eee;
            background-color: var(--mofu-input-bg);
            height: 55px; /* Bikin input lebih tinggi */
            font-size: 0.95rem;
        }

        .input-group-icon .form-control:focus {
            box-shadow: 0 0 0 3px rgba(132, 169, 140, 0.3); /* Shadow warna matcha */
            border-color: var(--mofu-primary);
            background-color: #fff;
        }

        /* Checkbox dan Link (tidak dipakai di register, tapi jaga-jaga) */
        .form-check-input:checked {
            background-color: var(--mofu-primary);
            border-color: var(--mofu-primary);
        }

        .form-link, .form-link-alt a {
            color: var(--mofu-primary);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
        }
        .form-link:hover, .form-link-alt a:hover {
            text-decoration: underline;
        }
        .form-link-alt {
            color: #6c757d;
        }
        
        .form-check-label {
            font-size: 0.9rem;
        }

        /* Tombol Register (btn-login dipakai lagi) */
        .btn-login { 
            background-color: var(--mofu-dark);
            border: none;
            border-radius: 10px;
            padding: 14px;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }
        .btn-login:hover {
            background-color: var(--mofu-primary); 
        }

    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-card shadow">
            
            <div class="login-panel-left">
                <h2>Join Mofu Cafe!</h2>
                <p>Daftarkan akunmu untuk mulai mengelola Mofu Cafe.</p>
            </div>

            <div class="login-panel-right">
                <h4 class="text-center mb-4">Register</h4>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                
                <form method="POST" action="{{ route('register.process') }}">
                    @csrf
                    
                    <div class="input-group-icon mb-3">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" name="name" class="form-control" placeholder="Nama Lengkap" required>
                    </div>
                    
                    <div class="input-group-icon mb-3">
                        <i class="fas fa-envelope input-icon"></i>
                        <input type="email" name="email" class="form-control" placeholder="Email" required>
                    </div>
                    
                    <div class="input-group-icon mb-3">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>
                    
                    <div class="input-group-icon mb-4">
                        <i class="fas fa-key input-icon"></i>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Konfirmasi Password" required>
                    </div>
                    
                    <button class="btn btn-success w-100 btn-login">Daftar</button>
                </form>

                <p class="mt-4 text-center form-link-alt">
                    Sudah punya akun? <a href="{{ route('login') }}">Login</a>
                </p>
            </div>

        </div>
    </div>
    
</body>
</html>