<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — LetterFlow</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 14px; background: #F5F5F3; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-box { background: #fff; border: 1px solid #E8E8E5; border-radius: 14px; padding: 36px; width: 100%; max-width: 380px; }
        .login-logo { font-size: 20px; font-weight: 700; color: #1A1A17; margin-bottom: 4px; }
        .login-sub  { font-size: 13px; color: #888780; margin-bottom: 28px; }
        .form-group { margin-bottom: 16px; }
        .form-label { display: block; font-size: 12px; font-weight: 500; color: #5A5955; margin-bottom: 5px; }
        .form-control { width: 100%; padding: 10px 12px; border: 1px solid #D1D0CC; border-radius: 8px; font-size: 14px; background: #fff; color: #1A1A17; }
        .form-control:focus { outline: none; border-color: #1D4ED8; box-shadow: 0 0 0 3px rgba(29,78,216,.1); }
        .btn-submit { width: 100%; padding: 11px; border-radius: 8px; font-size: 14px; font-weight: 500; cursor: pointer; border: none; background: #1D4ED8; color: #fff; margin-top: 8px; }
        .btn-submit:hover { background: #1E40AF; }
        .error-box  { background: #FEE2E2; color: #991B1B; border: 1px solid #FECACA; border-radius: 8px; padding: 10px 14px; font-size: 13px; margin-bottom: 16px; }
        .remember   { display: flex; align-items: center; gap: 8px; font-size: 13px; color: #5A5955; margin-top: 12px; }
        .divider    { border: none; border-top: 1px solid #E8E8E5; margin: 20px 0; }
        .hint       { font-size: 12px; color: #AEADA8; text-align: center; line-height: 1.6; }
    </style>
</head>
<body>
<div class="login-box">
    <div class="login-logo">LetterFlow</div>
    <div class="login-sub">Letter Permission System</div>

    @if($errors->any())
        <div class="error-box">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <div class="form-group">
            <label class="form-label" for="email">Email address</label>
            <input class="form-control" type="email" id="email" name="email"
                   value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
        </div>
        <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <input class="form-control" type="password" id="password" name="password"
                   placeholder="••••••••" required>
        </div>
        <label class="remember">
            <input type="checkbox" name="remember"> Remember me
        </label>
        <button type="submit" class="btn-submit">Sign in</button>
    </form>

    <hr class="divider">
    <div class="hint">
        <strong>Demo accounts</strong><br>
        Admin: admin@lettersystem.com / Admin@1234<br>
        Secretary: siti@lettersystem.com / Secretary@1234
    </div>
</div>
</body>
</html>
