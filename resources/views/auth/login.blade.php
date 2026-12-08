@php
    $settings = $settings ?? \App\Models\SiteSetting::pluck('value', 'key')->toArray();
    $loginPageTitle = $settings['login_page_title'] ?? 'Admin Login - Global One Health Confluence 2026';
    $loginLogo = !empty($settings['login_logo']) ? $settings['login_logo'] : ($settings['nav_logo_main'] ?? 'images/MMC-LOGO-2.jpg');
    $loginHeading = $settings['login_heading'] ?? 'Admin Portal';
    $loginSubtitle = $settings['login_subtitle'] ?? 'Secure access for Global One Health Confluence 2026';
    $loginEmailLabel = $settings['login_email_label'] ?? 'Email Address';
    $loginPasswordLabel = $settings['login_password_label'] ?? 'Password';
    $loginBtnText = $settings['login_btn_text'] ?? 'Login';
    $loginBackText = $settings['login_back_text'] ?? 'Back to Main Website';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $loginPageTitle }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --admin-bg: #F7F9FC;
            --admin-sidebar: #112340;
            --admin-primary: #00A896;
            --admin-text: #555555;
            --admin-white: #ffffff;
            --admin-border: #E2E8F0;
            --font-main: 'Poppins', sans-serif;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: var(--font-main); }
        body { background-color: var(--admin-bg); color: var(--admin-text); display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .btn-navy { background-color: var(--admin-sidebar); color: var(--admin-white); border: none; cursor: pointer; transition: background 0.3s; }
        .btn-navy:hover { background-color: #1A365D; }
    </style>
</head>
<body>

    <div style="width: 100%; max-width: 450px; padding: 20px;">
        <div style="background: var(--admin-white); padding: 40px; border-radius: 16px; box-shadow: 0 10px 25px rgba(17,35,64,0.08); border: 1px solid var(--admin-border);">
            
            <div style="text-align: center; margin-bottom: 30px;">
                <img src="{{ asset($loginLogo) }}" alt="Admin Logo" style="max-height: 90px; margin-bottom: 15px; mix-blend-mode: multiply;">
                <h3 style="font-size: 1.8rem; color: var(--admin-sidebar);">{{ $loginHeading }}</h3>
                <p style="color: var(--admin-text); margin-top: 5px;">{{ $loginSubtitle }}</p>
            </div>

            @if (session('status'))
                <div style="background: #d1fae5; border-left: 4px solid #10b981; padding: 14px; margin-bottom: 20px; border-radius: 4px; color: #065f46; font-size: 0.9rem;">
                    <i class="fa-solid fa-circle-check" style="margin-right: 5px;"></i> {{ session('status') }}
                </div>
            @endif

            @if (isset($errors) && $errors->any())
                <div style="background: rgba(239, 68, 68, 0.1); border-left: 4px solid #ef4444; padding: 15px; margin-bottom: 25px; border-radius: 4px;">
                    <ul style="list-style: none; color: #b91c1c; font-size: 0.9rem;">
                        @foreach ($errors->all() as $error)
                            <li><i class="fa-solid fa-circle-exclamation" style="margin-right: 5px;"></i> {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                
                <div style="margin-bottom: 20px;">
                    <label for="email" style="display: block; font-weight: 600; color: var(--admin-sidebar); margin-bottom: 8px;">{{ $loginEmailLabel }}</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                        style="width: 100%; padding: 12px 15px; border: 1px solid var(--admin-border); border-radius: 8px; font-size: 1rem; color: var(--admin-text); outline: none;">
                </div>

                <div style="margin-bottom: 18px;">
                    <label for="password" style="display: block; font-weight: 600; color: var(--admin-sidebar); margin-bottom: 8px;">{{ $loginPasswordLabel }}</label>
                    <div style="position: relative;">
                        <input type="password" id="password" name="password" required
                            style="width: 100%; padding: 12px 44px 12px 15px; border: 1px solid var(--admin-border); border-radius: 8px; font-size: 1rem; color: var(--admin-text); outline: none;">
                        <button type="button" onclick="toggleLoginPassword()" aria-label="Toggle password visibility" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #64748b; cursor: pointer; font-size: 1rem;">
                            <i class="fa-regular fa-eye" id="loginPassEye"></i>
                        </button>
                    </div>
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px;">
                    <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 0.9rem; color: var(--admin-text); cursor: pointer;">
                        <input type="checkbox" name="remember" value="1" style="accent-color: var(--admin-sidebar);"> Keep me signed in
                    </label>
                </div>

                <button type="submit" class="btn-navy" style="width: 100%; padding: 14px; border-radius: 8px; font-size: 1.1rem; font-weight: 600; display: flex; justify-content: center; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-right-to-bracket"></i> {{ $loginBtnText }}
                </button>
            </form>
            
            <div style="text-align: center; margin-top: 25px;">
                <a href="/" style="color: var(--admin-text); text-decoration: none; font-size: 0.9rem; transition: color 0.3s;">
                    <i class="fa-solid fa-arrow-left" style="margin-right: 5px;"></i> {{ $loginBackText }}
                </a>
            </div>
        </div>
    </div>

    <script>
        function toggleLoginPassword() {
            const input = document.getElementById('password');
            const eye = document.getElementById('loginPassEye');
            if (!input) return;
            if (input.type === 'password') {
                input.type = 'text';
                eye.classList.remove('fa-eye');
                eye.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                eye.classList.remove('fa-eye-slash');
                eye.classList.add('fa-eye');
            }
        }
    </script>

</body>
</html>
