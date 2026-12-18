<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign In - CMS Portal</title>
    <style>
        :root {
            --navy-950: #050b16;
            --navy-900: #0b162a;
            --navy-800: #132544;
            --gold-500: #d4af37;
            --gold-400: #f0cf65;
            --silver-100: #f8fafc;
            --silver-300: #cbd5e1;
            --silver-400: #94a3b8;
            --gold-line: rgba(212, 175, 55, 0.34);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: var(--silver-100);
            background:
                radial-gradient(circle at 15% 20%, rgba(212, 175, 55, 0.16), transparent 40%),
                radial-gradient(circle at 88% 82%, rgba(29, 78, 216, 0.22), transparent 45%),
                var(--navy-950);
        }
        .portal {
            width: 100%;
            max-width: 980px;
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            border-radius: 22px;
            overflow: hidden;
            border: 1px solid var(--gold-line);
            background: var(--navy-900);
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.6);
        }
        .brand-side {
            padding: 44px 38px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: linear-gradient(165deg, #060e1d 0%, #0f1f3d 62%, #192d52 100%);
            border-right: 1px solid var(--gold-line);
        }
        .pill {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 999px;
            border: 1px solid var(--gold-line);
            color: var(--gold-400);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            width: fit-content;
        }
        .brand-copy { margin: 28px 0; }
        .brand-copy h1 {
            margin: 0 0 12px;
            font-size: 34px;
            line-height: 1.12;
            color: var(--gold-400);
        }
        .brand-copy p {
            margin: 0;
            color: var(--silver-300);
            font-size: 14.5px;
            line-height: 1.65;
        }
        .brand-note {
            padding-top: 16px;
            border-top: 1px solid rgba(212, 175, 55, 0.22);
            color: var(--silver-400);
            font-size: 12px;
        }
        .form-side {
            padding: 44px 38px;
            background: var(--navy-900);
        }
        .form-side h2 { margin: 0; font-size: 27px; color: var(--silver-100); }
        .form-sub { margin: 6px 0 22px; font-size: 13.5px; color: var(--silver-400); }
        .notice {
            padding: 11px 14px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13px;
            border: 1px solid rgba(212, 175, 55, 0.45);
            background: rgba(212, 175, 55, 0.12);
            color: var(--gold-400);
        }
        .notice-err {
            border-color: rgba(248, 113, 113, 0.6);
            background: rgba(127, 29, 29, 0.35);
            color: #fecaca;
        }
        .group { margin-bottom: 16px; }
        .group label {
            display: block;
            margin-bottom: 7px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--gold-400);
        }
        .pw-wrap { position: relative; }
        .group input[type="email"],
        .group input[type="password"],
        .group input[type="text"] {
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid rgba(148, 163, 184, 0.28);
            background: var(--navy-950);
            color: var(--silver-100);
            font-size: 14px;
            outline: none;
        }
        .group input:focus {
            border-color: var(--gold-500);
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.18);
        }
        .pw-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: var(--gold-400);
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            padding: 4px 6px;
        }
        .row-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin: 6px 0 22px;
            font-size: 13px;
        }
        .check {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--silver-300);
            cursor: pointer;
        }
        .check input { accent-color: var(--gold-500); }
        .gold-link {
            color: var(--gold-400);
            text-decoration: none;
            font-weight: 600;
        }
        .gold-link:hover { text-decoration: underline; }
        .submit-gold {
            width: 100%;
            padding: 13px 18px;
            border: 0;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--gold-500), var(--gold-400));
            color: var(--navy-950);
            font-size: 14.5px;
            font-weight: 800;
            letter-spacing: 0.04em;
            cursor: pointer;
        }
        .submit-gold:hover { filter: brightness(1.06); }
        @media (max-width: 820px) {
            .portal { grid-template-columns: 1fr; }
            .brand-side { border-right: 0; border-bottom: 1px solid var(--gold-line); padding: 28px; }
            .form-side { padding: 30px 24px; }
        }
    </style>
</head>
<body>
    <div class="portal">
        <aside class="brand-side">
            <span class="pill">CMS</span>
            <div class="brand-copy">
                <h1>CMS Portal</h1>
                <p>Welcome back, sign in to continue.</p>
            </div>
            <div class="brand-note">Welcome to your workspace</div>
        </aside>

        <main class="form-side">
            <h2>Sign in</h2>
            <p class="form-sub">Access your workspace</p>

            @if (session('status'))
                <div class="notice">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="notice notice-err">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}">
                @csrf

                <div class="group">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                </div>

                <div class="group">
                    <label for="password">Password</label>
                    <div class="pw-wrap">
                        <input id="password" type="password" name="password" required autocomplete="current-password">
                        <button type="button" class="pw-toggle" id="pwToggle">Show</button>
                    </div>
                </div>

                <div class="row-meta">
                    <label class="check">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span>Remember me</span>
                    </label>
                    @if (Route::has('register'))
                        <a class="gold-link" href="{{ route('register') }}">Create account</a>
                    @endif
                </div>

                <button type="submit" class="submit-gold">Sign In</button>
            </form>
        </main>
    </div>

    <script>
        (function () {
            const btn = document.getElementById('pwToggle');
            const input = document.getElementById('password');
            if (!btn || !input) return;
            btn.addEventListener('click', function () {
                const hidden = input.type === 'password';
                input.type = hidden ? 'text' : 'password';
                btn.textContent = hidden ? 'Hide' : 'Show';
            });
        })();
    </script>
</body>
</html>