<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign Up - CMS Portal</title>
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
            max-width: 1020px;
            display: grid;
            grid-template-columns: 0.95fr 1.15fr;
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
            padding: 40px 38px;
            background: var(--navy-900);
        }
        .form-side h2 { margin: 0; font-size: 26px; color: var(--silver-100); }
        .form-sub { margin: 6px 0 20px; font-size: 13.5px; color: var(--silver-400); }
        .notice-err {
            padding: 11px 14px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 13px;
            border: 1px solid rgba(248, 113, 113, 0.6);
            background: rgba(127, 29, 29, 0.35);
            color: #fecaca;
        }
        .group { margin-bottom: 14px; }
        .group label {
            display: block;
            margin-bottom: 6px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--gold-400);
        }
        .pw-wrap { position: relative; }
        .group input,
        .group select {
            width: 100%;
            padding: 11px 14px;
            border-radius: 10px;
            border: 1px solid rgba(148, 163, 184, 0.28);
            background: var(--navy-950);
            color: var(--silver-100);
            font-size: 14px;
            outline: none;
        }
        .group input:focus,
        .group select:focus {
            border-color: var(--gold-500);
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.18);
        }
        .field-err {
            margin-top: 5px;
            font-size: 12px;
            color: #fca5a5;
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
        .submit-gold {
            width: 100%;
            margin-top: 8px;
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
        .foot-link {
            margin-top: 16px;
            text-align: center;
            font-size: 13px;
            color: var(--silver-400);
        }
        .gold-link {
            color: var(--gold-400);
            text-decoration: none;
            font-weight: 600;
        }
        .gold-link:hover { text-decoration: underline; }
        @media (max-width: 860px) {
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
                <p>Welcome, create your account to submit and track requests.</p>
            </div>
            <div class="brand-note">Welcome to your workspace</div>
        </aside>

        <main class="form-side">
            <h2>Create Customer Account</h2>
            <p class="form-sub">Select an active company to view services</p>

            @if ($errors->any())
                <div class="notice-err">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('register.submit') }}">
                @csrf

                <div class="group">
                    <label for="name">Full Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
                    @error('name')<div class="field-err">{{ $message }}</div>@enderror
                </div>

                <div class="group">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
                    @error('email')<div class="field-err">{{ $message }}</div>@enderror
                </div>

                <div class="group">
                    <label for="company_id">Company</label>
                    <select id="company_id" name="company_id" required>
                        <option value="">-- Select Active Company --</option>
                        @foreach(($companies ?? collect()) as $company)
                            <option value="{{ $company->id }}" {{ (string) old('company_id') === (string) $company->id ? 'selected' : '' }}>
                                {{ $company->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('company_id')<div class="field-err">{{ $message }}</div>@enderror
                </div>

                <div class="group">
                    <label for="password">Password</label>
                    <div class="pw-wrap">
                        <input id="password" type="password" name="password" required autocomplete="new-password">
                        <button type="button" class="pw-toggle" data-target="password">Show</button>
                    </div>
                    @error('password')<div class="field-err">{{ $message }}</div>@enderror
                </div>

                <div class="group">
                    <label for="password_confirmation">Confirm Password</label>
                    <div class="pw-wrap">
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
                        <button type="button" class="pw-toggle" data-target="password_confirmation">Show</button>
                    </div>
                </div>

                <button type="submit" class="submit-gold">Sign Up</button>

                <div class="foot-link">
                    Already have an account?
                    <a class="gold-link" href="{{ route('login') }}">Sign in</a>
                </div>
            </form>
        </main>
    </div>

    <script>
        (function () {
            document.querySelectorAll('.pw-toggle').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const input = document.getElementById(btn.dataset.target);
                    if (!input) return;
                    const hidden = input.type === 'password';
                    input.type = hidden ? 'text' : 'password';
                    btn.textContent = hidden ? 'Hide' : 'Show';
                });
            });
        })();
    </script>
    
</body>
</html>