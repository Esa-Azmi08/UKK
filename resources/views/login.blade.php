<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpustakaan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #e8edf2;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        .card {
            background: #fff;
            border-radius: 20px;
            padding: 40px 36px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
        }

        .icon-wrap {
            display: flex;
            justify-content: center;
            margin-bottom: 16px;
        }

        .icon-circle {
            background-color: #e8eef8;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .icon-circle svg {
            width: 28px;
            height: 28px;
            color: #3b82f6;
        }

        h1 {
            text-align: center;
            font-size: 26px;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 6px;
        }

        .subtitle {
            text-align: center;
            color: #9ca3af;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .role-label {
            font-size: 14px;
            font-weight: 600;
            color: #1a1a2e;
            margin-bottom: 10px;
        }

        .role-toggle {
            display: flex;
            position: relative;
            background-color: #f1f3f5;
            border-radius: 14px;
            padding: 4px;
            margin-bottom: 22px;
            gap: 0;
        }

        .role-slider {
            position: absolute;
            top: 4px;
            left: 4px;
            width: calc(50% - 4px);
            height: calc(100% - 8px);
            background-color: #3b82f6;
            border-radius: 10px;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1),
                        width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 2px 8px rgba(59, 130, 246, 0.4);
        }

        .role-slider.slide-right {
            transform: translateX(100%);
        }

        .role-btn {
            flex: 1;
            padding: 12px;
            border-radius: 10px;
            border: none;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            background: transparent;
            position: relative;
            z-index: 1;
            transition: color 0.3s ease;
        }

        .role-btn.active {
            color: #fff;
        }

        .role-btn.inactive {
            color: #6b7280;
        }

        .role-btn:hover.inactive {
            color: #374151;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #1a1a2e;
            margin-bottom: 8px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 14px 16px;
            border: none;
            border-radius: 12px;
            background-color: #f1f3f5;
            font-size: 15px;
            color: #374151;
            outline: none;
            transition: background 0.2s;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            background-color: #e5e9f0;
        }

        input::placeholder {
            color: #b0b7c3;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap input {
            padding-right: 46px;
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #b0b7c3;
            padding: 0;
            display: flex;
            align-items: center;
            transition: color 0.15s;
        }

        .toggle-password:hover { color: #6b7280; }

        .btn-login {
            width: 100%;
            padding: 14px;
            background-color: #3b82f6;
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 6px;
            transition: background 0.2s;
        }

        .btn-login:hover {
            background-color: #2563eb;
        }

        .hint {
            text-align: center;
            margin-top: 18px;
            font-size: 13px;
            color: #9ca3af;
            line-height: 1.8;
        }

        .hint strong {
            color: #6b7280;
        }

        .register-link {
            text-align: center;
            margin-top: 14px;
            font-size: 13px;
            color: #9ca3af;
        }

        .register-link a {
            color: #3b82f6;
            font-weight: 600;
            text-decoration: none;
        }

        .register-link a:hover { text-decoration: underline; }

        .alert-error {
            background-color: #fee2e2;
            color: #b91c1c;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 14px;
            margin-bottom: 16px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon-wrap">
            <div class="icon-circle">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="#3b82f6" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.966 8.966 0 00-6 2.292m0-14.25v14.25" />
                </svg>
            </div>
        </div>

        <h1>Perpustakaan</h1>
        <p class="subtitle">Masuk ke sistem perpustakaan</p>

        @if(session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        <form method="POST" action="/login">
            @csrf

            <p class="role-label">Login sebagai</p>
            <div class="role-toggle">
                <div class="role-slider" id="role-slider"></div>
                <button type="button" class="role-btn active" id="btn-admin" onclick="setRole('admin')">Admin</button>
                <button type="button" class="role-btn inactive" id="btn-siswa" onclick="setRole('siswa')">Siswa</button>
            </div>
            <input type="hidden" name="role" id="role-input" value="admin">

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username"
                    value="{{ old('username') }}" autocomplete="off">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrap">
                    <input type="password" id="password" name="password" placeholder="Masukkan password">
                    <button type="button" class="toggle-password" onclick="togglePassword()" tabindex="-1">
                        <svg id="icon-eye" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <svg id="icon-eye-off" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="display:none">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-login">Login</button>
        </form>

        <div class="hint">
            Admin: <strong>admin / admin123</strong><br>
            Siswa: <strong>user / user123</strong>
        </div>
        <div class="register-link">
            Belum punya akun? <a href="/register">Daftar di sini</a>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input   = document.getElementById('password');
            const iconOn  = document.getElementById('icon-eye');
            const iconOff = document.getElementById('icon-eye-off');
            const isHidden = input.type === 'password';
            input.type     = isHidden ? 'text' : 'password';
            iconOn.style.display  = isHidden ? 'none'  : 'block';
            iconOff.style.display = isHidden ? 'block' : 'none';
        }

        function setRole(role) {
            document.getElementById('role-input').value = role;
            const btnAdmin = document.getElementById('btn-admin');
            const btnSiswa = document.getElementById('btn-siswa');
            const slider  = document.getElementById('role-slider');

            if (role === 'admin') {
                slider.classList.remove('slide-right');
                btnAdmin.className = 'role-btn active';
                btnSiswa.className = 'role-btn inactive';
            } else {
                slider.classList.add('slide-right');
                btnAdmin.className = 'role-btn inactive';
                btnSiswa.className = 'role-btn active';
            }
        }
    </script>
</body>
</html>
