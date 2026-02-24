<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MPUS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        
        .login-container {
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }
        
        .login-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            padding: 40px;
            text-align: center;
        }
        
        .bps-header {
            margin-bottom: 30px;
        }
        
        .bps-logo {
            width: 80px;
            height: 80px;
            margin-bottom: 15px;
            object-fit: contain;
        }
        
        .bps-title {
            color: #0056b3;
            font-weight: bold;
            font-size: 1.3rem;
            margin-bottom: 5px;
        }
        
        .bps-subtitle {
            color: #333;
            font-size: 1rem;
            font-weight: 500;
        }
        
        .mpus-title {
            color: #dc3545;
            font-size: 2.5rem;
            font-weight: bold;
            margin: 25px 0 15px 0;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }
        
        .mpus-subtitle {
            color: #333;
            font-size: 1.1rem;
            font-weight: 500;
            margin-bottom: 35px;
        }
        
        .form-label {
            color: #333;
            font-weight: 500;
            text-align: left;
            display: block;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }
        
        .form-control {
            border: 1px solid #ced4da;
            border-radius: 5px;
            padding: 12px 15px;
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: #0056b3;
            box-shadow: 0 0 0 0.2rem rgba(0, 86, 179, 0.25);
        }
        
        .input-group {
            position: relative;
        }
        
        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
            padding: 5px;
            z-index: 10;
        }
        
        .password-toggle:hover {
            color: #0056b3;
        }
        
        .password-toggle:focus {
            outline: none;
        }
        
        .btn-login {
            background-color: #dc3545;
            border: none;
            border-radius: 5px;
            color: white;
            padding: 14px;
            font-size: 1.1rem;
            font-weight: 600;
            width: 100%;
            margin-top: 25px;
            transition: all 0.3s;
        }
        
        .btn-login:hover {
            background-color: #c82333;
            transform: translateY(-2px);
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        .alert {
            border-radius: 5px;
            margin-bottom: 25px;
            padding: 12px 15px;
            font-size: 0.95rem;
        }
        
        .login-info {
            margin-top: 30px;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
            font-size: 0.9rem;
            text-align: left;
            border-left: 4px solid #0056b3;
        }
        
        .login-info h6 {
            color: #0056b3;
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 0.95rem;
        }
        
        .login-info ul {
            padding-left: 20px;
            margin-bottom: 0;
        }
        
        .login-info li {
            margin-bottom: 5px;
        }
        
        .login-info code {
            background-color: #e9ecef;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 0.85rem;
        }
        
        .copyright {
            margin-top: 30px;
            color: #6c757d;
            font-size: 0.85rem;
            line-height: 1.4;
        }
        
        @media (max-width: 480px) {
            .login-container {
                padding: 15px;
            }
            
            .login-card {
                padding: 30px 20px;
            }
            
            .bps-logo {
                width: 70px;
                height: 70px;
            }
            
            .bps-title {
                font-size: 1.2rem;
            }
            
            .bps-subtitle {
                font-size: 0.95rem;
            }
            
            .mpus-title {
                font-size: 2.2rem;
            }
            
            .mpus-subtitle {
                font-size: 1rem;
                margin-bottom: 25px;
            }
            
            .login-info {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="bps-header">
                @if(file_exists(public_path('images/logo-bps.png')))
                    <img src="{{ asset('images/logo-bps.png') }}" alt="Logo BPS" class="bps-logo">
                @else
                    <div style="width: 80px; height: 80px; background-color: #0056b3; border-radius: 50%; margin: 0 auto 15px; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 1.5rem;">
                        BPS
                    </div>
                @endif
                <div class="bps-title">BADAN PUSAT STATISTIK</div>
                <div class="bps-subtitle">KOTA SUKABUMI</div>
            </div>
            
            <div class="mpus-title">MPUS</div>
            <div class="mpus-subtitle">SISTEM PEMESANAN PULSA</div>
            
            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    @foreach($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}
                </div>
            @endif
            
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                </div>
            @endif
            
            <form action="{{ route('login') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label for="username" class="form-label">
                        <i class="fas fa-user me-1"></i>Email atau Username
                    </label>
                    <input type="text" 
                           class="form-control" 
                           id="username" 
                           name="username" 
                           value="{{ old('username') }}" 
                           placeholder="admin@gmail.com"
                           required
                           autocomplete="username"
                           autofocus>
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock me-1"></i>Password
                    </label>
                    <div class="input-group">
                        <input type="password" 
                               class="form-control" 
                               id="password" 
                               name="password" 
                               placeholder="********"
                               required
                               autocomplete="current-password">
                        <button type="button" class="password-toggle" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <div class="mb-3 text-start">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember" style="font-size: 0.9rem; color: #555;">
                            <i class="fas fa-check-circle me-1"></i>Ingat saya
                        </label>
                    </div>
                </div>
                
                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i>Login
                </button>
            </form>
            
            @if(config('app.debug') || config('app.env') === 'local')
                <div class="login-info">
                    <h6><i class="fas fa-info-circle me-2"></i>Informasi Login (Testing):</h6>
                    <ul>
                        <li>
                            <strong>Admin:</strong><br>
                            Username: <code>admin</code> atau <code>admin@mplus.com</code><br>
                            Password: <code>admin123</code>
                        </li>
                        <li class="mt-2">
                            <strong>User:</strong><br>
                            Username: <code>fizkyf</code> atau <code>user@mpus.com</code><br>
                            Password: <code>password123</code>
                        </li>
                    </ul>
                </div>
            @endif
            
            <div class="copyright">
                &copy; {{ date('Y') }} BPS Kota Sukabumi - MPUS<br>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle password visibility
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            const eyeIcon = togglePassword.querySelector('i');
            
            togglePassword.addEventListener('click', function() {
                // Toggle password type
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                // Toggle eye icon
                if (type === 'text') {
                    eyeIcon.classList.remove('fa-eye');
                    eyeIcon.classList.add('fa-eye-slash');
                    togglePassword.setAttribute('title', 'Sembunyikan password');
                } else {
                    eyeIcon.classList.remove('fa-eye-slash');
                    eyeIcon.classList.add('fa-eye');
                    togglePassword.setAttribute('title', 'Tampilkan password');
                }
            });
            
            
            document.getElementById('username').focus();
            
            
            document.addEventListener('keypress', function(e) {
                if (e.key === 'Enter' && e.target.type !== 'textarea') {
                    if (e.target.id === 'username' || e.target.id === 'password') {
                        e.preventDefault();
                        if (document.getElementById('username').value && document.getElementById('password').value) {
                            document.querySelector('form').submit();
                        }
                    }
                }
            });
            
            
            const inputs = document.querySelectorAll('input[type="text"], input[type="password"]');
            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    if (this.value.trim() === '') {
                        this.classList.add('is-invalid');
                    } else {
                        this.classList.remove('is-invalid');
                    }
                });
                
                input.addEventListener('input', function() {
                    if (this.value.trim() !== '') {
                        this.classList.remove('is-invalid');
                    }
                });
            });
        });
    </script>
</body>
</html>