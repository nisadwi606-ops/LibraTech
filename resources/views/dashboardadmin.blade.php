<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --sidebar: #ce976f;
      --canvas: #efd0b2;
      --header: #b28563;
      --chip: #b18462;
      --card: #ffffff;
      --text: #181818;
      --text-soft: #fff8f2;
      --muted: #7e6049;
      --line: rgba(147, 100, 66, 0.14);
      --shadow: rgba(91, 55, 28, 0.12);
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      min-height: 100vh;
      font-family: 'Manrope', sans-serif;
      background: var(--canvas);
      color: var(--text);
    }

    .layout {
      min-height: 100vh;
      display: grid;
      grid-template-columns: 260px 1fr;
    }

    .sidebar {
      background: var(--sidebar);
      padding: 38px 20px 28px;
      display: flex;
      flex-direction: column;
    }

    .menu {
      list-style: none;
      display: grid;
      gap: 10px;
      margin-top: 8px;
    }

    .menu a {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 10px 2px;
      color: #111;
      text-decoration: none;
      font-size: 18px;
      font-weight: 500;
      border-radius: 14px;
      transition: transform 0.15s ease, opacity 0.2s ease;
    }

    .menu a:hover {
      transform: translateX(4px);
      opacity: 0.85;
    }

    .menu svg {
      width: 32px;
      height: 32px;
      stroke: #111;
      fill: none;
      stroke-width: 1.8;
      stroke-linecap: round;
      stroke-linejoin: round;
      flex: 0 0 auto;
    }

    .menu .filled {
      fill: none;
    }

    .content {
      padding: 34px 34px 30px;
    }

    .hero-card {
      background: var(--header);
      border-radius: 34px;
      padding: 26px 28px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 18px;
      min-height: 168px;
      box-shadow: 0 14px 28px var(--shadow);
    }

    .hero-copy h1 {
      color: var(--text-soft);
      font-size: clamp(28px, 3vw, 42px);
      font-weight: 500;
      margin-bottom: 10px;
    }

    .hero-copy p {
      color: var(--text-soft);
      font-size: clamp(16px, 1.8vw, 26px);
      line-height: 1.45;
      max-width: 540px;
    }

    .hero-brand {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-width: 160px;
      text-align: center;
    }

    .hero-brand img {
      width: 92px;
      height: auto;
      object-fit: contain;
      margin-bottom: 8px;
    }

    .hero-brand span {
      font-size: 20px;
      color: #f6c289;
      font-weight: 500;
    }

    .stats {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 26px;
      margin: 34px 24px 0;
    }

    .stat-card {
      background: var(--card);
      border-radius: 30px;
      padding: 20px 18px;
      text-align: center;
      box-shadow: 0 14px 28px rgba(147, 100, 66, 0.08);
    }

    .stat-value {
      font-size: clamp(30px, 3vw, 48px);
      line-height: 1;
      font-weight: 500;
      margin-bottom: 12px;
    }

    .stat-label {
      font-size: clamp(18px, 1.4vw, 26px);
      font-weight: 500;
    }

    .activity-panel {
      background: var(--card);
      border-radius: 34px;
      padding: 28px 24px 30px;
      margin: 36px 10px 0;
      box-shadow: 0 14px 28px rgba(147, 100, 66, 0.08);
    }

    .alert {
      margin: 24px 10px 0;
      padding: 14px 16px;
      border-radius: 14px;
      font-weight: 800;
    }

    .alert-success {
      background: #dff3df;
      color: #25652a;
    }

    .alert-danger {
      background: #ffe1dc;
      color: #963120;
    }

    .activity-panel h2 {
      font-size: clamp(24px, 2vw, 36px);
      font-weight: 500;
      margin-bottom: 22px;
    }

    .quick-actions {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 20px 16px;
    }

    .quick-actions a {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-height: 56px;
      padding: 12px 16px;
      border-radius: 999px;
      background: var(--chip);
      color: #fff;
      text-decoration: none;
      font-size: clamp(15px, 1.1vw, 20px);
      font-weight: 500;
      text-align: center;
      box-shadow: 0 8px 16px rgba(138, 94, 62, 0.14);
      transition: transform 0.15s ease, filter 0.2s ease, box-shadow 0.2s ease;
    }

    .quick-actions a:hover {
      transform: translateY(-2px);
      filter: brightness(0.98);
      box-shadow: 0 12px 20px rgba(138, 94, 62, 0.2);
    }

    .loan-panel {
      background: var(--card);
      border-radius: 34px;
      margin: 36px 10px 0;
      overflow: hidden;
      box-shadow: 0 14px 28px rgba(147, 100, 66, 0.08);
    }

    .panel-head {
      padding: 22px 24px;
      border-bottom: 1px solid var(--line);
    }

    .panel-head h2 {
      font-size: clamp(24px, 2vw, 36px);
      font-weight: 500;
      margin-bottom: 6px;
    }

    .panel-head p {
      color: var(--muted);
      font-size: 14px;
      font-weight: 700;
    }

    .table-wrap {
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th,
    td {
      padding: 14px 18px;
      border-bottom: 1px solid var(--line);
      text-align: left;
      vertical-align: top;
      font-size: 13px;
    }

    th {
      background: #fff8f2;
      color: var(--muted);
      font-size: 12px;
      font-weight: 800;
      text-transform: uppercase;
    }

    td strong {
      display: block;
      margin-bottom: 4px;
    }

    .muted {
      color: var(--muted);
      line-height: 1.5;
    }

    .badge {
      display: inline-flex;
      width: fit-content;
      padding: 6px 10px;
      border-radius: 999px;
      background: #f6e0cb;
      color: #7a5134;
      font-size: 12px;
      font-weight: 800;
      text-transform: capitalize;
      white-space: nowrap;
    }

    .badge.approved {
      background: #dff3ed;
      color: #176b67;
    }

    .badge.rejected {
      background: #ffe1dc;
      color: #963120;
    }

    .loan-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      min-width: 210px;
    }

    .btn-small {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-height: 36px;
      padding: 0 12px;
      border: 0;
      border-radius: 999px;
      background: var(--chip);
      color: #fff;
      font-family: 'Manrope', sans-serif;
      font-size: 12px;
      font-weight: 800;
      text-decoration: none;
      cursor: pointer;
      box-shadow: 0 6px 12px rgba(138, 94, 62, 0.18);
      transition: transform 0.15s ease, filter 0.2s ease, box-shadow 0.2s ease;
    }

    .btn-small:hover {
      transform: translateY(-1px);
      filter: brightness(0.98);
      box-shadow: 0 10px 16px rgba(138, 94, 62, 0.24);
    }

    .btn-small.danger {
      background: #a94d3f;
      box-shadow: 0 6px 12px rgba(111, 28, 18, 0.2);
    }

    .btn-small.danger:hover {
      box-shadow: 0 10px 16px rgba(111, 28, 18, 0.26);
    }

    .quick-actions a:focus-visible,
    .btn-small:focus-visible,
    .menu a:focus-visible {
      outline: 3px solid rgba(255, 248, 242, 0.95);
      outline-offset: 2px;
    }

    .empty {
      padding: 18px 24px;
      color: var(--muted);
      line-height: 1.6;
    }

    @media (max-width: 1320px) {
      .layout {
        grid-template-columns: 220px 1fr;
      }

      .stats {
        gap: 24px;
        margin-left: 10px;
        margin-right: 10px;
      }

      .quick-actions {
        grid-template-columns: repeat(3, minmax(0, 1fr));
      }
    }

    @media (max-width: 960px) {
      .layout {
        grid-template-columns: 1fr;
      }

      .sidebar {
        padding: 26px 20px;
      }

      .menu {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px 16px;
      }

      .menu a {
        font-size: 18px;
      }

      .menu svg {
        width: 30px;
        height: 30px;
      }

      .content {
        padding: 24px 18px 34px;
      }

      .hero-card {
        border-radius: 28px;
        flex-direction: column;
        align-items: flex-start;
        min-height: auto;
      }

      .hero-brand {
        align-self: center;
      }

      .stats {
        grid-template-columns: 1fr;
        margin: 28px 0 0;
      }

      .activity-panel {
        margin: 28px 0 0;
        border-radius: 28px;
        padding: 28px 20px 30px;
      }

      .loan-panel {
        margin: 28px 0 0;
        border-radius: 28px;
      }

      .quick-actions {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <main class="layout">
    <aside class="sidebar">
      <nav>
        <ul class="menu">
          <li>
            <a href="{{ route('dashboardadmin') }}">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M4 20V11h4v9"></path>
                <path d="M10 20V6h4v14"></path>
                <path d="M16 20V9h4v11"></path>
              </svg>
              <span>Dashboard</span>
            </a>
          </li>
          <li>
            <a href="{{ route('admin.anggota') }}">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="9" cy="8" r="2.5"></circle>
                <circle cx="16.5" cy="9" r="2"></circle>
                <circle cx="5.5" cy="10" r="1.8"></circle>
                <path d="M4 18c.8-2 2.5-3 4.9-3 2.8 0 4.8 1.2 5.8 3"></path>
                <path d="M13 18c.5-1.5 1.8-2.4 3.9-2.4 1.7 0 2.8.6 3.6 1.8"></path>
              </svg>
              <span>Kelola Anggota</span>
            </a>
          </li>
          <li>
            <a href="{{ route('admin.buku') }}">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M4 5h6v14H4z"></path>
                <path d="M14 4h6v15h-6z"></path>
                <path d="M7 8h0"></path>
                <path d="M17 8h0"></path>
              </svg>
              <span>Kelola Buku</span>
            </a>
          </li>
          <li>
            <a href="{{ route('admin.peminjaman') }}">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <rect x="6" y="4" width="12" height="16" rx="1.5"></rect>
                <path d="M9 2h6"></path>
                <path d="M9 9h6"></path>
                <path d="M9 13h6"></path>
                <path d="M9 17h4"></path>
              </svg>
              <span>Peminjaman</span>
            </a>
          </li>
          <li>
            <a href="{{ route('admin.pengembalian') }}">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M20 7v10a2 2 0 0 1-2 2H6"></path>
                <path d="M4 17 4 7a2 2 0 0 1 2-2h12"></path>
                <path d="m9 12 2 2 4-4"></path>
              </svg>
              <span>Pengembalian Buku</span>
            </a>
          </li>
          <li>
            <a href="{{ route('admin.kategori') }}">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M10 4H5a2 2 0 0 0-2 2v5l8 8 10-10-5-5z"></path>
                <path d="M7.5 8.5h0"></path>
              </svg>
              <span>Kelola Kategori</span>
            </a>
          </li>
          <li>
            <a href="{{ route('admin.petugas') }}">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="8" r="4"></circle>
                <path d="M5 20c1.6-3.1 4-4.7 7-4.7s5.4 1.6 7 4.7"></path>
              </svg>
              <span>Petugas</span>
            </a>
          </li>
          <li>
            <a href="{{ route('admin.profil') }}">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <rect x="5" y="4" width="14" height="16" rx="1.5"></rect>
                <circle cx="12" cy="10" r="2.7"></circle>
                <path d="M8.5 17c.9-1.8 2.1-2.7 3.5-2.7s2.6.9 3.5 2.7"></path>
              </svg>
              <span>Profil</span>
            </a>
          </li>
          <li>
            <a href="{{ route('admin.laporan') }}">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M4 18V6"></path>
                <path d="M10 18V10"></path>
                <path d="M16 18V4"></path>
                <path d="M20 18H2"></path>
              </svg>
              <span>Laporan</span>
            </a>
          </li>
          <li>
            <a href="{{ route('admin.ulasan') }}">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M21 15a2 2 0 0 1-2 2H8l-5 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                <path d="m9 10 2 2 4-4"></path>
              </svg>
              <span>Ulasan</span>
            </a>
          </li>
          <li>
            <a href="{{ route('logout.admin') }}">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M10 17H4V7h6"></path>
                <path d="M14 7l6 5-6 5"></path>
                <path d="M20 12H9"></path>
              </svg>
              <span>Keluar</span>
            </a>
          </li>
        </ul>
      </nav>
    </aside>

    <section class="content">
      <header class="hero-card">
        <div class="hero-copy">
          <h1>Dashboard admin</h1>
          <p>Pusat Akses Untuk Mengatur<br>Perpustakaan</p>
        </div>

        <div class="hero-brand">
          <img src="{{ asset('asset/logobuku.remove.png') }}" alt="Logo LibraTech">
          <span>LibraTech</span>
        </div>
      </header>

      <section class="stats">
        <article class="stat-card">
          <div class="stat-value">{{ $booksCount }}</div>
          <div class="stat-label">Total Buku</div>
        </article>
        <article class="stat-card">
          <div class="stat-value">{{ $usersCount }}</div>
          <div class="stat-label">Total Pengguna</div>
        </article>
        <article class="stat-card">
          <div class="stat-value">{{ $pendingLoansCount }}</div>
          <div class="stat-label">Menunggu Setuju</div>
        </article>
      </section>

      @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
      @endif

      <section class="activity-panel">
        <h2>Aktivitas Cepat</h2>
        <div class="quick-actions">
          <a href="{{ route('admin.anggota') }}">Kelola Anggota</a>
          <a href="{{ route('admin.peminjaman') }}">Peminjaman</a>
          <a href="{{ route('admin.pengembalian') }}">Pengembalian Buku</a>
          <a href="{{ route('admin.petugas') }}">Petugas</a>
          <a href="{{ route('admin.laporan') }}">Laporan</a>
          <a href="{{ route('admin.buku') }}">Kelola Buku</a>
          <a href="{{ route('admin.kategori') }}">Kelola Kategori</a>
          <a href="{{ route('admin.profil') }}">Profil</a>
          <a href="{{ route('admin.ulasan') }}">Ulasan</a>
        </div>
      </section>

      <section class="loan-panel" id="peminjaman">
        <div class="panel-head">
          <h2>Persetujuan Peminjaman</h2>
          <p>Pengajuan dari user bisa disetujui atau ditolak oleh admin.</p>
        </div>

        @if ($loans->isEmpty())
          <p class="empty">Belum ada data peminjaman.</p>
        @else
          @php
            $labels = [
              'pending' => 'Menunggu',
              'approved' => 'Disetujui',
              'borrowed' => 'Dipinjam',
              'returned' => 'Kembali',
              'late' => 'Terlambat',
              'rejected' => 'Ditolak',
              'cancelled' => 'Dibatalkan',
            ];
          @endphp
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Kode</th>
                  <th>User</th>
                  <th>Buku</th>
                  <th>Tanggal</th>
                  <th>Status</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($loans as $loan)
                  <tr>
                    <td>{{ $loan->loan_code }}</td>
                    <td>
                      <strong>{{ $loan->user?->name ?? '-' }}</strong>
                      <span class="muted">{{ $loan->user?->email ?? '-' }}</span>
                    </td>
                    <td>
                      <strong>{{ $loan->book?->title ?? '-' }}</strong>
                      <span class="muted">Stok: {{ $loan->book?->available_stock ?? 0 }}</span>
                    </td>
                    <td>
                      <span class="muted">Diajukan: {{ $loan->created_at?->format('d M Y') ?? '-' }}</span><br>
                      <span class="muted">Batas: {{ $loan->due_at?->format('d M Y') ?? '-' }}</span>
                    </td>
                    <td><span class="badge {{ $loan->status }}">{{ $labels[$loan->status] ?? $loan->status }}</span></td>
                    <td>
                      <div class="loan-actions">
                        <a class="btn-small" href="{{ route('peminjaman.bukti', $loan) }}">Bukti</a>
                        @if ($loan->status === 'pending')
                          <form method="POST" action="{{ route('admin.peminjaman.setujui', $loan) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn-small" type="submit">Setujui</button>
                          </form>
                          <form method="POST" action="{{ route('admin.peminjaman.tolak', $loan) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn-small danger" type="submit">Tolak</button>
                          </form>
                        @endif
                      </div>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </section>
    </section>
  </main>
</body>
</html>
