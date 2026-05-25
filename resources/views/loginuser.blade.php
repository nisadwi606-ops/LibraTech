<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login User</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #f5efe6 0%, #ead7c0 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
    }

    .card {
      display: flex;
      border-radius: 16px;
      overflow: hidden;
      width: 380px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.10);
      background: #fff;
    }

    .card-left {
      background: #E8C9A8;
      width: 130px;
      flex-shrink: 0;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .card-right {
      flex: 1;
      padding: 32px 24px;
    }

    .card-right h2 {
      font-size: 18px;
      font-weight: 600;
      color: #222;
      margin-bottom: 6px;
    }

    .subtitle {
      font-size: 12px;
      color: #9b7657;
      margin-bottom: 20px;
    }

    .field {
      display: flex;
      align-items: center;
      gap: 8px;
      border-bottom: 1px solid #ddd;
      padding: 7px 0;
      margin-bottom: 12px;
    }

    .field svg {
      flex-shrink: 0;
      opacity: 0.4;
    }

    .field input {
      border: none;
      outline: none;
      font-size: 13px;
      color: #333;
      background: transparent;
      width: 100%;
      font-family: inherit;
    }

    .field input::placeholder { color: #bbb; }

    .btn {
      width: 100%;
      padding: 10px;
      border-radius: 20px;
      border: none;
      background: #C9996A;
      color: #fff;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      margin-top: 16px;
      font-family: inherit;
      transition: background 0.2s;
    }

    .btn:hover { background: #b8865a; }

    .link-text {
      font-size: 12px;
      color: #999;
      text-align: center;
      margin-top: 12px;
    }

    .link-text a {
      color: #C9996A;
      text-decoration: none;
      font-weight: 600;
    }

    .alert-success {
      background: #e8f7ec;
      border: 1px solid #b7e4c7;
      color: #1f6f43;
      border-radius: 10px;
      font-size: 12px;
      padding: 10px 12px;
      margin-bottom: 14px;
    }

    .alert-danger {
      background: #fde8e8;
      border: 1px solid #f5c2c7;
      color: #9b1c1c;
      border-radius: 10px;
      font-size: 12px;
      padding: 10px 12px;
      margin-bottom: 14px;
    }

  </style>
</head>
<body>

<div class="card">
  <div class="card-left">
    <img src="{{ asset('asset/logologin.remove.png') }}" width="50" alt="Logo login user">
  </div>
  <div class="card-right">
    <h2>Login User</h2>
    <p class="subtitle">Masuk sebagai anggota perpustakaan.</p>
    @if (session('success'))
      <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->has('login'))
      <div class="alert-danger">{{ $errors->first('login') }}</div>
    @endif

    <form method="POST" action="{{ route('login.user.submit') }}">
      @csrf

      <div class="field">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#333" stroke-width="1.8">
          <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
          <circle cx="12" cy="7" r="4"/>
        </svg>
        <input type="text" name="username" placeholder="Username" autocomplete="username" value="{{ old('username') }}" required />
      </div>

      <div class="field">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#333" stroke-width="1.8">
          <rect x="2" y="4" width="20" height="16" rx="2"/>
          <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
        </svg>
        <input type="email" name="email" placeholder="Email" autocomplete="email" value="{{ old('email') }}" required />
      </div>

      <div class="field">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#333" stroke-width="1.8">
          <rect x="3" y="11" width="18" height="11" rx="2"/>
          <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
        </svg>
        <input type="password" name="password" placeholder="Password" autocomplete="current-password" required />
      </div>

      <button class="btn" type="submit">Login</button>
      <p class="link-text">Belum punya akun? <a href="{{ route('register') }}">Register</a></p>
    </form>
  </div>
</div>

</body>
</html>
