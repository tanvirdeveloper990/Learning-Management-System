@php
$setting = \App\Models\Setting::first();
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="icon" type="image/png"
        href="{{ $setting->favicon ? Storage::url($setting->favicon) : asset('/assets/img/null.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --blue: #2563eb;
            --purple: #7c3aed;
            --gradient: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
            --dark: #1f2937;
            --muted: #6b7280;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(160deg, #eaf1ff 0%, #f3ecff 45%, #fdf1f7 100%);
            font-family: 'Manrope', sans-serif;
            overflow: hidden;
            position: relative;
        }

        /* ===================== AMBIENT BACKGROUND ===================== */
        .stage {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
        }

        .blob {
            position: absolute;
            border-radius: 50%;
            opacity: .55;
            filter: blur(2px);
            animation: floatBlob 6s ease-in-out infinite;
        }
        .blob--1 { width: 110px; height: 110px; background: #bfdbfe; top: 8%; left: 7%; animation-delay: 0s; }
        .blob--2 { width: 80px;  height: 80px;  background: #fbcfe8; top: 12%; right: 9%; animation-delay: 1s; }
        .blob--3 { width: 90px;  height: 90px;  background: #ddd6fe; bottom: 10%; left: 10%; animation-delay: 2s; }
        .blob--4 { width: 70px;  height: 70px;  background: #bbf7d0; bottom: 15%; right: 7%; animation-delay: 1.5s; }
        .blob--5 { width: 60px;  height: 60px;  background: #fde68a; top: 45%; left: 4%; animation-delay: .7s; }
        .blob--6 { width: 65px;  height: 65px;  background: #fecaca; top: 40%; right: 5%; animation-delay: 2.2s; }

        @keyframes floatBlob {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-18px); }
        }

        /* math symbols floating around */
        .math-sym {
            position: absolute;
            font-family: 'Baloo 2', sans-serif;
            font-weight: 800;
            color: rgba(124, 58, 237, .18);
            animation: floatBlob 5.5s ease-in-out infinite;
            user-select: none;
            pointer-events: none;
        }
        .math-sym--1 { font-size: 60px; top: 6%; left: 20%; animation-delay: .2s; color: rgba(37,99,235,.16); }
        .math-sym--2 { font-size: 46px; top: 18%; right: 22%; animation-delay: 1.4s; }
        .math-sym--3 { font-size: 54px; bottom: 20%; left: 22%; animation-delay: .9s; color: rgba(37,99,235,.16); }
        .math-sym--4 { font-size: 42px; bottom: 8%; right: 24%; animation-delay: 1.9s; }
        .math-sym--5 { font-size: 38px; top: 50%; left: 14%; animation-delay: 2.4s; }
        .math-sym--6 { font-size: 44px; top: 55%; right: 15%; animation-delay: .5s; color: rgba(37,99,235,.16); }

        .emoji-float {
            position: absolute;
            font-size: 1.9rem;
            opacity: .9;
            animation: floatBlob 5s ease-in-out infinite;
        }
        .emoji--1 { top: 10%; left: 42%; animation-delay: .3s; }
        .emoji--2 { bottom: 12%; right: 40%; animation-delay: 1.6s; }

        @media (prefers-reduced-motion: reduce) {
            .blob, .math-sym, .emoji-float { animation: none !important; }
        }

        /* ===================== CENTER STAGE ===================== */
        .center-wrap {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .login-col {
            width: 100%;
            max-width: 430px;
        }

        .brand-tag-wrap {
            text-align: center;
            margin-bottom: 20px;
        }
        .brand-tag {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 8px 20px;
            border-radius: 999px;
            background: rgba(255,255,255,.75);
            box-shadow: 0 6px 18px rgba(124,58,237,.12);
        }
        .brand-tag i { color: var(--purple); font-size: 13px; }
        .brand-tag span {
            font-family: 'Baloo 2', sans-serif;
            font-size: 13px;
            letter-spacing: .08em;
            color: var(--dark);
            font-weight: 700;
            text-transform: uppercase;
        }

        /* ---- Card ---- */
        .login-card {
            position: relative;
            background: #fff;
            border-radius: 28px;
            padding: 42px 38px 34px;
            box-shadow: 0 20px 50px rgba(79, 70, 229, .14);
        }

        .icon-badge {
            width: 74px;
            height: 74px;
            margin: 0 auto 16px;
            border-radius: 22px;
            background: var(--gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.1rem;
            box-shadow: 0 10px 24px rgba(37, 99, 235, .3);
        }

        .login-head { text-align: center; margin-bottom: 26px; }
        .login-head h1 {
            font-family: 'Baloo 2', sans-serif;
            font-size: 1.55rem;
            font-weight: 800;
            margin: 0 0 6px;
            color: var(--dark);
        }
        .login-head p {
            margin: 0;
            font-size: .88rem;
            color: var(--muted);
        }

        .field-label {
            font-size: .84rem;
            font-weight: 700;
            color: #374151;
            margin-bottom: 6px;
            display: block;
        }

        .field-wrap { position: relative; margin-bottom: 18px; }
        .field-wrap i.field-ico {
            position: absolute;
            left: 15px; top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: .92rem;
            pointer-events: none;
            transition: color .15s ease;
        }
        .field-wrap input {
            width: 100%;
            background: #f9fafc;
            border: 2px solid #eef0f5;
            color: var(--dark);
            border-radius: 14px;
            padding: 12px 14px 12px 42px;
            font-size: .92rem;
            font-family: 'Manrope', sans-serif;
            outline: none;
            transition: all .2s ease;
        }
        .field-wrap input::placeholder { color: #b0b3bc; }
        .field-wrap input:focus {
            border-color: var(--blue);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(37,99,235,.1);
        }
        .field-wrap input:focus ~ i.field-ico { color: var(--blue); }
        .field-wrap input.is-invalid { border-color: #ef4444; }

        .toggle-eye {
            position: absolute;
            right: 6px; top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: #9ca3af;
            width: 34px; height: 34px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            transition: color .15s ease, background .15s ease;
        }
        .toggle-eye:hover { color: var(--blue); background: rgba(37,99,235,.08); }

        .field-error {
            font-size: .76rem;
            color: #ef4444;
            margin-top: 6px;
            font-weight: 600;
        }

        .row-between {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 4px 0 22px;
        }

        .remember-check {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: .8rem;
            color: var(--muted);
        }
        .remember-check input {
            width: 16px; height: 16px;
            accent-color: var(--blue);
            cursor: pointer;
        }
        .remember-check label { cursor: pointer; user-select: none; }

        .btn-signin {
            width: 100%;
            background: var(--gradient);
            border: none;
            color: #fff;
            font-family: 'Baloo 2', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            padding: 13px;
            border-radius: 50px;
            cursor: pointer;
            transition: transform .18s ease, box-shadow .18s ease;
            box-shadow: 0 10px 24px rgba(37,99,235,.28);
        }
        .btn-signin:hover { transform: translateY(-2px); box-shadow: 0 14px 30px rgba(37,99,235,.36); }
        .btn-signin:active { transform: translateY(0); }

        .foot-note {
            text-align: center;
            margin-top: 20px;
            font-size: .74rem;
            letter-spacing: .04em;
            color: #9ca3af;
        }
        .foot-note i { color: var(--purple); }

        @media (max-width: 420px) {
            .login-card { padding: 34px 24px 26px; border-radius: 22px; }
            .login-head h1 { font-size: 1.3rem; }
            .math-sym, .emoji-float { display: none; }
        }
    </style>
</head>

<body>

    <div class="stage">
        <div class="blob blob--1"></div>
        <div class="blob blob--2"></div>
        <div class="blob blob--3"></div>
        <div class="blob blob--4"></div>
        <div class="blob blob--5"></div>
        <div class="blob blob--6"></div>

        <div class="math-sym math-sym--1">+</div>
        <div class="math-sym math-sym--2">÷</div>
        <div class="math-sym math-sym--3">×</div>
        <div class="math-sym math-sym--4">π</div>
        <div class="math-sym math-sym--5">√</div>
        <div class="math-sym math-sym--6">=</div>

        <div class="emoji-float emoji--1">📐</div>
        <div class="emoji-float emoji--2">✏️</div>
    </div>

    <div class="center-wrap">
        <div class="login-col">

            <div class="brand-tag-wrap">
                <div class="brand-tag">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Admin Panel</span>
                </div>
            </div>

            <div class="login-card">

                <div class="icon-badge">🧮</div>

                <div class="login-head">
                    <h1>Welcome Back, Admin</h1>
                    <p>Sign in to manage your dashboard</p>
                </div>

                <form method="POST" action="{{ route('admin.login') }}">
                    @csrf

                    <!-- Email -->
                    <div class="mb-1">
                        <label class="field-label">Email</label>
                        <div class="field-wrap">
                            <i class="fa-solid fa-envelope field-ico"></i>
                            <input type="email" name="email" value="{{ old('email') }}"
                                class="@error('email') is-invalid @enderror"
                                placeholder="you@company.com" autofocus autocomplete="username">
                        </div>
                        @error('email')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-1">
                        <label class="field-label">Password</label>
                        <div class="field-wrap">
                            <i class="fa-solid fa-lock field-ico"></i>
                            <input type="password" name="password" id="passwordField"
                                class="@error('password') is-invalid @enderror"
                                placeholder="••••••••" autocomplete="current-password">
                            <button type="button" class="toggle-eye" id="togglePassword" aria-label="Show password">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row-between">
                        <div class="remember-check">
                            <input type="checkbox" id="rememberMe" name="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label for="rememberMe">Remember me</label>
                        </div>
                    </div>

                    <button type="submit" class="btn-signin">Sign In</button>
                </form>
            </div>

            <p class="foot-note"><i class="fa-solid fa-lock-keyhole"></i> Secure Admin Access</p>

        </div>
    </div>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const field = document.getElementById('passwordField');
            const icon  = this.querySelector('i');
            const isPw  = field.type === 'password';
            field.type  = isPw ? 'text' : 'password';
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
            this.setAttribute('aria-label', isPw ? 'Hide password' : 'Show password');
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>