<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Form Peminjaman Buku</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
      font-family: 'Segoe UI', sans-serif;
      background:
        linear-gradient(135deg, rgba(248, 238, 227, 0.92) 0%, rgba(223, 243, 237, 0.9) 100%),
        url("{{ asset('asset/RUANGBC.jpg') }}") center center / cover no-repeat;
      color: #3d2b1f;
    }

    .card {
      width: min(100%, 860px);
      background: #fffaf5;
      border-radius: 18px;
      padding: 30px;
      box-shadow: 0 18px 40px rgba(61, 43, 31, 0.14);
    }

    .eyebrow {
      color: #c97d3a;
      font-size: 13px;
      font-weight: 800;
      letter-spacing: 1.4px;
      margin-bottom: 8px;
      text-transform: uppercase;
    }

    h1 {
      font-size: 28px;
      margin-bottom: 12px;
    }

    p {
      line-height: 1.7;
      color: #6e523d;
    }

    .book-box {
      margin: 24px 0;
      padding: 18px;
      border-radius: 12px;
      background: #f5e6d0;
      border: 1px solid rgba(139, 94, 60, 0.16);
    }

    .book-preview {
      display: grid;
      grid-template-columns: 180px 1fr;
      gap: 20px;
      align-items: center;
    }

    .book-cover {
      width: 100%;
      height: 230px;
      object-fit: contain;
      padding: 12px;
      border-radius: 12px;
      background: rgba(255, 255, 255, 0.58);
    }

    .book-title {
      font-size: 22px;
      font-weight: 800;
      margin-bottom: 8px;
    }

    .book-meta {
      display: grid;
      gap: 6px;
      color: #6e523d;
      font-size: 15px;
    }

    .alert {
      margin: 16px 0 0;
      padding: 12px 14px;
      border-radius: 10px;
      font-weight: 700;
    }

    .alert-success {
      background: #e5f6df;
      color: #2f6b22;
    }

    .alert-danger {
      background: #ffe1dc;
      color: #9a2c1d;
    }

    .actions {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
    }

    .borrow-form {
      width: 100%;
      display: grid;
      gap: 10px;
      margin-bottom: 12px;
    }

    .field-input,
    .field-textarea {
      width: 100%;
      border: 1px solid rgba(61, 43, 31, 0.16);
      border-radius: 10px;
      font: inherit;
      color: #3d2b1f;
      background: #fff;
    }

    .field-input {
      min-height: 42px;
      padding: 0 12px;
    }

    .field-textarea {
      min-height: 86px;
      padding: 10px 12px;
      resize: vertical;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-height: 44px;
      padding: 0 20px;
      border: 0;
      border-radius: 999px;
      cursor: pointer;
      text-decoration: none;
      font: inherit;
      font-weight: 700;
      transition: transform 0.2s ease, background 0.2s ease;
    }

    .btn-primary {
      background: #176b67;
      color: #fff;
    }

    .btn-secondary {
      background: #f0d9bf;
      color: #3d2b1f;
    }

    .btn[disabled] {
      cursor: not-allowed;
      opacity: 0.58;
    }

    .btn:hover:not([disabled]) {
      transform: translateY(-1px);
    }

    @media (max-width: 680px) {
      .book-preview {
        grid-template-columns: 1fr;
      }

      .book-cover {
        height: 210px;
      }
    }
  </style>
</head>
<body>
  <main class="card">
    <div class="eyebrow">Form Peminjaman</div>
    <h1>Ajukan Peminjaman Buku</h1>
    <p>Lengkapi form ini untuk mengajukan peminjaman. Setelah dikirim, admin akan memproses permintaanmu.</p>

    @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
      <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    @if ($book)
      <section class="book-box">
        <div class="book-preview">
          <img class="book-cover" src="{{ asset($bookImage) }}" alt="{{ $book->title }}">
          <div>
            <div class="book-title">{{ $book->title }}</div>
            <div class="book-meta">
              <span>Penulis: {{ $book->author }}</span>
              <span>Kategori: {{ $book->category?->name ?? '-' }}</span>
              <span>Stok tersedia: {{ $book->available_stock }}</span>
              <span>Batas pengembalian: 7 hari setelah disetujui admin</span>
            </div>
          </div>
        </div>
      </section>

      <div class="actions">
        @if ($user)
          <form method="POST" action="{{ route('pinjam.submit') }}">
            @csrf
            <input type="hidden" name="book_code" value="{{ $book->code }}">
            <div class="borrow-form">
              <input
                class="field-input"
                type="text"
                name="borrower_name"
                value="{{ old('borrower_name', $user['name'] ?? '') }}"
                placeholder="Nama peminjam"
                required
              >
              <input
                class="field-input"
                type="email"
                name="borrower_email"
                value="{{ old('borrower_email', $user['email'] ?? '') }}"
                placeholder="Email peminjam"
                required
              >
              <textarea
                class="field-textarea"
                name="notes"
                placeholder="Catatan peminjaman (opsional)"
              >{{ old('notes') }}</textarea>
            </div>
            <button class="btn btn-primary" type="submit" @disabled($book->available_stock < 1)>
              Kirim Pengajuan Peminjaman
            </button>
          </form>
        @else
          <a class="btn btn-primary" href="{{ route('login.user') }}">Login untuk Isi Form</a>
        @endif

        <a class="btn btn-secondary" href="{{ route($user ? 'dashboarduser' : 'home') }}">Kembali ke Koleksi</a>
      </div>
    @else
      <section class="book-box">
        <div class="book-title">Buku belum dipilih</div>
        <p>Pilih buku dari halaman koleksi agar bisa langsung dipinjam.</p>
      </section>

      <div class="actions">
        <a class="btn btn-primary" href="{{ route($user ? 'dashboarduser' : 'home') }}">Pilih Buku</a>
      </div>
    @endif
  </main>
</body>
</html>
