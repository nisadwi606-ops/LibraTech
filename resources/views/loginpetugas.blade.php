<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login Petugas</title>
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

    .alert {
      margin-bottom: 14px;
      padding: 10px 12px;
      border-radius: 10px;
      font-size: 12px;
      font-weight: 700;
    }

    .alert-danger {
      background: #ffe1dc;
      color: #9a2c1d;
    }

    .alert-success {
      background: #e8f7ec;
      color: #1f6f43;
    }

  </style>
</head>
<body>

<div class="card">
  <div class="card-left">
    <img src="{{ asset('asset/logologin.remove.png') }}" width="50" alt="Logo login petugas">
  </div>
  <div class="card-right">
    <h2>Login Petugas</h2>
    <p class="subtitle">Masuk untuk operasional layanan perpustakaan.</p>

    @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
      <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login.petugas.submit') }}">
      @csrf
      <div class="field">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#333" stroke-width="1.8">
          <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
          <circle cx="12" cy="7" r="4"/>
        </svg>
        <input type="text" name="username" value="{{ old('username') }}" placeholder="Username Petugas" required />
      </div>

      <div class="field">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#333" stroke-width="1.8">
          <rect x="2" y="4" width="20" height="16" rx="2"/>
          <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
        </svg>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email Petugas" required />
      </div>

      <div class="field">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#333" stroke-width="1.8">
          <rect x="3" y="11" width="18" height="11" rx="2"/>
          <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
        </svg>
        <input type="password" name="password" placeholder="Password" required />
      </div>

      <button class="btn" type="submit">Login Petugas</button>
    </form>
  </div>
</div>

</body>
</html>
