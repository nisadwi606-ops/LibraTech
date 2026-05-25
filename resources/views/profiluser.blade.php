<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Profil LibraTech</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lilita+One&family=Manrope:wght@400;500;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg: #f5efe8;
      --ink: #2b241f;
      --muted: #76685f;
      --panel: #fffaf4;
      --line: rgba(64, 46, 35, 0.14);
      --warm: #c97d3a;
      --warm-dark: #955628;
      --teal: #176b67;
      --teal-soft: #dff3ed;
      --shadow: rgba(71, 45, 26, 0.14);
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
      background:
        linear-gradient(180deg, rgba(245, 239, 232, 0.92), rgba(245, 239, 232, 0.98)),
        url("{{ asset('asset/RUANGBC.jpg') }}") center center / cover fixed;
      padding: 28px;
    }

    a {
      color: inherit;
    }

    .shell {
      width: min(1180px, 100%);
      margin: 0 auto;
    }

    .topbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 18px;
      margin-bottom: 22px;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 12px;
      color: var(--ink);
      text-decoration: none;
      font-weight: 800;
    }

    .brand img {
      width: 64px;
      height: auto;
      filter: drop-shadow(0 10px 18px rgba(0, 0, 0, 0.12));
    }

    .brand span {
      font-size: 24px;
      color: var(--warm-dark);
    }

    .topbar-actions {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
    }

    .btn,
    .logout-button {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-height: 42px;
      padding: 0 16px;
      border-radius: 999px;
      border: 1px solid transparent;
      font-family: 'Manrope', sans-serif;
      font-size: 14px;
      font-weight: 800;
      text-decoration: none;
      cursor: pointer;
      transition: transform 0.2s ease, background 0.2s ease;
    }

    .btn:hover,
    .logout-button:hover {
      transform: translateY(-1px);
    }

    .btn-primary {
      background: var(--teal);
      color: #fff;
    }

    .btn-secondary {
      background: #ead7c4;
      color: var(--ink);
    }

    .logout-button {
      background: #fff;
      color: var(--warm-dark);
      border-color: var(--line);
    }

    .alert {
      margin-bottom: 18px;
      padding: 14px 16px;
      border-radius: 12px;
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

    .hero {
      display: grid;
      grid-template-columns: minmax(280px, 0.9fr) minmax(320px, 1.1fr);
      gap: 18px;
      margin-bottom: 18px;
    }

    .profile-panel,
    .settings-panel,
    .content-panel {
      background: rgba(255, 250, 244, 0.94);
      border: 1px solid var(--line);
      border-radius: 18px;
      box-shadow: 0 18px 40px var(--shadow);
    }

    .profile-panel {
      padding: 28px;
      overflow: hidden;
    }

    .avatar {
      width: 92px;
      height: 92px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 18px;
      background: var(--teal-soft);
      color: var(--teal);
      border: 1px solid rgba(23, 107, 103, 0.2);
      font-size: 34px;
      font-weight: 800;
      overflow: hidden;
    }

    .avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    h1,
    h2 {
      font-family: 'Lilita One', cursive;
      letter-spacing: 0.5px;
      line-height: 1.05;
    }

    h1 {
      font-size: clamp(38px, 5vw, 58px);
      margin-bottom: 8px;
    }

    .profile-copy {
      color: var(--muted);
      line-height: 1.65;
      margin-bottom: 20px;
    }

    .summary-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 10px;
    }

    .summary-box {
      min-height: 84px;
      padding: 13px;
      border-radius: 12px;
      background: #f6ece1;
      border: 1px solid var(--line);
    }

    .summary-number {
      display: block;
      font-size: 28px;
      font-weight: 800;
      color: var(--teal);
      line-height: 1;
      margin-bottom: 8px;
    }

    .summary-label {
      color: var(--muted);
      font-size: 12px;
      font-weight: 800;
    }

    .settings-panel {
      padding: 24px;
    }

    .panel-title {
      font-size: 34px;
      margin-bottom: 8px;
    }

    .panel-subtitle {
      color: var(--muted);
      line-height: 1.6;
      margin-bottom: 18px;
    }

    .form-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 14px;
    }

    .field.full {
      grid-column: 1 / -1;
    }

    label {
      display: block;
      margin-bottom: 7px;
      color: var(--muted);
      font-size: 12px;
      font-weight: 800;
      letter-spacing: 0.7px;
      text-transform: uppercase;
    }

    input,
    textarea,
    select {
      width: 100%;
      border: 1px solid var(--line);
      border-radius: 12px;
      background: #fff;
      color: var(--ink);
      font-family: 'Manrope', sans-serif;
      font-size: 15px;
      font-weight: 700;
      outline: none;
    }

    input {
      min-height: 44px;
      padding: 0 13px;
    }

    textarea {
      min-height: 82px;
      padding: 12px 13px;
      resize: vertical;
    }

    .form-actions {
      margin-top: 16px;
    }

    .content-panel {
      margin-top: 18px;
      padding: 24px;
    }

    .section-head {
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      gap: 18px;
      margin-bottom: 18px;
    }

    .section-head p {
      color: var(--muted);
      line-height: 1.6;
      margin-top: 6px;
    }

    .books-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
      gap: 14px;
    }

    .book-card {
      min-height: 100%;
      padding: 14px;
      border-radius: 14px;
      background: #fff;
      border: 1px solid var(--line);
      display: flex;
      flex-direction: column;
    }

    .book-cover {
      width: 100%;
      height: 172px;
      object-fit: contain;
      padding: 10px;
      border-radius: 10px;
      background: #f7efe5;
      margin-bottom: 12px;
    }

    .book-title {
      font-size: 18px;
      line-height: 1.35;
      margin-bottom: 8px;
    }

    .book-meta,
    .loan-date {
      color: var(--muted);
      font-size: 13px;
      line-height: 1.55;
      margin-bottom: 4px;
    }

    .badge {
      width: fit-content;
      margin: 8px 0 10px;
      padding: 6px 10px;
      border-radius: 999px;
      background: var(--teal-soft);
      color: var(--teal);
      font-size: 12px;
      font-weight: 800;
      text-transform: capitalize;
    }

    .remove-button {
      margin-top: auto;
      min-height: 38px;
      border-radius: 999px;
      border: 1px solid rgba(149, 86, 40, 0.28);
      background: #fff5ec;
      color: var(--warm-dark);
      font-family: 'Manrope', sans-serif;
      font-size: 13px;
      font-weight: 800;
      cursor: pointer;
    }

    .receipt-link {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-height: 38px;
      margin-top: auto;
      padding: 0 14px;
      border-radius: 999px;
      background: var(--teal);
      color: #fff;
      font-size: 13px;
      font-weight: 800;
      text-decoration: none;
    }

    .return-button {
      margin-top: 8px;
      min-height: 38px;
      border-radius: 999px;
      border: 1px solid rgba(23, 107, 103, 0.24);
      background: #e8f5f2;
      color: var(--teal);
      font-family: 'Manrope', sans-serif;
      font-size: 13px;
      font-weight: 800;
      cursor: pointer;
    }

    .history-list {
      display: grid;
      gap: 10px;
    }

    .history-item {
      display: grid;
      grid-template-columns: 1fr auto;
      gap: 14px;
      align-items: center;
      padding: 14px;
      border-radius: 12px;
      background: #fff;
      border: 1px solid var(--line);
    }

    .history-title {
      font-weight: 800;
      margin-bottom: 5px;
    }

    .empty {
      padding: 16px;
      border-radius: 12px;
      background: #fff;
      border: 1px dashed rgba(64, 46, 35, 0.22);
      color: var(--muted);
      line-height: 1.6;
    }

    @media (max-width: 860px) {
      body {
        padding: 18px 14px;
      }

      .topbar,
      .section-head {
        align-items: flex-start;
        flex-direction: column;
      }

      .hero,
      .form-grid {
        grid-template-columns: 1fr;
      }

      .summary-grid {
        grid-template-columns: 1fr;
      }

      .history-item {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <div class="shell">
    <header class="topbar">
      <a class="brand" href="{{ route('dashboarduser') }}">
        <img src="{{ asset('asset/logobuku.remove.png') }}" alt="Logo LibraTech">
        <span>LibraTech</span>
      </a>

      <div class="topbar-actions">
        <a class="btn btn-secondary" href="{{ route('dashboarduser') }}">Dashboard</a>
        <a class="btn btn-primary" href="{{ route('dashboarduser') }}#riwayat">Riwayat Peminjaman</a>
        <form method="POST" action="{{ route('logout.user') }}">
          @csrf
          <button type="submit" class="logout-button">Keluar</button>
        </form>
      </div>
    </header>

    @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
      <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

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

    <section class="hero">
      <aside class="profile-panel">
        <div class="avatar" aria-hidden="true">
          @if ($user->profile_photo)
            <img src="{{ asset($user->profile_photo) }}" alt="Foto profil {{ $user->name }}">
          @else
            {{ strtoupper(substr($user->name, 0, 1)) }}
          @endif
        </div>
        <h1>Profil User</h1>
        <p class="profile-copy">{{ $user->name }} bisa melihat koleksi pribadi, pinjaman aktif, riwayat, dan mengubah data akun dari halaman ini.</p>

        <div class="summary-grid">
          <div class="summary-box">
            <span class="summary-number">{{ $personalCollections->count() }}</span>
            <span class="summary-label">Koleksi</span>
          </div>
          <div class="summary-box">
            <span class="summary-number">{{ $personalLoans->count() }}</span>
            <span class="summary-label">Aktif</span>
          </div>
          <div class="summary-box">
            <span class="summary-number">{{ $loanHistory->count() }}</span>
            <span class="summary-label">Riwayat</span>
          </div>
        </div>
      </aside>

      <section class="settings-panel" id="setting">
        <h2 class="panel-title">Setting Profil</h2>
        <p class="panel-subtitle">Perbarui identitas akun agar data peminjaman tetap mudah dikenali.</p>

        <form method="POST" action="{{ route('profil.user.update') }}" enctype="multipart/form-data">
          @csrf
          @method('PATCH')
          <div class="form-grid">
            <div class="field">
              <label for="name">Nama</label>
              <input id="name" name="name" value="{{ old('name', $user->name) }}" required>
            </div>
            <div class="field">
              <label for="username">Username</label>
              <input id="username" name="username" value="{{ old('username', $user->username) }}" required>
            </div>
            <div class="field">
              <label for="email">Email</label>
              <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required>
            </div>
            <div class="field">
              <label for="phone">Nomor Telepon</label>
              <input id="phone" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Opsional">
            </div>
            <div class="field full">
              <label for="address">Alamat</label>
              <textarea id="address" name="address">{{ old('address', $user->address) }}</textarea>
            </div>
            <div class="field full">
              <label for="profile_photo">Foto Profil (JPG, PNG, WEBP - maks 2MB)</label>
              <input id="profile_photo" name="profile_photo" type="file" accept=".jpg,.jpeg,.png,.webp">
            </div>
          </div>
          <div class="form-actions">
            <button class="btn btn-primary" type="submit">Simpan Profil</button>
          </div>
        </form>
      </section>
    </section>

    <section class="content-panel" id="koleksi-pribadi">
      <div class="section-head">
        <div>
          <h2 class="panel-title">Koleksi Pribadi</h2>
          <p>Buku yang kamu simpan dari dashboard akan muncul di sini.</p>
        </div>
        <a class="btn btn-secondary" href="{{ route('dashboarduser') }}#koleksi">Tambah Buku</a>
      </div>

      @if ($personalCollections->isEmpty())
        <p class="empty">Belum ada buku di koleksi pribadi. Buka dashboard lalu tekan tombol Tambah Koleksi pada buku yang kamu suka.</p>
      @else
        <div class="books-grid">
          @foreach ($personalCollections as $collection)
            <article class="book-card">
              <img class="book-cover" src="{{ asset($collection->display_image) }}" alt="{{ $collection->book->title }}">
              <h3 class="book-title">{{ $collection->book->title }}</h3>
              <p class="book-meta">Penulis: {{ $collection->book->author }}</p>
              <p class="book-meta">Kategori: {{ $collection->book->category?->name ?? '-' }}</p>
              <span class="badge">Tersimpan</span>
              <form method="POST" action="{{ route('koleksi-pribadi.destroy', $collection) }}">
                @csrf
                @method('DELETE')
                <button class="remove-button" type="submit">Hapus dari Koleksi</button>
              </form>
            </article>
          @endforeach
        </div>
      @endif
    </section>

    <section class="content-panel">
      <div class="section-head">
        <div>
          <h2 class="panel-title">Pinjaman Aktif</h2>
          <p>Buku yang sedang kamu pinjam dan perlu dikembalikan.</p>
        </div>
      </div>

      @if ($personalLoans->isEmpty())
        <p class="empty">Belum ada buku yang sedang dipinjam.</p>
      @else
        <div class="books-grid">
          @foreach ($personalLoans as $loan)
            <article class="book-card">
              <img class="book-cover" src="{{ asset($loan->display_image) }}" alt="{{ $loan->book->title }}">
              <h3 class="book-title">{{ $loan->book->title }}</h3>
              <p class="book-meta">Penulis: {{ $loan->book->author }}</p>
              <p class="book-meta">Kategori: {{ $loan->book->category?->name ?? '-' }}</p>
              <span class="badge">{{ $loanStatusLabels[$loan->status] ?? $loan->status }}</span>
              <p class="loan-date">Disetujui: {{ $loan->borrowed_at?->format('d M Y') ?? '-' }}</p>
              <p class="loan-date">Kembali sebelum: {{ $loan->due_at?->format('d M Y') ?? '-' }}</p>
              @if (in_array($loan->status, ['approved', 'borrowed', 'late']))
                <form method="POST" action="{{ route('peminjaman.kembalikan', $loan) }}">
                  @csrf
                  @method('PATCH')
                  <button class="return-button" type="submit">Kembalikan Buku</button>
                </form>
              @endif
              <a class="receipt-link" href="{{ $loan->status === 'returned' ? route('peminjaman.bukti-pengembalian', $loan) : route('peminjaman.bukti', $loan) }}">Lihat Bukti</a>
            </article>
          @endforeach
        </div>
      @endif
    </section>

    <section class="content-panel">
      <div class="section-head">
        <div>
          <h2 class="panel-title">Ulasan dan Rating</h2>
          <p>Berikan ulasan untuk buku yang sudah kamu kembalikan.</p>
        </div>
      </div>

      @if ($reviewableLoans->isEmpty())
        <p class="empty">Belum ada buku yang siap diulas. Kembalikan buku terlebih dahulu, lalu beri rating di sini.</p>
      @else
        <form method="POST" action="{{ route('ulasan.store') }}">
          @csrf
          <div class="form-grid">
            <div class="field full">
              <label for="loan_id">Pilih Buku</label>
              <select id="loan_id" name="loan_id" required>
                <option value="">-- Pilih buku yang sudah dikembalikan --</option>
                @foreach ($reviewableLoans as $loan)
                  <option value="{{ $loan->id }}" @selected((string) old('loan_id') === (string) $loan->id)>
                    {{ $loan->book->title }} (kembali: {{ $loan->returned_at?->format('d M Y') ?? '-' }})
                  </option>
                @endforeach
              </select>
            </div>
            <div class="field">
              <label for="rating">Rating</label>
              <select id="rating" name="rating" required>
                <option value="">-- Pilih rating --</option>
                @for ($i = 5; $i >= 1; $i--)
                  <option value="{{ $i }}" @selected((string) old('rating') === (string) $i)>{{ $i }} / 5</option>
                @endfor
              </select>
            </div>
            <div class="field full">
              <label for="review">Ulasan</label>
              <textarea id="review" name="review" required>{{ old('review') }}</textarea>
            </div>
          </div>
          <div class="form-actions">
            <button class="btn btn-primary" type="submit">Simpan Ulasan</button>
          </div>
        </form>
      @endif
    </section>

    <section class="content-panel">
      <div class="section-head">
        <div>
          <h2 class="panel-title">Ulasan Saya</h2>
          <p>Semua rating dan ulasan yang sudah tersimpan ke database.</p>
        </div>
      </div>
      @if ($userReviews->isEmpty())
        <p class="empty">Kamu belum mengirim ulasan buku.</p>
      @else
        <div class="history-list">
          @foreach ($userReviews as $review)
            <article class="history-item">
              <div>
                <p class="history-title">{{ $review->book->title }}</p>
                <p class="loan-date">Rating: {{ $review->rating }}/5</p>
                <p class="loan-date">{{ $review->review }}</p>
              </div>
              <span class="badge">{{ $review->created_at?->format('d M Y') }}</span>
            </article>
          @endforeach
        </div>
      @endif
    </section>

    <section class="content-panel" id="riwayat">
      <div class="section-head">
        <div>
          <h2 class="panel-title">Riwayat Peminjaman</h2>
          <p>Catatan lengkap buku yang pernah atau sedang kamu pinjam.</p>
        </div>
      </div>

      @if ($loanHistory->isEmpty())
        <p class="empty">Belum ada riwayat peminjaman.</p>
      @else
        <div class="history-list">
          @foreach ($loanHistory as $loan)
            <article class="history-item">
              <div>
                <p class="history-title">{{ $loan->book->title }}</p>
                <p class="loan-date">Disetujui: {{ $loan->borrowed_at?->format('d M Y') ?? '-' }} | Batas: {{ $loan->due_at?->format('d M Y') ?? '-' }} | Kembali: {{ $loan->returned_at?->format('d M Y') ?? '-' }}</p>
              </div>
              <a class="receipt-link" href="{{ $loan->status === 'returned' ? route('peminjaman.bukti-pengembalian', $loan) : route('peminjaman.bukti', $loan) }}">{{ $loanStatusLabels[$loan->status] ?? $loan->status }}</a>
            </article>
          @endforeach
        </div>
      @endif
    </section>
  </div>
</body>
</html>
