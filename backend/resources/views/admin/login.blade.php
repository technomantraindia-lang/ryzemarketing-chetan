<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Login | Ryze Marketing</title>
    <link rel="icon" type="image/png" href="/uploads/ryze-logo.png?v=ryze" />
    <link rel="shortcut icon" type="image/png" href="/uploads/ryze-logo.png?v=ryze" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            padding: 20px;
        }
        .login-card {
            background: #fff;
            width: 100%;
            max-width: 420px;
            border-radius: 18px;
            padding: 34px 30px;
            box-shadow: 0 24px 50px rgba(0,0,0,0.35);
            border-top: 5px solid #ffc400;
        }
        .brand { text-align: center; margin-bottom: 24px; }
        .brand img { height: 48px; margin-bottom: 10px; }
        .brand h1 { font-size: 22px; font-weight: 800; color: #0f172a; }
        .brand p { font-size: 13.5px; color: #64748b; margin-top: 4px; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px; }
        input[type="email"], input[type="password"] {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14px;
        }
        input:focus { outline: none; border-color: #ffc400; }
        .btn-submit {
            width: 100%;
            padding: 12px;
            background: #ffc400;
            color: #0f172a;
            font-weight: 700;
            font-size: 15px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            margin-top: 6px;
        }
        .btn-submit:hover { background: #e6b000; }
        .alert { padding: 10px 12px; border-radius: 8px; margin-bottom: 16px; font-size: 13px; }
        .alert-error { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
        .alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="brand">
            <img src="{{ asset('uploads/ryze-logo.png') }}" alt="Ryze Marketing" />
            <h1>Admin Panel Login</h1>
            <p>Manage Portfolio Images &amp; Blog Posts</p>
        </div>

        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email', 'admin@ryzemarketing.in') }}" required autofocus />
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter password" required />
            </div>
            <button type="submit" class="btn-submit">Sign In to Dashboard</button>
        </form>
    </div>
</body>
</html>
