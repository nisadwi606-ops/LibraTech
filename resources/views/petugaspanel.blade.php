<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $title }} - Panel Petugas LibraTech</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&display=swap" rel="stylesheet">
  <style>
    :root { --sidebar:#c9946f; --canvas:#efd6bf; --header:#aa7f5f; --card:#fff; --text:#181818; --text-soft:#fff8f2; --muted:#7e6049; --line:rgba(147,100,66,.14); --shadow:rgba(91,55,28,.12); --chip:#b18462; --danger:#a94d3f; }
    * { box-sizing:border-box; margin:0; padding:0; }
    body { min-height:100vh; font-family:'Manrope',sans-serif; background:var(--canvas); color:var(--text); }
    .layout { min-height:100vh; display:grid; grid-template-columns:260px 1fr; }
    .sidebar { background:var(--sidebar); padding:38px 20px 28px; }
    .menu { list-style:none; display:grid; gap:10px; }
    .menu a { display:block; padding:10px 12px; border-radius:12px; color:#111; text-decoration:none; font-weight:700; }
    .menu a.active, .menu a:hover { background:rgba(255,248,242,.42); }
    .content { padding:34px; }
    .hero { background:var(--header); color:var(--text-soft); border-radius:26px; padding:22px 24px; box-shadow:0 14px 28px var(--shadow); }
    .hero h1 { font-size:32px; font-weight:700; margin-bottom:6px; }
    .panel { background:var(--card); border-radius:24px; margin-top:24px; box-shadow:0 14px 28px rgba(147,100,66,.08); overflow:hidden; }
    .panel-head { padding:20px 24px; border-bottom:1px solid var(--line); }
    .panel-head p { color:var(--muted); font-size:14px; font-weight:700; }
    .toolbar { padding:16px 24px; border-bottom:1px solid var(--line); background:#fff8f2; }
    .table-wrap { overflow-x:auto; }
    table { width:100%; border-collapse:collapse; }
    th,td { padding:12px 16px; border-bottom:1px solid var(--line); text-align:left; vertical-align:top; font-size:13px; }
    th { background:#fff8f2; color:var(--muted); text-transform:uppercase; font-size:12px; }
    .badge { display:inline-flex; padding:6px 10px; border-radius:999px; background:#f6e0cb; color:#7a5134; font-size:12px; font-weight:800; text-transform:capitalize; }
    .badge.approved { background:#dff3ed; color:#176b67; }
    .badge.rejected { background:#ffe1dc; color:#963120; }
    .btn-small { display:inline-flex; align-items:center; justify-content:center; min-height:34px; padding:0 12px; border:0; border-radius:999px; background:var(--chip); color:#fff; font-size:12px; font-weight:800; text-decoration:none; cursor:pointer; }
    .btn-small.danger { background:var(--danger); }
    .btn-small.ghost { background:#ead7c4; color:#2f241b; }
    .actions { display:flex; gap:8px; flex-wrap:wrap; }
    .cards { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:16px; padding:20px; }
    .card { background:#fff; border:1px solid var(--line); border-radius:18px; padding:18px; text-align:center; }
    .card .value { font-size:34px; font-weight:800; margin-bottom:6px; }
    .alert { margin-top:18px; padding:12px 14px; border-radius:12px; font-weight:700; }
    .alert-success { background:#dff3df; color:#25652a; }
    .alert-danger { background:#ffe1dc; color:#963120; }
    .create-form, .edit-form { display:grid; gap:8px; }
    .create-form { grid-template-columns:repeat(5,minmax(0,1fr)); }
    input, select { min-height:36px; border:1px solid var(--line); border-radius:10px; padding:0 10px; font:inherit; }
    details.edit-box { margin:8px 0; }
    details.edit-box summary { cursor:pointer; color:#6d4f39; font-weight:700; }
    .edit-form { margin-top:8px; grid-template-columns:repeat(5,minmax(0,1fr)); }
    .report-tabs { display:flex; gap:10px; flex-wrap:wrap; padding:16px 24px; border-bottom:1px solid var(--line); background:#fff8f2; }
    .tab-link { display:inline-flex; align-items:center; justify-content:center; min-height:34px; padding:0 12px; border-radius:999px; background:#ead7c4; color:#2f241b; font-size:12px; font-weight:800; text-decoration:none; }
    .tab-link.active { background:var(--chip); color:#fff; }
    .print-tools { padding:12px 24px; border-bottom:1px solid var(--line); }
    .screen-only { display:block; }
    .report-head { display:flex; align-items:flex-start; justify-content:space-between; gap:16px; padding:22px 24px 14px; border-bottom:1px solid var(--line); }
    .report-title h2 { font-size:30px; color:#38506e; line-height:1.1; margin-bottom:4px; }
    .report-title p { color:var(--muted); font-size:13px; }
    .report-meta { min-width:280px; padding:2px 0; }
    .report-meta-row { display:grid; grid-template-columns:110px auto; align-items:baseline; column-gap:8px; font-size:12px; padding:3px 0; }
    .report-meta-row span:first-child { color:var(--muted); font-weight:700; }
    .report-meta-row strong { text-align:left; }
    .report-actions { display:flex; justify-content:flex-end; gap:10px; padding:12px 24px; border-bottom:1px solid var(--line); }
    .report-actions .btn-small { min-width:94px; }
    .report-body-head { padding:16px 24px 10px; border-bottom:1px solid var(--line); }
    .report-body-head h3 { font-size:27px; color:#2a3746; margin-bottom:2px; }
    .report-body-head p { color:var(--muted); font-size:13px; }
    .print-only { display:none; }
    .print-signature { display:none; }
    @media print {
      @page { size: A4 portrait; margin: 14mm; }
      body { background:#fff; color:#111; font-size:11px; }
      .layout { display:block; min-height:auto; }
      .sidebar, .hero, .alert, .report-tabs, .print-tools, .toolbar, .cards, .btn-small, .actions, details.edit-box, .summary-panel { display:none !important; }
      .content { padding:0; }
      .panel { box-shadow:none; border:0; border-radius:0; margin-top:10px; overflow:visible; }
      .panel-head { border-bottom:0; padding:10px 12px; }
      .panel-head p { color:#111; font-size:11px; }
      .print-only { display:block; }
      .screen-only { display:none !important; }
      .report-actions { display:none !important; }
      .report-head { padding:8px 10px; border-bottom:0; }
      .report-title h2 { font-size:17px; color:#111; }
      .report-title p { font-size:10px; color:#111; }
      .report-meta { min-width:220px; padding:0; border:0; background:transparent; }
      .report-meta-row { grid-template-columns:84px auto; column-gap:6px; font-size:10px; }
      .report-body-head { padding:8px 10px; border-bottom:0; }
      .report-body-head h3 { font-size:16px; color:#111; }
      .report-body-head p { font-size:10px; color:#111; }
      .table-wrap { overflow:visible; }
      table { width:100%; border-collapse:collapse; page-break-inside:auto; }
      thead { display:table-header-group; }
      tr, td, th { page-break-inside:avoid; }
      th, td { border:1px solid #888; padding:7px 8px; font-size:10.5px; }
      th { background:#f1f1f1 !important; color:#111; }
      .badge { border:1px solid #888; background:#fff !important; color:#111 !important; padding:2px 6px; font-size:10px; }
      .print-signature { display:flex; justify-content:flex-end; padding:18px 12px 8px; }
      .print-signature .box { min-width:220px; text-align:center; font-size:11px; }
      .print-signature .spacer { height:56px; }
    }
    @media (max-width:960px) { .layout { grid-template-columns:1fr; } .menu { grid-template-columns:repeat(2,minmax(0,1fr)); } .content { padding:18px; } .cards, .create-form, .edit-form { grid-template-columns:1fr; } }
  </style>
</head>
<body>
  <main class="layout">
    <aside class="sidebar">
      <ul class="menu">
        <li><a href="{{ route('dashboardpetugas') }}">Dashboard</a></li>
        <li><a class="{{ $page === 'buku' ? 'active' : '' }}" href="{{ route('petugas.buku') }}">Kelola Buku</a></li>
        <li><a class="{{ $page === 'peminjaman' ? 'active' : '' }}" href="{{ route('petugas.peminjaman') }}">Peminjaman</a></li>
        <li><a class="{{ $page === 'pengembalian' ? 'active' : '' }}" href="{{ route('petugas.pengembalian') }}">Pengembalian Buku</a></li>
        <li><a class="{{ str_starts_with($page, 'laporan') ? 'active' : '' }}" href="{{ route('petugas.laporan') }}">Laporan</a></li>
        <li><a href="{{ route('logout.petugas') }}">Keluar</a></li>
      </ul>
    </aside>
    <section class="content">
      <header class="hero">
        <h1>{{ $title }}</h1>
        <p>{{ $petugas['name'] }} - {{ $petugas['email'] }}</p>
      </header>

      @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
      @if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif

      @if ($page === 'buku')
        <section class="panel summary-panel">
          <div class="panel-head"><p>Tambah dan kelola buku perpustakaan.</p></div>
          <div class="toolbar">
            <form class="create-form" method="POST" action="{{ route('petugas.buku.store') }}">
              @csrf
              <select name="category_id" required><option value="">Kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select>
              <input name="code" placeholder="Kode buku" required>
              <input name="title" placeholder="Judul buku" required>
              <input name="author" placeholder="Penulis" required>
              <div class="actions"><input type="number" name="stock" min="0" placeholder="Stok" required><button class="btn-small" type="submit">Tambah</button></div>
            </form>
          </div>
          <div class="table-wrap">
            <table><thead><tr><th>Kode</th><th>Judul</th><th>Penulis</th><th>Kategori</th><th>Stok</th><th>Aksi</th></tr></thead><tbody>
              @forelse($books as $b)
                <tr>
                  <td>{{ $b->code }}</td><td>{{ $b->title }}</td><td>{{ $b->author }}</td><td>{{ $b->category?->name ?? '-' }}</td><td>{{ $b->available_stock }} / {{ $b->stock }}</td>
                  <td>
                    <div class="actions">
                      <form method="POST" action="{{ route('petugas.buku.destroy', $b) }}">@csrf @method('DELETE')<button class="btn-small danger" type="submit">Hapus</button></form>
                    </div>
                    <details class="edit-box">
                      <summary>Edit</summary>
                      <form class="edit-form" method="POST" action="{{ route('petugas.buku.update', $b) }}">
                        @csrf @method('PATCH')
                        <select name="category_id" required>@foreach($categories as $category)<option value="{{ $category->id }}" @selected($b->category_id === $category->id)>{{ $category->name }}</option>@endforeach</select>
                        <input name="code" value="{{ $b->code }}" required>
                        <input name="title" value="{{ $b->title }}" required>
                        <input name="author" value="{{ $b->author }}" required>
                        <div class="actions"><input type="number" name="stock" value="{{ $b->stock }}" min="0" required><input type="number" name="available_stock" value="{{ $b->available_stock }}" min="0" required><button class="btn-small" type="submit">Simpan</button></div>
                      </form>
                    </details>
                  </td>
                </tr>
              @empty <tr><td colspan="6">Belum ada data.</td></tr> @endforelse
            </tbody></table>
          </div>
        </section>
      @endif

      @if ($page === 'peminjaman')
        @php $labels=['pending'=>'Menunggu','approved'=>'Disetujui','borrowed'=>'Dipinjam','returned'=>'Kembali','late'=>'Terlambat','rejected'=>'Ditolak','cancelled'=>'Dibatalkan']; @endphp
        <section class="panel"><div class="panel-head"><p>Daftar peminjaman user.</p></div><div class="table-wrap"><table><thead><tr><th>Kode</th><th>User</th><th>Buku</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead><tbody>@forelse($loans as $loan)<tr><td>{{ $loan->loan_code }}</td><td>{{ $loan->user?->name ?? '-' }}</td><td>{{ $loan->book?->title ?? '-' }}</td><td>{{ $loan->created_at?->format('d M Y') ?? '-' }}</td><td><span class="badge {{ $loan->status }}">{{ $labels[$loan->status] ?? $loan->status }}</span></td><td><div class="actions"><a class="btn-small ghost" href="{{ route('peminjaman.bukti', $loan) }}">Bukti</a><form method="POST" action="{{ route('petugas.peminjaman.destroy', $loan) }}">@csrf @method('DELETE')<button class="btn-small danger" type="submit">Hapus</button></form></div></td></tr>@empty<tr><td colspan="6">Belum ada data.</td></tr>@endforelse</tbody></table></div></section>
      @endif

      @if ($page === 'pengembalian')
        <section class="panel">
          <div class="panel-head"><p>Daftar buku yang sudah dikembalikan user.</p></div>
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Kode</th>
                  <th>User</th>
                  <th>Buku</th>
                  <th>Tgl Kembali</th>
                  <th>Status</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                @forelse($returns as $loan)
                  <tr>
                    <td>{{ $loan->loan_code }}</td>
                    <td>{{ $loan->user?->name ?? '-' }}</td>
                    <td>{{ $loan->book?->title ?? '-' }}</td>
                    <td>{{ $loan->returned_at?->format('d M Y H:i') ?? '-' }}</td>
                    <td><span class="badge {{ $loan->status }}">Kembali</span></td>
                    <td>
                      <div class="actions">
                        <a class="btn-small ghost" href="{{ route('peminjaman.bukti-pengembalian', $loan) }}">Lihat Bukti</a>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="6">Belum ada data pengembalian.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </section>
      @endif

      @if (str_starts_with($page, 'laporan'))
        @php $labels=['pending'=>'Menunggu','approved'=>'Disetujui','borrowed'=>'Dipinjam','returned'=>'Kembali','late'=>'Terlambat','rejected'=>'Ditolak','cancelled'=>'Dibatalkan']; @endphp
        <section class="panel">
          <div class="panel-head"><p>Ringkasan statistik perpustakaan.</p></div>
          <div class="cards">
            <article class="card"><div class="value">{{ $booksCount }}</div><div>Total Buku</div></article>
            <article class="card"><div class="value">{{ $usersCount }}</div><div>Total Pengguna</div></article>
            <article class="card"><div class="value">{{ $categoriesCount }}</div><div>Total Kategori</div></article>
            <article class="card"><div class="value">{{ $pendingLoansCount }}</div><div>Peminjaman Pending</div></article>
          </div>
        </section>
        <section class="panel">
          <div class="panel-head screen-only"><p>Laporan detail per kategori data.</p></div>
          <div class="report-head print-only">
            <div class="report-title">
              <h2>LibraTech</h2>
              <p>Laporan Data Perpustakaan</p>
            </div>
            <div class="report-meta">
              <div class="report-meta-row"><span>Tanggal</span><strong>{{ now()->format('d M Y') }}</strong></div>
              <div class="report-meta-row"><span>Jumlah data</span><strong>
                @if (($laporanTab ?? 'pengguna') === 'pengguna') {{ $reportUsers->count() }}
                @elseif (($laporanTab ?? 'pengguna') === 'kategori') {{ $reportCategories->count() }}
                @elseif (($laporanTab ?? 'pengguna') === 'buku') {{ $reportBooks->count() }}
                @elseif (($laporanTab ?? 'pengguna') === 'pinjam') {{ $reportLoans->count() }}
                @else {{ $reportReturns->count() }} @endif
              </strong></div>
              <div class="report-meta-row"><span>Dicetak oleh</span><strong>{{ $petugas['name'] ?? auth()->user()?->name ?? 'Petugas' }}</strong></div>
            </div>
          </div>
          <div class="report-tabs">
            <a class="tab-link {{ ($laporanTab ?? 'pengguna') === 'pengguna' ? 'active' : '' }}" href="{{ route('petugas.laporan.pengguna') }}">Pengguna</a>
            <a class="tab-link {{ ($laporanTab ?? 'pengguna') === 'kategori' ? 'active' : '' }}" href="{{ route('petugas.laporan.kategori') }}">Kategori</a>
            <a class="tab-link {{ ($laporanTab ?? 'pengguna') === 'buku' ? 'active' : '' }}" href="{{ route('petugas.laporan.buku') }}">Manajemen Buku</a>
            <a class="tab-link {{ ($laporanTab ?? 'pengguna') === 'pinjam' ? 'active' : '' }}" href="{{ route('petugas.laporan.pinjam') }}">Pinjam Buku</a>
            <a class="tab-link {{ ($laporanTab ?? 'pengguna') === 'kembali' ? 'active' : '' }}" href="{{ route('petugas.laporan.kembali') }}">Pengembalian Buku</a>
          </div>
          <div class="report-actions"><a class="btn-small ghost" href="{{ route('petugas.laporan') }}">Kembali</a><button class="btn-small" type="button" onclick="window.print()">Cetak PDF</button></div>
          <div class="table-wrap">
            @if (($laporanTab ?? 'pengguna') === 'pengguna')
              <table><thead><tr><th>Nama</th><th>Username</th><th>Email</th><th>Alamat</th><th>Status</th></tr></thead><tbody>@forelse($reportUsers as $u)<tr><td>{{ $u->name }}</td><td>{{ $u->username }}</td><td>{{ $u->email }}</td><td>{{ $u->address ?? '-' }}</td><td><span class="badge">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td></tr>@empty<tr><td colspan="5">Belum ada data.</td></tr>@endforelse</tbody></table>
            @elseif (($laporanTab ?? 'pengguna') === 'kategori')
              <table><thead><tr><th>Nama</th><th>Jumlah Buku</th><th>Deskripsi</th><th>Status</th></tr></thead><tbody>@forelse($reportCategories as $c)<tr><td>{{ $c->name }}</td><td>{{ $c->books_count }}</td><td>{{ $c->description ?? '-' }}</td><td><span class="badge">{{ $c->books_count > 0 ? 'Digunakan' : 'Kosong' }}</span></td></tr>@empty<tr><td colspan="4">Belum ada data.</td></tr>@endforelse</tbody></table>
            @elseif (($laporanTab ?? 'pengguna') === 'buku')
              <table><thead><tr><th>Kode</th><th>Judul</th><th>Kategori</th><th>Stok</th><th>Status</th></tr></thead><tbody>@forelse($reportBooks as $b)<tr><td>{{ $b->code }}</td><td>{{ $b->title }}</td><td>{{ $b->category?->name ?? '-' }}</td><td>{{ $b->available_stock }}/{{ $b->stock }}</td><td><span class="badge">{{ $b->is_active ? 'Aktif' : 'Nonaktif' }}</span></td></tr>@empty<tr><td colspan="5">Belum ada data.</td></tr>@endforelse</tbody></table>
            @elseif (($laporanTab ?? 'pengguna') === 'pinjam')
              <table><thead><tr><th>Kode</th><th>User</th><th>Buku</th><th>Status</th><th>Tanggal</th></tr></thead><tbody>@forelse($reportLoans as $loan)<tr><td>{{ $loan->loan_code }}</td><td>{{ $loan->user?->name ?? '-' }}</td><td>{{ $loan->book?->title ?? '-' }}</td><td><span class="badge {{ $loan->status }}">{{ $labels[$loan->status] ?? $loan->status }}</span></td><td>{{ $loan->created_at?->format('d M Y') ?? '-' }}</td></tr>@empty<tr><td colspan="5">Belum ada data.</td></tr>@endforelse</tbody></table>
            @else
              <table><thead><tr><th>Kode</th><th>User</th><th>Buku</th><th>Status</th><th>Tgl Kembali</th></tr></thead><tbody>@forelse($reportReturns as $loan)<tr><td>{{ $loan->loan_code }}</td><td>{{ $loan->user?->name ?? '-' }}</td><td>{{ $loan->book?->title ?? '-' }}</td><td><span class="badge {{ $loan->status }}">{{ $labels[$loan->status] ?? $loan->status }}</span></td><td>{{ $loan->returned_at?->format('d M Y') ?? '-' }}</td></tr>@empty<tr><td colspan="5">Belum ada data.</td></tr>@endforelse</tbody></table>
            @endif
          </div>
          <div class="print-signature">
            <div class="box">
              <div>Petugas,</div>
              <div class="spacer"></div>
              <div><strong>{{ $petugas['name'] ?? auth()->user()?->name ?? 'Petugas' }}</strong></div>
            </div>
          </div>
        </section>
      @endif
    </section>
  </main>
</body>
</html>
