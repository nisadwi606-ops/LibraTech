<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Petugas LibraTech</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --sidebar: #c9946f;
      --canvas: #e8ccb1;
      --hero: #aa7f5f;
      --panel: #ededed;
      --chip: #ae825f;
      --text: #161616;
      --light: #f7f7f7;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      min-height: 100vh;
      font-family: 'Manrope', sans-serif;
      color: var(--text);
      background: var(--canvas);
    }

    .layout {
      min-height: 100vh;
      display: grid;
      grid-template-columns: 240px 1fr;
    }

    .sidebar {
      background: var(--sidebar);
      padding: 42px 18px 30px;
      display: flex;
      flex-direction: column;
    }

    .menu {
      list-style: none;
      display: grid;
      gap: 14px;
      margin-top: 8px;
    }

    .menu a,
    .logout-btn {
      display: flex;
      align-items: center;
      gap: 18px;
      width: 100%;
      border: 0;
      background: transparent;
      text-decoration: none;
      color: #111;
      font-family: 'Manrope', sans-serif;
      font-size: clamp(16px, 1.1vw, 20px);
      font-weight: 600;
      cursor: pointer;
      padding: 8px;
      border-radius: 10px;
      transition: opacity 0.2s ease;
    }

    .menu a:hover,
    .logout-btn:hover {
      opacity: 0.75;
    }

    .menu svg {
      width: 26px;
      height: 26px;
      stroke: #111;
      stroke-width: 1.9;
      stroke-linecap: round;
      stroke-linejoin: round;
      fill: none;
      flex: 0 0 auto;
    }

    .logout-wrap {
      margin-top: 24px;
    }

    .main {
      padding: 30px 34px;
    }

    .hero {
      border-radius: 24px;
      background: var(--hero);
      color: #fff;
      padding: 22px 26px;
      min-height: 160px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
    }

    .hero h1 {
      font-size: clamp(28px, 2.2vw, 40px);
      line-height: 1.1;
      font-weight: 500;
      margin-bottom: 14px;
    }

    .hero p {
      font-size: clamp(16px, 1.2vw, 20px);
      line-height: 1.35;
      max-width: 460px;
      font-weight: 400;
    }

    .hero-brand {
      text-align: center;
      min-width: 150px;
    }

    .hero-brand img {
      width: 84px;
      height: auto;
      object-fit: contain;
      margin-bottom: 8px;
    }

    .hero-brand span {
      color: #f4c796;
      font-size: clamp(20px, 1.4vw, 28px);
      font-weight: 500;
    }

    .stats {
      margin-top: 30px;
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 16px;
      padding: 0;
    }

    .stat {
      border-radius: 20px;
      background: var(--panel);
      min-height: 130px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      padding: 16px;
      text-align: center;
    }

    .stat strong {
      font-size: clamp(34px, 2.4vw, 46px);
      font-weight: 500;
      line-height: 1;
      margin-bottom: 8px;
    }

    .stat span {
      font-size: clamp(16px, 1.2vw, 20px);
      font-weight: 500;
      line-height: 1.2;
    }

    .quick-panel {
      margin-top: 30px;
      border-radius: 22px;
      background: var(--panel);
      min-height: 260px;
      padding: 24px;
    }

    .quick-panel h2 {
      font-size: clamp(24px, 1.8vw, 30px);
      font-weight: 500;
      margin-bottom: 18px;
    }

    .quick-actions {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 18px;
    }

    .quick-actions a {
      border-radius: 999px;
      min-height: 54px;
      background: var(--chip);
      color: #f7efe9;
      font-size: clamp(15px, 1vw, 17px);
      font-weight: 500;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 10px 14px;
      transition: filter 0.2s ease;
    }

    .quick-actions a:hover {
      filter: brightness(0.94);
    }

    .quick-note {
      margin-top: 16px;
      font-size: clamp(14px, 1vw, 16px);
      color: #5c5c5c;
    }

    @media (max-width: 1200px) {
      .layout {
        grid-template-columns: 1fr;
      }

      .sidebar {
        padding: 26px 18px;
      }

      .menu {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
      }

      .logout-wrap {
        margin-top: 0;
      }

      .main {
        padding: 22px 18px 30px;
      }

      .hero {
        border-radius: 20px;
        flex-direction: column;
        align-items: flex-start;
      }

      .hero-brand {
        min-width: 0;
      }

      .stats {
        grid-template-columns: 1fr;
        padding: 0;
        margin-top: 22px;
      }

      .stat {
        border-radius: 18px;
        min-height: 116px;
      }

      .quick-panel {
        border-radius: 20px;
        min-height: 0;
      }

      .quick-actions {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <div class="layout">
    <aside class="sidebar">
      <nav aria-label="Menu Petugas">
        <ul class="menu">
          <li>
            <a href="{{ route('dashboardpetugas') }}">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M4 20V11h4v9"></path>
                <path d="M10 20V6h4v14"></path>
                <path d="M16 20V9h4v11"></path>
              </svg>
              <span>Dashboard</span>
            </a>
          </li>
          <li>
            <a href="{{ route('petugas.buku') }}">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M5 3h6v18H5z"></path>
                <path d="M13 4h6v17h-6z"></path>
                <path d="M7 7h2"></path>
                <path d="M15 8h2"></path>
              </svg>
              <span>Kelola Buku</span>
            </a>
          </li>
          <li>
            <a href="{{ route('petugas.peminjaman') }}">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <rect x="6" y="3" width="12" height="18" rx="1.5"></rect>
                <path d="M9 8h6"></path>
                <path d="M9 12h6"></path>
                <path d="M9 16h4"></path>
              </svg>
              <span>Peminjaman</span>
            </a>
          </li>
          <li>
            <a href="{{ route('petugas.pengembalian') }}">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M20 7v10a2 2 0 0 1-2 2H6"></path>
                <path d="M4 17V7a2 2 0 0 1 2-2h12"></path>
                <path d="m9 12 2 2 4-4"></path>
              </svg>
              <span>Pengembalian Buku</span>
            </a>
          </li>
          <li>
            <a href="{{ route('petugas.laporan') }}">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M4 19h16"></path>
                <path d="M6 19V8"></path>
                <path d="M10 19v-5"></path>
                <path d="M14 19V4"></path>
                <path d="M18 19v-9"></path>
              </svg>
              <span>Laporan</span>
            </a>
          </li>
          <li class="logout-wrap">
            <form method="POST" action="{{ route('logout.petugas') }}">
              @csrf
              <button class="logout-btn" type="submit">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M9 20H4V4h5"></path>
                  <path d="M15 16l5-4-5-4"></path>
                  <path d="M20 12H9"></path>
                </svg>
                <span>Keluar</span>
              </button>
            </form>
          </li>
        </ul>
      </nav>
    </aside>

    <main class="main">
      <header class="hero">
        <div>
          <h1>Dashboard Petugas</h1>
          <p>Pusat Akses Untuk Mengatur<br>Perpustakaan</p>
        </div>

        <div class="hero-brand">
          <img src="{{ asset('asset/logobuku.remove.png') }}" alt="Logo LibraTech">
          <span>LibraTech</span>
        </div>
      </header>

      <section class="stats" aria-label="Ringkasan data">
        <article class="stat">
          <strong>{{ $booksCount }}</strong>
          <span>Total Buku</span>
        </article>
        <article class="stat">
          <strong>{{ $activeLoansCount }}</strong>
          <span>Total Peminjam</span>
        </article>
        <article class="stat">
          <strong>{{ $pendingLoansCount }}</strong>
          <span>Menunggu Setuju</span>
        </article>
      </section>

      <section class="quick-panel" aria-label="Aktivitas Cepat" id="laporan">
        <h2>Aktivitas Cepat</h2>
        <div class="quick-actions">
          <a href="{{ route('dashboardpetugas') }}">Dashboard</a>
          <a href="{{ route('petugas.buku') }}">Kelola Buku</a>
          <a href="{{ route('petugas.peminjaman') }}">Peminjaman</a>
          <a href="{{ route('petugas.pengembalian') }}">Pengembalian Buku</a>
          <a href="{{ route('petugas.laporan.kembali') }}">Pengembalian</a>
          <a href="{{ route('petugas.laporan') }}">Laporan</a>
        </div>
        <p class="quick-note">Login sebagai: {{ $petugas['name'] }} ({{ $petugas['email'] }})</p>
      </section>
    </main>
  </div>
</body>
</html>
