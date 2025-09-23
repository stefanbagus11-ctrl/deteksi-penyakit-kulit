<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skinalyze - Register</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .register-container {
            width: 100%;
            max-width: 450px;
            position: relative;
        }

        .register-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }

        .register-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #0ea5e9, #06b6d4);
        }

        .register-card::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(14, 165, 233, 0.03) 0%, transparent 70%);
            pointer-events: none;
        }

        .logo-section {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo {
            font-size: 32px;
            font-weight: bold;
            color: #0ea5e9;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 10px;
        }

        .logo-subtitle {
            color: #6b7280;
            font-size: 16px;
            font-weight: 400;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #374151;
            font-weight: 600;
            font-size: 14px;
        }

        .form-input {
            width: 100%;
            padding: 15px 18px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
        }

        .form-input:focus {
            outline: none;
            border-color: #0ea5e9;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
            background: rgba(255, 255, 255, 0.95);
        }

        .form-input::placeholder {
            color: #9ca3af;
        }

        .password-container {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6b7280;
            cursor: pointer;
            font-size: 18px;
            padding: 5px;
            border-radius: 4px;
            transition: color 0.3s ease;
        }

        .password-toggle:hover {
            color: #0ea5e9;
        }

        .register-button {
            width: 100%;
            background: linear-gradient(135deg, #0ea5e9, #06b6d4);
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(14, 165, 233, 0.4);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .register-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(14, 165, 233, 0.6);
        }

        .register-button:active {
            transform: translateY(0);
        }

        .login-section {
            text-align: center;
            padding: 25px;
            background: rgba(14, 165, 233, 0.05);
            border-radius: 15px;
            margin-top: 20px;
        }

        .login-text {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .login-link {
            color: #0ea5e9;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .login-link:hover {
            color: #0284c7;
            transform: translateX(3px);
        }

        .back-to-home {
            display: inline-block;
            margin-top: 15px;
            color: #6b7280;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .back-to-home:visited {
            color: #6b7280;
        }

        .back-to-home:hover {
            color: #0ea5e9;
            transform: translateX(-3px);
        }

        .error-message {
            color: #ef4444;
            font-size: 12px;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .register-card {
            animation: fadeInUp 0.6s ease forwards;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .register-card {
                padding: 30px 25px;
                margin: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-card">
            <div class="logo-section">
                <a href="/" class="logo">Skinalyze</a>
                <p class="logo-subtitle">Buat akun baru Anda</p>
            </div>

            <form id="registerForm" method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name Field -->
                <div class="form-group">
                    <label for="name" class="form-label">Nama</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-input"
                        placeholder="Masukkan nama Anda"
                        required
                        autofocus
                        autocomplete="name"
                        value="{{ old('name') }}"
                    >
                    <div class="error-message" id="nameError" style="display: none;"></div>
                     @error('name')<div class="error-message" style="display: block;">⚠ {{ $message }}</div>@enderror
                </div>

                <!-- Email Field -->
                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-input"
                        placeholder="Masukkan email Anda"
                        required
                        autocomplete="username"
                        value="{{ old('email') }}"
                    >
                    <div class="error-message" id="emailError" style="display: none;"></div>
                    @error('email')<div class="error-message" style="display: block;">⚠ {{ $message }}</div>@enderror
                </div>

                <!-- Password Field -->
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="password-container">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-input"
                            placeholder="Buat password Anda"
                            required
                            autocomplete="new-password"
                        >
                        <button type="button" class="password-toggle" onclick="togglePassword('password')">👁️</button>
                    </div>
                    <div class="error-message" id="passwordError" style="display: none;"></div>
                     @error('password')<div class="error-message" style="display: block;">⚠ {{ $message }}</div>@enderror
                </div>

                <!-- Confirm Password Field -->
                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    <div class="password-container">
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-input"
                            placeholder="Konfirmasi password Anda"
                            required
                            autocomplete="new-password"
                        >
                         <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation')">👁️</button>
                    </div>
                     <div class="error-message" id="passwordConfirmationError" style="display: none;"></div>
                </div>

                <div class="form-group">
                     <button type="submit" class="register-button" id="registerButton">
                         Daftar
                    </button>
                </div>
            </form>

            <!-- Login Section -->
            <div class="login-section">
                <p class="login-text">Sudah punya akun?</p>
                <a href="{{ route('login') }}" class="login-link">
                    Masuk di sini
                    <span>→</span>
                </a>
            </div>
            <!-- Back to Home -->
            <div style="text-align: center;">
                <a href="{{ url('/') }}" class="back-to-home">← Kembali ke Beranda</a>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(id) {
            const passwordInput = document.getElementById(id);
            const toggleButton = passwordInput.nextElementSibling;

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleButton.textContent = '🙈';
            } else {
                passwordInput.type = 'password';
                toggleButton.textContent = '👁️';
            }
        }

        document.getElementById('registerForm').addEventListener('submit', function(e) {
            e.preventDefault();
            hideErrors();

            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value.trim();
            const passwordConfirmation = document.getElementById('password_confirmation').value.trim();

            let hasErrors = false;

            if (!name) {
                showError('nameError', 'Nama diperlukan');
                hasErrors = true;
            }

            if (!email || !isValidEmail(email)) {
                showError('emailError', 'Email tidak valid');
                hasErrors = true;
            }

            if (!password) {
                showError('passwordError', 'Password diperlukan');
                hasErrors = true;
            } else if (password.length < 8) {
                 showError('passwordError', 'Password minimal 8 karakter');
                hasErrors = true;
            }

            if (password !== passwordConfirmation) {
                showError('passwordConfirmationError', 'Konfirmasi password tidak cocok');
                hasErrors = true;
            }

            if (hasErrors) {
                return;
            }

            this.submit();
        });

        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }

        function showError(elementId, message) {
            const errorElement = document.getElementById(elementId);
            errorElement.textContent = '⚠ ' + message;
            errorElement.style.display = 'block';
        }

        function hideErrors() {
            const errorElements = document.querySelectorAll('.error-message');
            errorElements.forEach(element => {
                // We only hide the JS-controlled errors, not the ones from Laravel
                if (element.id) {
                     element.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>
