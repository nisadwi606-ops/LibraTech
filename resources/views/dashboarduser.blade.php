<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard LibraTech</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lilita+One&family=Manrope:wght@400;500;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --ink: #f7f2ed;
      --muted: rgba(255, 246, 239, 0.82);
      --accent: #d9a06d;
      --accent-dark: #9b663b;
      --shadow: rgba(15, 7, 4, 0.36);
      --footer: #655a59;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      min-height: 100vh;
      font-family: 'Manrope', sans-serif;
      color: var(--ink);
      background: var(--footer);
    }

    .dashboard-shell {
      position: relative;
      min-height: 100vh;
      overflow: hidden;
      background:
        linear-gradient(180deg, rgba(20, 9, 6, 0.52) 0%, rgba(20, 9, 6, 0.58) 100%),
        url("{{ asset('asset/RUANGBC.jpg') }}") center center / cover no-repeat;
    }

    .dashboard-shell::after {
      content: "";
      position: absolute;
      inset: 0;
      background:
        radial-gradient(circle at 18% 12%, rgba(255, 255, 255, 0.10), transparent 14%),
        radial-gradient(circle at 58% 10%, rgba(255, 255, 255, 0.08), transparent 16%),
        radial-gradient(circle at 86% 18%, rgba(255, 255, 255, 0.06), transparent 15%);
      pointer-events: none;
    }

    .topbar {
      position: relative;
      z-index: 2;
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 32px;
      padding: 28px 44px 0;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 18px;
      min-width: 280px;
    }

    .brand img {
      width: 118px;
      height: auto;
      object-fit: contain;
      filter: drop-shadow(0 12px 24px rgba(0, 0, 0, 0.22));
    }

    .brand-name {
      font-size: 30px;
      font-weight: 500;
      color: #f4c18f;
      letter-spacing: 0.4px;
    }

    .nav-cluster {
      display: flex;
      align-items: center;
      gap: 34px;
      margin-left: auto;
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 30px;
      list-style: none;
    }

    .nav-links a {
      color: var(--ink);
      text-decoration: none;
      font-size: 26px;
      font-weight: 500;
      text-shadow: 0 2px 10px rgba(0, 0, 0, 0.35);
      transition: opacity 0.2s ease;
    }

    .nav-links a:hover {
      opacity: 0.8;
    }

    .profile-button {
      width: 62px;
      height: 62px;
      border-radius: 50%;
      background: transparent;
      display: flex;
      align-items: center;
      justify-content: center;
      flex: 0 0 auto;
      border: 1px solid rgba(247, 242, 237, 0.28);
      box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.04);
      transition: background 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
    }

    .profile-button:hover {
      background: rgba(255, 255, 255, 0.06);
      border-color: rgba(247, 242, 237, 0.46);
      transform: translateY(-1px);
    }

    .profile-button svg {
      width: 34px;
      height: 34px;
      stroke: #f7f2ed;
      stroke-width: 1.9;
      fill: none;
      stroke-linecap: round;
      stroke-linejoin: round;
      filter: drop-shadow(0 2px 6px rgba(0, 0, 0, 0.28));
    }

    .profile-actions {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .logout-button {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-height: 46px;
      padding: 0 18px;
      border-radius: 999px;
      border: 1px solid rgba(247, 242, 237, 0.4);
      background: rgba(24, 10, 6, 0.28);
      color: var(--ink);
      font-family: 'Manrope', sans-serif;
      font-size: 18px;
      font-weight: 700;
      cursor: pointer;
      box-shadow: 0 8px 18px rgba(0, 0, 0, 0.18);
      transition: background 0.2s ease, border-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
    }

    .logout-button:hover {
      background: rgba(217, 160, 109, 0.32);
      border-color: rgba(255, 231, 210, 0.72);
      transform: translateY(-1px);
      box-shadow: 0 12px 20px rgba(0, 0, 0, 0.24);
    }

    .hero {
      position: relative;
      z-index: 2;
      display: flex;
      flex-direction: column;
      justify-content: flex-start;
      min-height: calc(100vh - 190px);
      padding: 92px 0 0 88px;
    }

    .hero-grid {
      display: grid;
      grid-template-columns: minmax(320px, 780px) minmax(260px, 1fr);
      gap: 48px;
      align-items: start;
      width: min(100%, 1700px);
    }

    .hero-title {
      font-family: 'Lilita One', cursive;
      font-size: clamp(52px, 5.8vw, 106px);
      line-height: 1.18;
      letter-spacing: 1px;
      color: #fff;
      text-transform: uppercase;
      text-shadow: 0 8px 24px rgba(0, 0, 0, 0.34);
      max-width: 900px;
    }

    .hero-copy {
      align-self: center;
      max-width: 560px;
      padding-top: 148px;
      font-size: clamp(25px, 2.25vw, 54px);
      line-height: 1.18;
      color: var(--ink);
      text-shadow: 0 4px 18px rgba(0, 0, 0, 0.35);
    }

    .quick-panel {
      align-self: end;
      margin-top: 24px;
      max-width: 520px;
      padding: 22px;
      border-radius: 18px;
      background: rgba(14, 44, 45, 0.68);
      border: 1px solid rgba(206, 243, 232, 0.24);
      box-shadow: 0 18px 34px rgba(0, 0, 0, 0.24);
    }

    .quick-title {
      font-size: 18px;
      font-weight: 800;
      color: #d7fff0;
      margin-bottom: 14px;
    }

    .stat-row {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 12px;
      margin-bottom: 14px;
    }

    .stat-box {
      padding: 14px;
      border-radius: 12px;
      background: rgba(255, 255, 255, 0.09);
      border: 1px solid rgba(255, 255, 255, 0.12);
    }

    .stat-number {
      display: block;
      font-size: 30px;
      font-weight: 800;
      color: #fff;
      line-height: 1;
      margin-bottom: 6px;
    }

    .stat-label {
      color: rgba(247, 242, 237, 0.8);
      font-size: 13px;
      font-weight: 700;
    }

    .quick-actions-title {
      font-size: 15px;
      font-weight: 800;
      color: rgba(215, 255, 240, 0.92);
      margin-bottom: 10px;
    }

    .quick-actions-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 10px;
    }

    .quick-action {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-height: 40px;
      padding: 8px 10px;
      border-radius: 10px;
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.18);
      color: #ecfffa;
      text-decoration: none;
      font-size: 13px;
      font-weight: 800;
      text-align: center;
      transition: transform 0.2s ease, background 0.2s ease, border-color 0.2s ease;
    }

    .quick-action:hover {
      transform: translateY(-1px);
      background: rgba(217, 160, 109, 0.26);
      border-color: rgba(255, 231, 210, 0.72);
    }

    .alert {
      position: relative;
      z-index: 2;
      margin: 24px 44px 0;
      padding: 14px 18px;
      border-radius: 14px;
      font-size: 16px;
      font-weight: 800;
    }

    .alert-success {
      background: rgba(214, 246, 224, 0.95);
      color: #1e6845;
    }

    .alert-danger {
      background: rgba(255, 224, 217, 0.95);
      color: #963120;
    }

    .cta {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin-top: 62px;
      min-width: 280px;
      padding: 18px 38px;
      border-radius: 999px;
      background: var(--accent);
      color: white;
      text-decoration: none;
      font-size: 28px;
      font-weight: 700;
      letter-spacing: 0.2px;
      box-shadow: 0 18px 28px rgba(58, 28, 10, 0.22);
      transition: transform 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
    }

    .cta:hover {
      transform: translateY(-2px);
      background: #cb8f5a;
      box-shadow: 0 22px 30px rgba(58, 28, 10, 0.28);
    }

    .footer-strip {
      position: relative;
      z-index: 2;
      min-height: 158px;
      margin-top: 58px;
      background: rgba(101, 90, 89, 0.95);
    }

    .collections {
      position: relative;
      z-index: 2;
      margin: 24px 44px 0;
      padding: 30px;
      border-radius: 20px;
      background: rgba(20, 9, 6, 0.54);
      border: 1px solid rgba(247, 242, 237, 0.18);
      box-shadow: 0 20px 36px rgba(15, 7, 4, 0.28);
    }

    .collections.hidden {
      display: none;
    }

    .collections-title {
      font-family: 'Lilita One', cursive;
      font-size: clamp(30px, 3vw, 48px);
      letter-spacing: 0.8px;
      text-transform: uppercase;
      color: #fff;
      margin-bottom: 8px;
    }

    .collections-subtitle {
      color: var(--muted);
      font-size: 18px;
      margin-bottom: 22px;
    }

    .books-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 16px;
    }

    .book-card {
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(247, 242, 237, 0.16);
      border-radius: 14px;
      padding: 16px;
      display: flex;
      flex-direction: column;
      backdrop-filter: blur(1px);
    }

    .book-cover {
      width: 100%;
      height: 210px;
      object-fit: contain;
      border-radius: 10px;
      background: rgba(255, 255, 255, 0.06);
      margin-bottom: 12px;
      padding: 10px;
    }

    .book-title {
      font-size: 20px;
      font-weight: 800;
      color: #fff;
      line-height: 1.3;
      margin-bottom: 8px;
    }

    .book-meta {
      color: var(--muted);
      font-size: 15px;
      line-height: 1.5;
      margin-bottom: 5px;
    }

    .book-stock {
      display: inline-flex;
      align-items: center;
      margin-top: 10px;
      padding: 6px 10px;
      border-radius: 999px;
      background: rgba(217, 160, 109, 0.2);
      color: #ffd7b3;
      font-size: 14px;
      font-weight: 700;
    }

    .btn-pinjam {
      margin-top: auto;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 100%;
      padding: 10px 16px;
      border-radius: 999px;
      background: #cb8f5a;
      color: #fff;
      text-decoration: none;
      font-weight: 700;
      box-shadow: 0 10px 18px rgba(58, 28, 10, 0.2);
      transition: transform 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
    }

    .btn-pinjam:hover {
      transform: translateY(-1px);
      background: #b97f4c;
      box-shadow: 0 14px 20px rgba(58, 28, 10, 0.26);
    }

    .book-actions {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
      margin-top: auto;
    }

    .book-actions form {
      min-width: 0;
    }

    .btn-save {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 100%;
      min-height: 42px;
      padding: 10px 12px;
      border-radius: 999px;
      border: 1px solid rgba(159, 226, 205, 0.42);
      background: rgba(18, 87, 86, 0.82);
      color: #ecfffa;
      font-family: 'Manrope', sans-serif;
      font-size: 14px;
      font-weight: 800;
      cursor: pointer;
      box-shadow: 0 10px 18px rgba(5, 39, 39, 0.26);
      transition: opacity 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
    }

    .btn-save:hover {
      transform: translateY(-1px);
      box-shadow: 0 14px 22px rgba(5, 39, 39, 0.32);
    }

    .btn-save.saved {
      cursor: default;
      background: rgba(255, 255, 255, 0.12);
      color: rgba(247, 242, 237, 0.78);
    }

    .empty-collection {
      padding: 14px 2px 6px;
      color: var(--muted);
      font-size: 18px;
    }

    .loan-status {
      display: inline-flex;
      align-items: center;
      width: fit-content;
      margin: 10px 0 12px;
      padding: 6px 10px;
      border-radius: 999px;
      background: rgba(217, 160, 109, 0.2);
      color: #ffd7b3;
      font-size: 14px;
      font-weight: 800;
      text-transform: capitalize;
    }

    .loan-status.pending {
      background: rgba(255, 218, 165, 0.25);
      color: #ffe0b3;
    }

    .loan-status.approved,
    .loan-status.borrowed {
      background: rgba(166, 240, 217, 0.2);
      color: #d7fff0;
    }

    .loan-status.returned {
      background: rgba(206, 255, 206, 0.22);
      color: #d9ffe0;
    }

    .loan-status.rejected,
    .loan-status.cancelled,
    .loan-status.late {
      background: rgba(255, 182, 174, 0.22);
      color: #ffd2cb;
    }

    .loan-date {
      color: var(--muted);
      font-size: 14px;
      line-height: 1.6;
      margin-bottom: 4px;
    }

    .btn-bukti {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 100%;
      min-height: 40px;
      margin-top: auto;
      padding: 9px 12px;
      border-radius: 999px;
      background: rgba(23, 107, 103, 0.9);
      color: #fff;
      text-decoration: none;
      font-size: 14px;
      font-weight: 800;
      box-shadow: 0 10px 18px rgba(5, 39, 39, 0.26);
      transition: transform 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
    }

    .btn-bukti:hover {
      transform: translateY(-1px);
      background: rgba(18, 92, 88, 0.92);
      box-shadow: 0 14px 22px rgba(5, 39, 39, 0.32);
    }

    .cta:focus-visible,
    .logout-button:focus-visible,
    .btn-pinjam:focus-visible,
    .btn-save:focus-visible,
    .btn-bukti:focus-visible,
    .profile-button:focus-visible {
      outline: 3px solid rgba(255, 231, 210, 0.9);
      outline-offset: 2px;
    }

    @media (max-width: 1180px) {
      .topbar {
        flex-direction: column;
        gap: 22px;
      }

      .nav-cluster {
        width: 100%;
        justify-content: space-between;
        margin-left: 0;
      }

      .hero {
        padding: 56px 32px 0;
      }

      .hero-grid {
        grid-template-columns: 1fr;
        gap: 24px;
      }

      .hero-copy {
        padding-top: 0;
        max-width: 720px;
      }

      .quick-panel {
        align-self: stretch;
      }

      .footer-strip {
        min-height: 110px;
        margin-top: 42px;
      }

      .collections {
        margin: 16px 32px 0;
      }

      .quick-actions-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }

    @media (max-width: 760px) {
      .topbar {
        padding: 22px 20px 0;
      }

      .brand {
        min-width: 0;
      }

      .brand img {
        width: 88px;
      }

      .brand-name {
        font-size: 24px;
      }

      .nav-cluster {
        align-items: flex-start;
        flex-direction: column;
        gap: 16px;
      }

      .nav-links {
        flex-wrap: wrap;
        gap: 16px 18px;
      }

      .nav-links a {
        font-size: 19px;
      }

      .profile-actions {
        gap: 8px;
      }

      .profile-button {
        width: 56px;
        height: 56px;
      }

      .profile-button svg {
        width: 30px;
        height: 30px;
      }

      .logout-button {
        min-height: 42px;
        padding: 0 14px;
        font-size: 16px;
      }

      .hero {
        min-height: auto;
        padding: 38px 20px 0;
      }

      .hero-title {
        line-height: 1.12;
      }

      .hero-copy {
        font-size: 21px;
      }

      .cta {
        min-width: 220px;
        font-size: 22px;
        padding: 16px 28px;
      }

      .footer-strip {
        min-height: 84px;
        margin-top: 34px;
      }

      .collections {
        margin: 14px 20px 0;
        padding: 22px 16px;
      }

      .alert {
        margin: 18px 20px 0;
      }

      .book-actions {
        grid-template-columns: 1fr;
      }

      .collections-subtitle {
        font-size: 16px;
      }

      .quick-actions-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <main class="dashboard-shell" id="top">
    <header class="topbar">
      <div class="brand">
        <img src="{{ asset('asset/logobuku.remove.png') }}" alt="Logo LibraTech">
        <span class="brand-name">LibraTech</span>
      </div>

      <div class="nav-cluster">
        <ul class="nav-links">
          <li><a href="#koleksi" id="openKoleksiNav">Koleksi Buku</a></li>
          <li><a href="#riwayat" id="openRiwayatNav">Riwayat Peminjaman</a></li>
          <li><a href="{{ route('profil.user') }}">Profil</a></li>
        </ul>

        <div class="profile-actions">
          <a class="profile-button" href="{{ route('profil.user') }}" aria-label="Profil pengguna">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <circle cx="12" cy="8" r="3.25"></circle>
              <path d="M6.2 18.3c1.5-2.65 3.65-4 5.8-4s4.3 1.35 5.8 4"></path>
            </svg>
          </a>
          <form method="POST" action="{{ route('logout.user') }}">
            @csrf
            <button type="submit" class="logout-button">Keluar</button>
          </form>
        </div>
      </div>
    </header>

    <section class="hero">
      <div class="hero-grid">
        <div>
          <h1 class="hero-title">Selamat Datang Di Perpustakaan Kami</h1>
          <a class="cta" href="#koleksi" id="openKoleksiCta">Lihat Koleksi</a>
        </div>

        <div>
          <p class="hero-copy">Temukan buku terbaik untuk menambah wawasanmu.</p>
          <aside class="quick-panel" aria-label="Ringkasan pengguna">
            <p class="quick-title">Halo, {{ $user['name'] }}</p>
            <div class="stat-row">
              <div class="stat-box">
                <span class="stat-number">{{ $savedBooksCount }}</span>
                <span class="stat-label">Koleksi Pribadi</span>
              </div>
              <div class="stat-box">
                <span class="stat-number">{{ $activeLoansCount }}</span>
                <span class="stat-label">Pinjaman Aktif</span>
              </div>
            </div>
            <p class="quick-actions-title">Aktivitas Cepat</p>
            <div class="quick-actions-grid" aria-label="Aktivitas cepat">
              <a class="quick-action" href="#top">Dashboard</a>
              <a class="quick-action" href="#koleksi" id="openKoleksiQuick">Koleksi Buku</a>
              <a class="quick-action" href="#riwayat" id="openRiwayatQuick">Riwayat</a>
              <a class="quick-action" href="{{ route('profil.user') }}">Profil</a>
              <a class="quick-action" href="#koleksi">Pinjam Buku</a>
              <a class="quick-action" href="{{ route('profil.user') }}">Akun Saya</a>
            </div>
          </aside>
        </div>
      </div>
    </section>

    @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
      <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <section class="collections" id="koleksi">
      <h2 class="collections-title">Koleksi Buku</h2>
      <p class="collections-subtitle">Temukan buku favoritmu, lalu lanjut proses pinjam dengan cepat.</p>

      @if ($books->isEmpty())
        <p class="empty-collection">Belum ada buku di koleksi saat ini.</p>
      @else
        <div class="books-grid">
          @foreach ($books as $book)
            <article class="book-card">
              <img class="book-cover" src="{{ asset($book['image']) }}" alt="{{ $book['title'] }}">
              <h3 class="book-title">{{ $book['title'] }}</h3>
              <p class="book-meta">Penulis: {{ $book['author'] }}</p>
              <span class="book-stock">Kategori: {{ $book['category'] }}</span>
              <span class="book-stock">Stok tersedia: {{ $book['stock'] }}</span>
              <div class="book-actions">
                <a class="btn-pinjam" href="{{ route('pinjam', ['code' => $book['code']]) }}">Pinjam</a>
                <form method="POST" action="{{ route('koleksi-pribadi.store') }}">
                  @csrf
                  <input type="hidden" name="book_code" value="{{ $book['code'] }}">
                  <button class="btn-save {{ $book['is_saved'] ? 'saved' : '' }}" type="submit" @disabled($book['is_saved'])>
                    {{ $book['is_saved'] ? 'Tersimpan' : 'Tambah Koleksi' }}
                  </button>
                </form>
              </div>
            </article>
          @endforeach
        </div>
      @endif
    </section>

    <section class="collections hidden" id="riwayat">
      <h2 class="collections-title">Riwayat Peminjaman</h2>
      <p class="collections-subtitle">Daftar buku yang pernah atau sedang kamu pinjam.</p>

      @if ($loanHistory->isEmpty())
        <p class="empty-collection">Belum ada riwayat peminjaman.</p>
      @else
        @php
          $loanStatusLabels = [
            'pending' => 'Menunggu Persetujuan',
            'approved' => 'Disetujui Admin',
            'borrowed' => 'Sedang Dipinjam',
            'returned' => 'Sudah Dikembalikan',
            'late' => 'Terlambat',
            'rejected' => 'Ditolak',
            'cancelled' => 'Dibatalkan',
          ];
        @endphp
        <div class="books-grid">
          @foreach ($loanHistory as $loan)
            <article class="book-card">
              <img class="book-cover" src="{{ asset($loan->display_image) }}" alt="{{ $loan->book->title }}">
              <h3 class="book-title">{{ $loan->book->title }}</h3>
              <p class="book-meta">Penulis: {{ $loan->book->author }}</p>
              <p class="book-meta">Kategori: {{ $loan->book->category?->name ?? '-' }}</p>
              <span class="loan-status {{ $loan->status }}">{{ $loanStatusLabels[$loan->status] ?? $loan->status }}</span>
              <p class="loan-date">Disetujui: {{ $loan->borrowed_at?->format('d M Y') ?? '-' }}</p>
              <p class="loan-date">Batas kembali: {{ $loan->due_at?->format('d M Y') ?? '-' }}</p>
              <p class="loan-date">Dikembalikan: {{ $loan->returned_at?->format('d M Y') ?? '-' }}</p>
              <a class="btn-bukti" href="{{ $loan->status === 'returned' ? route('peminjaman.bukti-pengembalian', $loan) : route('peminjaman.bukti', $loan) }}">Lihat Bukti</a>
            </article>
          @endforeach
        </div>
      @endif
    </section>

    <div class="footer-strip"></div>
  </main>
  <script>
    const koleksiSection = document.getElementById('koleksi');
    const riwayatSection = document.getElementById('riwayat');
    const openNavButton = document.getElementById('openKoleksiNav');
    const openRiwayatButton = document.getElementById('openRiwayatNav');
    const openCtaButton = document.getElementById('openKoleksiCta');
    const openKoleksiQuickButton = document.getElementById('openKoleksiQuick');
    const openRiwayatQuickButton = document.getElementById('openRiwayatQuick');

    const showSection = (section, event = null) => {
      if (event) {
        event.preventDefault();
      }

      section.classList.remove('hidden');
      section.scrollIntoView({ behavior: 'smooth', block: 'start' });
    };

    const showKoleksi = (event) => {
      showSection(koleksiSection, event);
    };

    const showRiwayat = (event) => {
      showSection(riwayatSection, event);
    };

    if (openNavButton) openNavButton.addEventListener('click', showKoleksi);
    if (openRiwayatButton) openRiwayatButton.addEventListener('click', showRiwayat);
    if (openCtaButton) openCtaButton.addEventListener('click', showKoleksi);
    if (openKoleksiQuickButton) openKoleksiQuickButton.addEventListener('click', showKoleksi);
    if (openRiwayatQuickButton) openRiwayatQuickButton.addEventListener('click', showRiwayat);

    if (window.location.hash === '#koleksi') {
      showSection(koleksiSection);
    }

    if (window.location.hash === '#riwayat') {
      showSection(riwayatSection);
    }
  </script>
</body>
</html>
