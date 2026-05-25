<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $title }} - Admin LibraTech</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&display=swap" rel="stylesheet">
  <style>
    :root { --sidebar:#ce976f; --canvas:#efd0b2; --header:#b28563; --card:#fff; --text:#181818; --text-soft:#fff8f2; --muted:#7e6049; --line:rgba(147,100,66,.14); --shadow:rgba(91,55,28,.12); --chip:#b18462; --danger:#a94d3f; }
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
    .cards { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:16px; padding:20px; }
    .card { background:#fff; border:1px solid var(--line); border-radius:18px; padding:18px; text-align:center; }
    .card .value { font-size:34px; font-weight:800; margin-bottom:6px; }
    .empty { padding:18px 24px; color:var(--muted); }
    .alert { margin-top:18px; padding:12px 14px; border-radius:12px; font-weight:700; }
    .alert-success { background:#dff3df; color:#25652a; }
    .alert-danger { background:#ffe1dc; color:#963120; }
    .create-form, .edit-form { display:grid; gap:8px; }
    .create-form { grid-template-columns:repeat(5,minmax(0,1fr)); }
    .create-form.petugas { grid-template-columns:repeat(4,minmax(0,1fr)); }
    .create-form.kategori { grid-template-columns:2fr 3fr auto; }
    input, select { min-height:36px; border:1px solid var(--line); border-radius:10px; padding:0 10px; font:inherit; }
    details.edit-box { margin:8px 0; }
    details.edit-box summary { cursor:pointer; color:#6d4f39; font-weight:700; }
    .edit-form { margin-top:8px; grid-template-columns:repeat(5,minmax(0,1fr)); }
    .edit-form.petugas { grid-template-columns:repeat(3,minmax(0,1fr)) auto; }
    .edit-form.kategori { grid-template-columns:2fr 3fr auto; }
    .stack { display:grid; gap:8px; }
    .profile-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; }
    .profile-grid .full { grid-column:1 / -1; }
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
    @media (max-width:960px) {
      .layout { grid-template-columns:1fr; }
      .menu { grid-template-columns:repeat(2,minmax(0,1fr)); }
      .content { padding:18px; }
      .cards, .create-form, .create-form.petugas, .create-form.kategori, .edit-form, .edit-form.petugas, .edit-form.kategori, .profile-grid { grid-template-columns:1fr; }
    }
  </style>
</head>
<body>
  <main class="layout">
    <aside class="sidebar">
      <ul class="menu">
        <li><a class="{{ $page === 'dashboard' ? 'active' : '' }}" href="{{ route('dashboardadmin') }}">Dashboard</a></li>
        <li><a class="{{ $page === 'pengguna' ? 'active' : '' }}" href="{{ route('admin.pengguna') }}">Pengguna</a></li>
        <li><a class="{{ $page === 'anggota' ? 'active' : '' }}" href="{{ route('admin.anggota') }}">Kelola Anggota</a></li>
        <li><a class="{{ $page === 'buku' ? 'active' : '' }}" href="{{ route('admin.buku') }}">Kelola Buku</a></li>
        <li><a class="{{ $page === 'peminjaman' ? 'active' : '' }}" href="{{ route('admin.peminjaman') }}">Peminjaman</a></li>
        <li><a class="{{ $page === 'pengembalian' ? 'active' : '' }}" href="{{ route('admin.pengembalian') }}">Pengembalian Buku</a></li>
        <li><a class="{{ $page === 'kategori' ? 'active' : '' }}" href="{{ route('admin.kategori') }}">Kelola Kategori</a></li>
        <li><a class="{{ $page === 'petugas' ? 'active' : '' }}" href="{{ route('admin.petugas') }}">Petugas</a></li>
        <li><a class="{{ $page === 'profil' ? 'active' : '' }}" href="{{ route('admin.profil') }}">Profil</a></li>
        <li><a class="{{ str_starts_with($page, 'laporan') ? 'active' : '' }}" href="{{ route('admin.laporan') }}">Laporan</a></li>
        <li><a class="{{ $page === 'ulasan' ? 'active' : '' }}" href="{{ route('admin.ulasan') }}">Ulasan</a></li>
        <li><a href="{{ route('logout.admin') }}">Keluar</a></li>
      </ul>
    </aside>
    <section class="content">
      <header class="hero">
        <h1>{{ $title }}</h1>
        <p>{{ $admin['name'] }} - {{ $admin['email'] }}</p>
      </header>

      @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
      @if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif

      @if ($page === 'dashboard')
        <section class="panel"><div class="panel-head"><p>Ringkasan cepat dashboard admin.</p></div><div class="cards"><article class="card"><div class="value">{{ $booksCount }}</div><div>Total Buku</div></article><article class="card"><div class="value">{{ $usersCount }}</div><div>Total Anggota</div></article><article class="card"><a class="btn-small" href="{{ route('admin.peminjaman') }}">Buka Peminjaman</a></article></div></section>
      @endif

      @if ($page === 'profil')
        <section class="panel">
          <div class="panel-head"><p>Edit informasi akun admin.</p></div>
          <div class="toolbar">
            <form method="POST" action="{{ route('admin.profil.update') }}">
              @csrf
              @method('PATCH')
              <div class="profile-grid">
                <div>
                  <input name="name" value="{{ old('name', $admin['name']) }}" placeholder="Nama admin" required>
                </div>
                <div>
                  <input name="username" value="{{ old('username', $admin['username']) }}" placeholder="Username" required>
                </div>
                <div>
                  <input type="email" name="email" value="{{ old('email', $admin['email']) }}" placeholder="Email" required>
                </div>
                <div>
                  <select name="address">
                    <option value="">Pilih Kecamatan di Kabupaten Bogor</option>
                    <optgroup label="Kabupaten Bogor">
                      <option value="Kabupaten Bogor - Babakan Madang" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Babakan Madang')>Babakan Madang</option>
                      <option value="Kabupaten Bogor - Bojonggede" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Bojonggede')>Bojonggede</option>
                      <option value="Kabupaten Bogor - Caringin" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Caringin')>Caringin</option>
                      <option value="Kabupaten Bogor - Cariu" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Cariu')>Cariu</option>
                      <option value="Kabupaten Bogor - Ciampea" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Ciampea')>Ciampea</option>
                      <option value="Kabupaten Bogor - Ciawi" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Ciawi')>Ciawi</option>
                      <option value="Kabupaten Bogor - Cibinong" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Cibinong')>Cibinong</option>
                      <option value="Kabupaten Bogor - Cibungbulang" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Cibungbulang')>Cibungbulang</option>
                      <option value="Kabupaten Bogor - Cigombong" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Cigombong')>Cigombong</option>
                      <option value="Kabupaten Bogor - Cigudeg" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Cigudeg')>Cigudeg</option>
                      <option value="Kabupaten Bogor - Cijeruk" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Cijeruk')>Cijeruk</option>
                      <option value="Kabupaten Bogor - Cileungsi" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Cileungsi')>Cileungsi</option>
                      <option value="Kabupaten Bogor - Ciomas" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Ciomas')>Ciomas</option>
                      <option value="Kabupaten Bogor - Cisarua" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Cisarua')>Cisarua</option>
                      <option value="Kabupaten Bogor - Ciseeng" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Ciseeng')>Ciseeng</option>
                      <option value="Kabupaten Bogor - Citeureup" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Citeureup')>Citeureup</option>
                      <option value="Kabupaten Bogor - Dramaga" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Dramaga')>Dramaga</option>
                      <option value="Kabupaten Bogor - Gunung Putri" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Gunung Putri')>Gunung Putri</option>
                      <option value="Kabupaten Bogor - Gunung Sindur" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Gunung Sindur')>Gunung Sindur</option>
                      <option value="Kabupaten Bogor - Jasinga" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Jasinga')>Jasinga</option>
                      <option value="Kabupaten Bogor - Jonggol" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Jonggol')>Jonggol</option>
                      <option value="Kabupaten Bogor - Klapanunggal" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Klapanunggal')>Klapanunggal</option>
                      <option value="Kabupaten Bogor - Kemang" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Kemang')>Kemang</option>
                      <option value="Kabupaten Bogor - Leuwiliang" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Leuwiliang')>Leuwiliang</option>
                      <option value="Kabupaten Bogor - Leuwisadeng" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Leuwisadeng')>Leuwisadeng</option>
                      <option value="Kabupaten Bogor - Megamendung" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Megamendung')>Megamendung</option>
                      <option value="Kabupaten Bogor - Nanggung" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Nanggung')>Nanggung</option>
                      <option value="Kabupaten Bogor - Pamijahan" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Pamijahan')>Pamijahan</option>
                      <option value="Kabupaten Bogor - Parung" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Parung')>Parung</option>
                      <option value="Kabupaten Bogor - Parung Panjang" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Parung Panjang')>Parung Panjang</option>
                      <option value="Kabupaten Bogor - Ranca Bungur" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Ranca Bungur')>Ranca Bungur</option>
                      <option value="Kabupaten Bogor - Rumpin" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Rumpin')>Rumpin</option>
                      <option value="Kabupaten Bogor - Sukajaya" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Sukajaya')>Sukajaya</option>
                      <option value="Kabupaten Bogor - Sukamakmur" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Sukamakmur')>Sukamakmur</option>
                      <option value="Kabupaten Bogor - Sukaraja" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Sukaraja')>Sukaraja</option>
                      <option value="Kabupaten Bogor - Tajurhalang" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Tajurhalang')>Tajurhalang</option>
                      <option value="Kabupaten Bogor - Tamansari" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Tamansari')>Tamansari</option>
                      <option value="Kabupaten Bogor - Tanjungsari" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Tanjungsari')>Tanjungsari</option>
                      <option value="Kabupaten Bogor - Tenjo" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Tenjo')>Tenjo</option>
                      <option value="Kabupaten Bogor - Tenjolaya" @selected(old('address', $admin['address'] ?? '') === 'Kabupaten Bogor - Tenjolaya')>Tenjolaya</option>
                    </optgroup>
                  </select>
                </div>
                <div class="full actions">
                  <button class="btn-small" type="submit">Simpan Perubahan</button>
                </div>
              </div>
            </form>
          </div>
        </section>
      @endif

      @if (str_starts_with($page, 'laporan'))
        @php $labels=['pending'=>'Menunggu','approved'=>'Disetujui','borrowed'=>'Dipinjam','returned'=>'Kembali','late'=>'Terlambat','rejected'=>'Ditolak','cancelled'=>'Dibatalkan']; @endphp
        <section class="panel summary-panel">
          <div class="panel-head"><p>Ringkasan statistik perpustakaan.</p></div>
          <div class="cards">
            <article class="card"><div class="value">{{ $booksCount }}</div><div>Total Buku</div></article>
            <article class="card"><div class="value">{{ $usersCount }}</div><div>Total Anggota</div></article>
            <article class="card"><div class="value">{{ $petugasCount }}</div><div>Total Petugas</div></article>
            <article class="card"><div class="value">{{ $categoriesCount }}</div><div>Total Kategori</div></article>
            <article class="card"><div class="value">{{ $pendingLoansCount }}</div><div>Pending</div></article>
            <article class="card"><div class="value">{{ $returnedLoansCount }}</div><div>Dikembalikan</div></article>
          </div>
        </section>
        <section class="panel">
          <div class="panel-head screen-only"><p>Laporan admin: klik kategori untuk menampilkan data.</p></div>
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
              <div class="report-meta-row"><span>Dicetak oleh</span><strong>{{ $admin['name'] }}</strong></div>
            </div>
          </div>
          <div class="report-tabs">
            <a class="tab-link {{ ($laporanTab ?? 'pengguna') === 'pengguna' ? 'active' : '' }}" href="{{ route('admin.laporan.pengguna') }}">Pengguna</a>
            <a class="tab-link {{ ($laporanTab ?? 'pengguna') === 'kategori' ? 'active' : '' }}" href="{{ route('admin.laporan.kategori') }}">Kategori</a>
            <a class="tab-link {{ ($laporanTab ?? 'pengguna') === 'buku' ? 'active' : '' }}" href="{{ route('admin.laporan.buku') }}">Manajemen Buku</a>
            <a class="tab-link {{ ($laporanTab ?? 'pengguna') === 'pinjam' ? 'active' : '' }}" href="{{ route('admin.laporan.pinjam') }}">Pinjam Buku</a>
            <a class="tab-link {{ ($laporanTab ?? 'pengguna') === 'kembali' ? 'active' : '' }}" href="{{ route('admin.laporan.kembali') }}">Pengembalian Buku</a>
          </div>
          <div class="report-actions">
            <a class="btn-small ghost" href="{{ route('admin.laporan') }}">Kembali</a>
            <button class="btn-small" type="button" onclick="window.print()">Cetak PDF</button>
          </div>
          <div class="table-wrap">
            @if (($laporanTab ?? 'pengguna') === 'pengguna')
              <table><thead><tr><th>Nama</th><th>Username</th><th>Email</th><th>Alamat</th><th>Status</th></tr></thead><tbody>@forelse($reportUsers as $u)<tr><td>{{ $u->name }}</td><td>{{ $u->username }}</td><td>{{ $u->email }}</td><td>{{ $u->address ?? '-' }}</td><td><span class="badge">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td></tr>@empty<tr><td colspan="5">Belum ada data.</td></tr>@endforelse</tbody></table>
            @elseif (($laporanTab ?? 'pengguna') === 'kategori')
              <div class="toolbar">
                <form class="create-form kategori" method="POST" action="{{ route('admin.kategori.store') }}">
                  @csrf
                  <input name="name" placeholder="Nama kategori" required>
                  <input name="description" placeholder="Deskripsi (opsional)">
                  <button class="btn-small" type="submit">Tambah Kategori</button>
                </form>
              </div>
              <table><thead><tr><th>Nama</th><th>Jumlah Buku</th><th>Deskripsi</th><th>Status</th></tr></thead><tbody>@forelse($reportCategories as $c)<tr><td>{{ $c->name }}</td><td>{{ $c->books_count }}</td><td>{{ $c->description ?? '-' }}</td><td><span class="badge">{{ $c->books_count > 0 ? 'Digunakan' : 'Kosong' }}</span></td></tr>@empty<tr><td colspan="4">Belum ada data.</td></tr>@endforelse</tbody></table>
            @elseif (($laporanTab ?? 'pengguna') === 'buku')
              <table><thead><tr><th>Kode</th><th>Judul</th><th>Kategori</th><th>Stok</th><th>Status</th></tr></thead><tbody>@forelse($reportBooks as $b)<tr><td>{{ $b->code }}</td><td>{{ $b->title }}</td><td>{{ $b->category?->name ?? '-' }}</td><td>{{ $b->available_stock }}/{{ $b->stock }}</td><td><span class="badge">Tersedia</span></td></tr>@empty<tr><td colspan="5">Belum ada data.</td></tr>@endforelse</tbody></table>
            @elseif (($laporanTab ?? 'pengguna') === 'pinjam')
              <table><thead><tr><th>Kode</th><th>User</th><th>Buku</th><th>Status</th><th>Tanggal</th></tr></thead><tbody>@forelse($reportLoans as $loan)<tr><td>{{ $loan->loan_code }}</td><td>{{ $loan->user?->name ?? '-' }}</td><td>{{ $loan->book?->title ?? '-' }}</td><td><span class="badge {{ $loan->status }}">{{ $labels[$loan->status] ?? $loan->status }}</span></td><td>{{ $loan->created_at?->format('d M Y') ?? '-' }}</td></tr>@empty<tr><td colspan="5">Belum ada data.</td></tr>@endforelse</tbody></table>
            @else
              <table><thead><tr><th>Kode</th><th>User</th><th>Buku</th><th>Status</th><th>Tgl Kembali</th></tr></thead><tbody>@forelse($reportReturns as $loan)<tr><td>{{ $loan->loan_code }}</td><td>{{ $loan->user?->name ?? '-' }}</td><td>{{ $loan->book?->title ?? '-' }}</td><td><span class="badge {{ $loan->status }}">{{ $labels[$loan->status] ?? $loan->status }}</span></td><td>{{ $loan->returned_at?->format('d M Y') ?? '-' }}</td></tr>@empty<tr><td colspan="5">Belum ada data.</td></tr>@endforelse</tbody></table>
            @endif
          </div>
          <div class="print-signature">
            <div class="box">
              <div>Admin LibraTech</div>
              <div class="spacer"></div>
              <div><strong>{{ $admin['name'] }}</strong></div>
            </div>
          </div>
        </section>
      @endif

      @if ($page === 'buku')
        <section class="panel">
          <div class="panel-head"><p>Tambah dan kelola buku.</p></div>
          <div class="toolbar">
            <form class="create-form" method="POST" action="{{ route('admin.buku.store') }}">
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
                  <td class="stack">
                    <div class="actions">
                      <form method="POST" action="{{ route('admin.buku.destroy', $b) }}">@csrf @method('DELETE')<button class="btn-small danger" type="submit">Hapus</button></form>
                    </div>
                    <details class="edit-box">
                      <summary>Edit</summary>
                      <form class="edit-form" method="POST" action="{{ route('admin.buku.update', $b) }}">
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

      @if ($page === 'kategori')
        <section class="panel">
          <div class="panel-head"><p>Tambah dan kelola kategori.</p></div>
          <div class="toolbar">
            <form class="create-form kategori" method="POST" action="{{ route('admin.kategori.store') }}">
              @csrf
              <input name="name" placeholder="Nama kategori" required>
              <input name="description" placeholder="Deskripsi (opsional)">
              <button class="btn-small" type="submit">Tambah</button>
            </form>
          </div>
          <div class="table-wrap">
            <table><thead><tr><th>Nama</th><th>Jumlah Buku</th><th>Aksi</th></tr></thead><tbody>
              @forelse($categories as $c)
                <tr>
                  <td>{{ $c->name }}</td><td>{{ $c->books_count }}</td>
                  <td class="stack">
                    <div class="actions">
                      <form method="POST" action="{{ route('admin.kategori.destroy', $c) }}">@csrf @method('DELETE')<button class="btn-small danger" type="submit">Hapus</button></form>
                    </div>
                    <details class="edit-box">
                      <summary>Edit</summary>
                      <form class="edit-form kategori" method="POST" action="{{ route('admin.kategori.update', $c) }}">
                        @csrf @method('PATCH')
                        <input name="name" value="{{ $c->name }}" required>
                        <input name="description" value="{{ $c->description }}">
                        <button class="btn-small" type="submit">Simpan</button>
                      </form>
                    </details>
                  </td>
                </tr>
              @empty <tr><td colspan="3">Belum ada data.</td></tr> @endforelse
            </tbody></table>
          </div>
        </section>
      @endif

      @if ($page === 'petugas')
        <section class="panel">
          <div class="panel-head"><p>Tambah dan kelola akun petugas.</p></div>
          <div class="toolbar">
            <form class="create-form petugas" method="POST" action="{{ route('admin.petugas.store') }}">
              @csrf
              <input name="name" placeholder="Nama petugas" required>
              <input name="username" placeholder="Username" required>
              <input type="email" name="email" placeholder="Email" required>
              <div class="actions"><input type="password" name="password" placeholder="Password min 6" required><button class="btn-small" type="submit">Tambah</button></div>
            </form>
          </div>
          <div class="table-wrap">
            <table><thead><tr><th>Nama</th><th>Username</th><th>Email</th><th>Login Terakhir</th><th>Aksi</th></tr></thead><tbody>
              @forelse($petugasList as $p)
                <tr>
                  <td>{{ $p->name }}</td><td>{{ $p->username }}</td><td>{{ $p->email }}</td><td>{{ $p->last_login_at?->format('d M Y H:i') ?? '-' }}</td>
                  <td class="stack">
                    <div class="actions"><form method="POST" action="{{ route('admin.petugas.destroy', $p) }}">@csrf @method('DELETE')<button class="btn-small danger" type="submit">Hapus</button></form></div>
                    <details class="edit-box">
                      <summary>Edit</summary>
                      <form class="edit-form petugas" method="POST" action="{{ route('admin.petugas.update', $p) }}">
                        @csrf @method('PATCH')
                        <input name="name" value="{{ $p->name }}" required>
                        <input name="username" value="{{ $p->username }}" required>
                        <input type="email" name="email" value="{{ $p->email }}" required>
                        <button class="btn-small" type="submit">Simpan</button>
                      </form>
                    </details>
                  </td>
                </tr>
              @empty <tr><td colspan="5">Belum ada data.</td></tr> @endforelse
            </tbody></table>
          </div>
        </section>
      @endif

      @if ($page === 'anggota')
        <section class="panel"><div class="panel-head"><p>Data anggota user dan petugas.</p></div><div class="table-wrap"><table><thead><tr><th>Nama</th><th>Role</th><th>Username</th><th>Email</th><th>Alamat</th><th>Daftar</th><th>Aksi</th></tr></thead><tbody>@forelse($users as $u)<tr><td>{{ $u->name }}</td><td><span class="badge">{{ $u->role === 'petugas' ? 'Petugas' : 'User' }}</span></td><td>{{ $u->username }}</td><td>{{ $u->email }}</td><td>{{ $u->address ?? '-' }}</td><td>{{ $u->created_at?->format('d M Y') ?? '-' }}</td><td><form method="POST" action="{{ route('admin.anggota.destroy', $u) }}">@csrf @method('DELETE')<button class="btn-small danger" type="submit">Hapus</button></form></td></tr>@empty<tr><td colspan="7">Belum ada data.</td></tr>@endforelse</tbody></table></div></section>
      @endif

      @if ($page === 'pengguna')
        <section class="panel"><div class="panel-head"><p>Data akun user dan petugas.</p></div><div class="table-wrap"><table><thead><tr><th>Nama</th><th>Role</th><th>Username</th><th>Email</th><th>Alamat</th><th>Status</th><th>Daftar</th></tr></thead><tbody>@forelse($users as $u)<tr><td>{{ $u->name }}</td><td><span class="badge">{{ $u->role === 'petugas' ? 'Petugas' : 'User' }}</span></td><td>{{ $u->username }}</td><td>{{ $u->email }}</td><td>{{ $u->address ?? '-' }}</td><td><span class="badge">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td><td>{{ $u->created_at?->format('d M Y') ?? '-' }}</td></tr>@empty<tr><td colspan="7">Belum ada data.</td></tr>@endforelse</tbody></table></div></section>
      @endif

      @if ($page === 'peminjaman')
        @php $labels=['pending'=>'Menunggu','approved'=>'Disetujui','borrowed'=>'Dipinjam','returned'=>'Kembali','late'=>'Terlambat','rejected'=>'Ditolak','cancelled'=>'Dibatalkan']; @endphp
        <section class="panel"><div class="panel-head"><p>Data peminjaman user.</p></div><div class="table-wrap"><table><thead><tr><th>Kode</th><th>User</th><th>Buku</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead><tbody>@forelse($loans as $loan)<tr><td>{{ $loan->loan_code }}</td><td>{{ $loan->user?->name ?? '-' }}</td><td>{{ $loan->book?->title ?? '-' }}</td><td>{{ $loan->created_at?->format('d M Y') ?? '-' }}</td><td><span class="badge {{ $loan->status }}">{{ $labels[$loan->status] ?? $loan->status }}</span></td><td><div class="actions"><a class="btn-small ghost" href="{{ route('peminjaman.bukti', $loan) }}">Bukti</a>@if($loan->status==='pending')<form method="POST" action="{{ route('admin.peminjaman.setujui', $loan) }}">@csrf @method('PATCH')<button class="btn-small" type="submit">Setujui</button></form><form method="POST" action="{{ route('admin.peminjaman.tolak', $loan) }}">@csrf @method('PATCH')<button class="btn-small danger" type="submit">Tolak</button></form>@endif<form method="POST" action="{{ route('admin.peminjaman.destroy', $loan) }}">@csrf @method('DELETE')<button class="btn-small danger" type="submit">Hapus</button></form></div></td></tr>@empty<tr><td colspan="6">Belum ada data.</td></tr>@endforelse</tbody></table></div></section>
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

      @if ($page === 'ulasan')
        <section class="panel"><div class="panel-head"><p>Data ulasan user.</p></div><div class="table-wrap"><table><thead><tr><th>User</th><th>Buku</th><th>Rating</th><th>Ulasan</th><th>Tanggal</th><th>Aksi</th></tr></thead><tbody>@forelse($reviews as $r)<tr><td>{{ $r->user?->name ?? '-' }}</td><td>{{ $r->book?->title ?? '-' }}</td><td>{{ $r->rating }}/5</td><td>{{ $r->review }}</td><td>{{ $r->created_at?->format('d M Y') ?? '-' }}</td><td><form method="POST" action="{{ route('admin.ulasan.destroy', $r) }}">@csrf @method('DELETE')<button class="btn-small danger" type="submit">Hapus</button></form></td></tr>@empty<tr><td colspan="6">Belum ada data.</td></tr>@endforelse</tbody></table></div></section>
      @endif
    </section>
  </main>
</body>
</html>
