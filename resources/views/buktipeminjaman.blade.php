<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Bukti Peminjaman Buku</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --ink: #213047;
      --muted: #6f7c8f;
      --line: #d7deea;
      --soft: #f6f9ff;
      --brand: #2f5ea8;
    }
    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
      font-family: "Segoe UI", Arial, Helvetica, sans-serif;
      color: var(--ink);
      background: radial-gradient(circle at top left, #f0f4ff, #e8eef9 40%, #d9e2f2);
    }
    .receipt {
      width: min(100%, 860px);
      background: #fff;
      border: 1px solid var(--line);
      border-radius: 16px;
      box-shadow: 0 18px 38px rgba(23, 35, 57, 0.14);
      overflow: hidden;
    }
    .head {
      padding: 22px 28px 16px;
      border-bottom: 1px solid var(--line);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
    }
    .brand {
      display: flex;
      align-items: center;
      gap: 12px;
      font-weight: 800;
      color: var(--brand);
    }
    .logo {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      border: 2px solid #7f95bc;
      display: grid;
      place-items: center;
      font-size: 22px;
      line-height: 1;
    }
    .site {
      color: var(--muted);
      font-size: 14px;
      font-weight: 700;
    }
    .title {
      text-align: center;
      padding: 20px 28px 6px;
      font-size: 34px;
      letter-spacing: 0.2px;
      font-weight: 800;
    }
    .subtitle {
      text-align: center;
      color: var(--muted);
      font-style: italic;
      margin-bottom: 18px;
    }
    .body {
      padding: 0 28px 24px;
    }
    .grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px 18px;
      margin-bottom: 16px;
    }
    .item {
      border: 1px solid var(--line);
      border-radius: 10px;
      padding: 10px 12px;
      background: var(--soft);
    }
    .label {
      font-size: 12px;
      font-weight: 800;
      color: var(--muted);
      text-transform: uppercase;
      margin-bottom: 4px;
      letter-spacing: 0.4px;
    }
    .value {
      font-size: 15px;
      font-weight: 700;
      color: var(--ink);
      line-height: 1.45;
      word-break: break-word;
    }
    .book-box {
      border: 1px solid #aebed8;
      border-radius: 12px;
      padding: 14px;
      margin-bottom: 14px;
    }
    .book-title {
      font-size: 18px;
      font-weight: 800;
      margin-bottom: 8px;
      color: #1d2c42;
    }
    .book-meta {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 10px;
      font-size: 14px;
      color: #31435f;
    }
    .closing {
      border-top: 1px solid var(--line);
      padding-top: 14px;
      text-align: center;
      color: var(--muted);
      font-style: italic;
      font-size: 15px;
    }
    .actions {
      display: flex;
      justify-content: center;
      gap: 10px;
      padding: 0 28px 26px;
      flex-wrap: wrap;
    }
    .btn {
      min-height: 42px;
      min-width: 132px;
      padding: 0 14px;
      border-radius: 999px;
      border: 1px solid transparent;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      font-weight: 700;
      cursor: pointer;
    }
    .btn-print {
      background: #e9f0ff;
      color: #2f5ea8;
      border-color: #bfd0ef;
    }
    .btn-close {
      background: #2b3547;
      color: #fff;
    }
    @media (max-width: 760px) {
      .title { font-size: 28px; }
      .grid { grid-template-columns: 1fr; }
      .book-meta { grid-template-columns: 1fr; }
    }
    @media print {
      body { background: #fff; padding: 0; }
      .receipt { box-shadow: none; border-radius: 0; }
      .actions { display: none; }
    }
  </style>
</head>
<body>
  @php
    $pickupCode = preg_replace('/\D/', '', $loan->loan_code ?? '');
    $pickupCode = $pickupCode !== '' ? substr($pickupCode, -6) : str_pad((string) $loan->id, 6, '0', STR_PAD_LEFT);
  @endphp

  <main class="receipt">
    <header class="head">
      <div class="brand">
        <div class="logo">L</div>
        <span>LibraTech Library</span>
      </div>
      <div class="site">www.libratech-library.id</div>
    </header>

    <h1 class="title">Bukti Peminjaman Buku</h1>
    <p class="subtitle">Dokumen resmi peminjaman</p>

    <section class="body">
      <div class="grid">
        <div class="item">
          <div class="label">Nama Peminjam</div>
          <div class="value">{{ $loan->user?->name ?? '-' }}</div>
        </div>
        <div class="item">
          <div class="label">Email</div>
          <div class="value">{{ $loan->user?->email ?? '-' }}</div>
        </div>
        <div class="item">
          <div class="label">Tanggal Peminjaman</div>
          <div class="value">{{ $loan->borrowed_at?->format('d M Y H:i') ?? $loan->created_at?->format('d M Y H:i') ?? '-' }}</div>
        </div>
        <div class="item">
          <div class="label">Tanggal Pengembalian</div>
          <div class="value">{{ $loan->due_at?->format('d M Y') ?? '-' }}</div>
        </div>
        <div class="item">
          <div class="label">Kode Pengambilan</div>
          <div class="value">{{ $pickupCode }}</div>
        </div>
        <div class="item">
          <div class="label">Status</div>
          <div class="value">{{ strtoupper($loan->status ?? '-') }}</div>
        </div>
      </div>

      <div class="book-box">
        <div class="book-title">{{ $loan->book?->title ?? '-' }}</div>
        <div class="book-meta">
          <div>Penulis: <strong>{{ $loan->book?->author ?? '-' }}</strong></div>
          <div>Kategori: <strong>{{ $loan->book?->category?->name ?? '-' }}</strong></div>
          <div>Jumlah: <strong>{{ $loan->quantity }} buku</strong></div>
        </div>
      </div>

      <p class="closing">Terima kasih sudah menggunakan layanan LibraTech.</p>
    </section>

    <div class="actions">
      <a class="btn btn-print" href="javascript:window.print()">Cetak PDF</a>
      <a class="btn btn-close" href="{{ route($backRoute) }}">Tutup</a>
    </div>
  </main>
</body>
</html>
