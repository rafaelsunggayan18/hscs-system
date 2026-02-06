<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - HSCS Sales & Inventory System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #0d6efd;
            --primary-dark: #0b5ed7;
            --danger: #dc3545;
            --warning: #ffc107;
            --glass-bg: rgba(255, 255, 255, 0.2);
            --glass-border: rgba(255, 255, 255, 0.3);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #f7f7f7 25%, #1561b9 50%, #ffffff 75%, #0d6efd 100%);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            padding: 20px;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .container { width: 100%; max-width: 450px; }

        .card {
            padding: 40px 35px;
            border-radius: 25px;
            backdrop-filter: blur(20px);
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            box-shadow: 0 25px 45px rgb(108, 147, 255), inset 0 0 0 1px rgba(0, 17, 255, 0.2);
            animation: slideFade 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
            opacity: 0;
            transform: translateY(-40px);
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; height: 5px;
            background: linear-gradient(90deg, var(--primary) 0%, #e4e5e9 50%, #1374b4 100%);
            border-radius: 25px 25px 0 0;
        }

        @keyframes slideFade { to { opacity: 1; transform: translateY(0); } }

        .logo { text-align: center; margin-bottom: 30px; }

        .logo-icon {
            font-size: 3.5rem;
            color: var(--primary);
            margin-bottom: 10px;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float { 0%,100%{transform:translateY(0);}50%{transform:translateY(-10px);} }

        .logo h4 { font-size: 1.8rem; font-weight: 700; color: #212529; margin-bottom: 5px; }
        .logo p { color: #666; font-size: 0.95rem; }

        .form-group { position: relative; margin-bottom: 30px; }
        .form-group label {
            position: absolute; left: 15px; top: 50%; transform: translateY(-50%);
            color: #777; transition: all 0.3s ease; pointer-events: none;
            display: flex; align-items: center; gap: 8px;
        }
        .form-group label i { width: 20px; text-align: center; }
        .form-group input {
            width: 100%; padding: 18px 15px 18px 50px;
            border-radius: 15px; border: 2px solid rgba(255, 255, 255, 0.3);
            outline: none; font-size: 1rem; background: rgba(255,255,255,0.9);
            transition: all 0.3s ease;
        }
        .form-group input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(13,110,253,0.2); background:white; }
        .form-group input:focus + label, .form-group input:not(:placeholder-shown) + label {
            top: 0; left: 10px; background: var(--primary); color: white; padding: 0 10px; font-size: 0.85rem; border-radius: 20px; transform: translateY(-50%);
        }
        .form-group input:focus + label i, .form-group input:not(:placeholder-shown) + label i { color:white; }

        .password-toggle {
            position: absolute; right: 15px; top: 50%; transform: translateY(-50%);
            background: none; border: none; color: #666; cursor: pointer; font-size: 1.2rem;
            transition: color 0.3s; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 50%;
        }
        .password-toggle:hover { color: var(--primary); background: rgba(13,110,253,0.1); }

        .error-message {
            background: rgba(220, 53, 69, 0.1);
            color: var(--danger);
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid var(--danger);
            display: flex; align-items: center; gap: 10px;
            animation: shake 0.5s ease;
        }
        @keyframes shake { 0%,100%{transform:translateX(0);}25%{transform:translateX(-5px);}75%{transform:translateX(5px);} }

        .btn-login {
            width: 100%; padding: 18px; border-radius: 15px; border: none;
            font-weight: 600; font-size: 1.1rem; color: white;
            background: linear-gradient(135deg, var(--primary), #026cf7);
            cursor: pointer; transition: all 0.3s ease; position: relative; overflow: hidden;
        }
        .btn-login::before {
            content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }
        .btn-login:hover::before { left: 100%; }
        .btn-login:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(13,110,253,0.4); }
        .btn-login:active { transform: translateY(-1px); }
        .btn-login.loading { pointer-events: none; opacity: 0.8; }

        .spinner { display: inline-block; width: 20px; height: 20px; border: 3px solid rgba(255,255,255,0.3); border-radius: 50%; border-top-color: white; animation: spin 1s ease-in-out infinite; margin-right: 10px; }
        @keyframes spin { to { transform: rotate(360deg); } }

        @media (max-width: 480px) {
            .card { padding: 30px 20px; margin: 0 10px; }
            .logo-icon { font-size: 2.8rem; }
            .logo h4 { font-size: 1.5rem; }
        }

        .message {
            padding: 12px 15px; border-radius: 10px; margin-bottom: 20px;
            display: flex; align-items: center; gap: 10px; animation: slideIn 0.5s ease;
        }
        @keyframes slideIn { from { opacity:0; transform: translateY(-20px); } to { opacity:1; transform: translateY(0); } }

        .success { background: rgba(25,135,84,0.1); color:#198754; border-left: 4px solid #198754; }
        .error { background: rgba(220,53,69,0.1); color:#dc3545; border-left: 4px solid #dc3545; }
        .warning { background: rgba(255,193,7,0.1); color:#ffc107; border-left: 4px solid #ffc107; }
        .info { background: rgba(13,110,253,0.1); color:#0d6efd; border-left: 4px solid #0d6efd; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-warehouse"></i>
                </div>
                <h4>HSCS SYSTEM</h4>
                <p>Sales & Inventory Management</p>
            </div>

            {{-- Error messages --}}
            @if ($errors->any())
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form id="loginForm" method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <input type="email" name="email" id="email" placeholder=" " required autocomplete="email" autofocus>
                    <label for="email"><i class="fas fa-envelope"></i> Email Address</label>
                </div>

                <div class="form-group">
                    <input type="password" name="password" id="password" placeholder=" " required autocomplete="current-password">
                    <label for="password"><i class="fas fa-lock"></i> Password</label>
                    <button type="button" class="password-toggle" onclick="togglePassword()"><i class="fas fa-eye"></i></button>
                </div>

                <button type="submit" class="btn-login" id="loginButton">
                    <span id="buttonText">Login to System</span>
                </button>
            </form>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const icon = document.querySelector('.password-toggle i');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>