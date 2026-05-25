<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Perpustakaan Digital</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Lora:ital,wght@0,400;0,500;1,400&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    html {
      scroll-behavior: smooth;
    }

    :root {
      --cream: #f0d9bf;
      --warm-brown: #8b5e3c;
      --dark-brown: #3d2b1f;
      --accent-orange: #c97d3a;
      --light-cream: #f5e6d0;
      --text-dark: #2c1a0e;
      --text-muted: #7a5c44;
      --footer-bg: #2c1a0e;
      --white: #ffffff;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: 'Nunito', sans-serif;
      background-color: var(--light-cream);
      color: var(--text-dark);
    }

    /* ===== NAVBAR ===== */
    nav {
      background: var(--light-cream);
      padding: 12px 40px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: 0 2px 12px rgba(61,43,31,0.08);
    }

    .nav-logo {
      display: flex;
      align-items: center;
      gap: 9px;
    }

    .logo-icon {
      width: 40px;
      height: 40px;
      background: var(--warm-brown);
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .logo-icon svg { width: 20px; height: 20px; fill: white; }

    .nav-logo span {
      font-family: 'Playfair Display', serif;
      font-size: 0.95rem;
      font-weight: 700;
      color: var(--dark-brown);
      line-height: 1.2;
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 16px;
      list-style: none;
      margin: 0 0 0 auto;
      padding: 0;
    }

    .nav-links a {
      display: inline-flex;
      align-items: center;
      text-decoration: none;
      color: var(--text-dark);
      font-size: 0.87rem;
      font-weight: 600;
      line-height: 1;
      transition: color 0.2s;
    }

    .nav-links a:hover { color: var(--accent-orange); }

    .nav-auth {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-left: 12px;
    }

    .nav-login {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: var(--accent-orange);
      color: white;
      border: none;
      padding: 8px 22px;
      border-radius: 30px;
      font-family: 'Nunito', sans-serif;
      font-weight: 700;
      font-size: 0.85rem;
      cursor: pointer;
      transition: background 0.2s, transform 0.15s;
    }

    .nav-login:hover { background: var(--warm-brown); transform: translateY(-1px); }

    .nav-login.secondary {
      background: transparent;
      color: var(--dark-brown);
      border: 1px solid rgba(61, 43, 31, 0.2);
    }

    .nav-login.secondary:hover {
      background: rgba(61, 43, 31, 0.08);
      color: var(--dark-brown);
    }

    /* ===== HERO ===== */
    .hero {
      position: relative;
      height: 330px;
      overflow: hidden;
      display: flex;
      align-items: center;
      padding: 0 60px;
    }

    .hero-bg {
      position: absolute;
      inset: 0;
      background: url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=1200&q=80') center/cover no-repeat;
      filter: brightness(0.38) saturate(0.7);
    }

    .hero-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(135deg, rgba(50,30,15,0.8) 0%, rgba(120,75,40,0.4) 100%);
    }

    .hero-content {
      position: relative;
      z-index: 2;
      max-width: 420px;
      animation: fadeSlideUp 0.8s ease both;
    }

    .hero-content h1 {
      font-family: 'Playfair Display', serif;
      font-size: 2rem;
      font-weight: 900;
      color: white;
      line-height: 1.25;
      margin-bottom: 12px;
      text-transform: uppercase;
    }

    .hero-content p {
      font-family: 'Lora', serif;
      font-size: 0.95rem;
      color: rgba(255,255,255,0.85);
      margin-bottom: 26px;
      line-height: 1.65;
    }

    .btn-hero {
      display: inline-block;
      background: var(--accent-orange);
      color: white;
      padding: 10px 28px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 700;
      font-size: 0.88rem;
      transition: background 0.2s, transform 0.15s;
    }

    .btn-hero:hover { background: #a8621e; transform: translateY(-2px); }

    /* ===== TENTANG ===== */
    .tentang {
      background: var(--cream);
      padding: 56px 60px;
      display: flex;
      align-items: center;
      gap: 60px;
    }

    .tentang-text { flex: 1; }

    .section-label {
      font-family: 'Nunito', sans-serif;
      font-size: 0.72rem;
      font-weight: 800;
      letter-spacing: 2.5px;
      text-transform: uppercase;
      color: var(--text-dark);
      margin-bottom: 16px;
      padding-bottom: 8px;
      border-bottom: 2px solid var(--accent-orange);
      display: inline-block;
    }

    .tentang-text p {
      font-family: 'Lora', serif;
      font-size: 0.91rem;
      color: var(--text-muted);
      line-height: 1.85;
      margin-bottom: 14px;
    }

    .tentang-image {
      flex-shrink: 0;
      width: 190px;
    }

    .tentang-image img {
      width: 100%;
      object-fit: contain;
      filter: drop-shadow(0 6px 18px rgba(139,94,60,0.3));
    }

    /* ===== KOLEKSI BUKU ===== */
    .koleksi {
      background: var(--light-cream);
      padding: 56px 60px;
    }

    .koleksi-header {
      margin-bottom: 28px;
    }

    .koleksi-header .section-label {
      font-size: 0.85rem;
      font-weight: 800;
      letter-spacing: 1.5px;
      border-bottom: none;
      color: var(--dark-brown);
      padding-bottom: 0;
    }

    /* Filter tabs */
    .filter-tabs {
      display: flex;
      gap: 12px;
      margin-bottom: 32px;
      flex-wrap: wrap;
    }

    .filter-tab {
      background: var(--accent-orange);
      color: white;
      border: none;
      padding: 8px 22px;
      border-radius: 24px;
      font-family: 'Nunito', sans-serif;
      font-size: 0.82rem;
      font-weight: 700;
      cursor: pointer;
      transition: background 0.2s, transform 0.15s;
    }

    .filter-tab:hover,
    .filter-tab.active {
      background: var(--warm-brown);
      transform: translateY(-1px);
    }

    /* Books Grid */
    .books-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
      align-items: stretch;
    }

    .book-card {
      background: white;
      border-radius: 12px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      height: 100%;
      box-shadow: 0 3px 16px rgba(61,43,31,0.10);
      transition: transform 0.25s, box-shadow 0.25s;
      cursor: pointer;
    }

    .book-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 32px rgba(61,43,31,0.16);
    }

    .book-cover {
      width: 100%;
      height: 230px;
      object-fit: contain;
      display: block;
      background: linear-gradient(180deg, #fff8f0 0%, #f7ecdf 100%);
      padding: 18px 18px 10px;
    }

    .book-info {
      padding: 14px 16px;
      text-align: center;
      display: flex;
      flex: 1;
      flex-direction: column;
      align-items: center;
    }

    .book-title {
      font-family: 'Playfair Display', serif;
      font-size: 0.82rem;
      font-weight: 700;
      color: var(--dark-brown);
      margin-bottom: 4px;
      line-height: 1.35;
      min-height: 44px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .book-author {
      font-size: 0.73rem;
      color: var(--text-muted);
      margin-bottom: 12px;
      min-height: 34px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .btn-pinjam {
      background: var(--accent-orange);
      color: white;
      border: none;
      padding: 7px 24px;
      border-radius: 20px;
      display: inline-block;
      font-family: 'Nunito', sans-serif;
      font-size: 0.78rem;
      font-weight: 700;
      cursor: pointer;
      text-decoration: none;
      margin-top: auto;
      transition: background 0.2s;
    }

    .btn-pinjam:hover { background: var(--warm-brown); }

    /* ===== FOOTER ===== */
    footer { 
      background: var(--footer-bg);
      color: rgba(255,255,255,0.78);
      padding: 28px 60px;
      font-size: 0.82rem;
      line-height: 2;
    }

    .footer-inner {
      display: flex;
      flex-direction: column;
      gap: 2px;
      scroll-margin-top: 90px;
    }

    .footer-item {
      display: flex;
      align-items: flex-start;
      gap: 10px;
    }

    .footer-item svg {
      width: 14px;
      height: 14px;
      fill: var(--accent-orange);
      margin-top: 3px;
      flex-shrink: 0;
    }

    footer a { color: rgba(255,255,255,0.78); text-decoration: none; }
    footer a:hover { color: var(--accent-orange); }

    /* ===== ANIMATIONS ===== */
    @keyframes fadeSlideUp {
      from { opacity: 0; transform: translateY(28px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
      nav { padding: 12px 20px; }
      .nav-links { display: none; }
      .nav-auth { flex-direction: column; align-items: stretch; gap: 8px; }
      .hero { padding: 0 24px; height: 280px; }
      .hero-content h1 { font-size: 1.5rem; }
      .tentang { flex-direction: column; padding: 36px 24px; gap: 28px; }
      .tentang-image { width: 140px; }
      .koleksi { padding: 36px 24px; }
      .books-grid { grid-template-columns: repeat(2, 1fr); }
      .book-cover { height: 190px; }
      footer { padding: 24px 24px; }
    }

    .logo-icon img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      display: block;
    }

    .nav-logo {
      display: flex;
      align-items: center;
      gap: 10px;
    }
  </style>
</head>
<body>

  <!-- NAVBAR -->
  <nav>
    <div class="nav-logo">
      <div class="logo-icon">
        <img src="{{ asset('asset/logobuku.remove.png')}}" alt="logo">     
      </div>
      <span>Libra<br>Tech</span>
    </div>

    <ul class="nav-links">
      <li><a href="{{ route('home') }}">Beranda</a></li>
      <li><a href="#tentang">Tentang</a></li>
      <li><a href="#kontak">Kontak</a></li>
    </ul>

    <div class="nav-auth">
      <a href="{{ route('login') }}" class="nav-login">Login</a>
      <a href="{{ route('register') }}" class="nav-login secondary">Daftar</a>
    </div>
  </nav>

  <!-- HERO -->
  <section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <h1>Selamat Datang<br>Di Perpustakaan Kami</h1>
      <p>Temukan buku terbaik untuk menambah wawasanmu.</p>
      <a href="#koleksi" class="btn-hero">Lihat Koleksi</a>
    </div>
  </section>

  <!-- TENTANG -->
  <section class="tentang" id="tentang">
    <div class="tentang-text">
      <div class="section-label">Tentang</div>
      <p>
        Perpustakaan Digital adalah platform penyedia informasi dan literasi yang bertujuan untuk memudahkan masyarakat dalam mengakses berbagai sumber pengetahuan secara cepat, mudah dan efisien.
      </p>
      <p>
        Kami percaya bahwa membaca adalah jendela dunia. Oleh karena itu, kami berkomitmen untuk mendukung peningkatan minat baca serta kualitas pendidikan melalui perpustakaan yang modern dan berbasis teknologi.
      </p>
    </div>
    <div class="tentang-image">
      <img src="{{ asset('asset/ruangbc.jpg')}}" alt="RUANGBC" />
    </div>
  </section>

  <!-- KOLEKSI BUKU -->
  <section class="koleksi" id="koleksi">
    <div class="koleksi-header">
      <div class="section-label">Koleksi Buku</div>
    </div>

    <!-- Filter Tabs -->
    <div class="filter-tabs">
      <button class="filter-tab active" onclick="filterBooks('novel', this)">Buku Novel</button>
      <button class="filter-tab" onclick="filterBooks('pelajaran', this)">Buku Pelajaran</button>
      <button class="filter-tab" onclick="filterBooks('cerita', this)">Buku Cerita</button>
    </div>

    <!-- Books Grid -->
    <div class="books-grid" id="booksGrid">

      <!-- Novel 1 -->
      <div class="book-card" data-category="novel">
        <img class="book-cover"
          src="{{ asset('asset/novelyangkatanyacemara.remove.png')}}"
          alt="Yang Katanya Cemara"/>
        <div class="book-info">
          <div class="book-title">Yang Katanya Cemara</div>
          <div class="book-author">Vania Winola</div>
          <a class="btn-pinjam" href="{{ route('pinjam', ['code' => 'BK-NOV-001']) }}">Pinjam</a>
        </div>
      </div>

      <!-- Pelajaran 1 -->
      <div class="book-card" data-category="pelajaran">
        <img class="book-cover"
          src="{{ asset('asset/bukuingrris.remove.png')}}"
          alt="Bahasa Indonesia"/>
        <div class="book-info">
          <div class="book-title">Bahasa Inggris</div>
          <div class="book-author">Erlangga</div>
          <a class="btn-pinjam" href="{{ route('pinjam', ['code' => 'BK-PEL-001']) }}">Pinjam</a>
        </div>
      </div>

      <!-- Cerita 1 -->
      <div class="book-card" data-category="cerita">
        <img class="book-cover"
          src="{{ asset('asset/bukuceritakancil.remove.png')}}"
          alt="Si Kancil dan Harimau"/>
        <div class="book-info">
          <div class="book-title">Si Kancil dan Harimau</div>
          <div class="book-author">Cerita Rakyat</div>
          <a class="btn-pinjam" href="{{ route('pinjam', ['code' => 'BK-CER-001']) }}">Pinjam</a>
        </div>
      </div>

      <!-- Novel 2 -->
      <div class="book-card" data-category="novel">
        <img class="book-cover"
          src="{{ asset('asset/novel5.remove.png')}}"
          alt="Berani Tidak Disukai"/>
        <div class="book-info">
          <div class="book-title">Berani Tidak Disukai</div>
          <div class="book-author">Ichiro Kishimi & Fumitake Koga</div>
          <a class="btn-pinjam" href="{{ route('pinjam', ['code' => 'BK-NOV-002']) }}">Pinjam</a>
        </div>
      </div>

      <!-- Pelajaran 2 -->
      <div class="book-card" data-category="pelajaran">
        <img class="book-cover"
          src="{{ asset('asset/bukupelajaran2.remove.png')}}"
          alt="Pendidikan Pancasila"/>
        <div class="book-info">
          <div class="book-title">Pendidikan Pancasila</div>
          <div class="book-author">Erlangga</div>
          <a class="btn-pinjam" href="{{ route('pinjam', ['code' => 'BK-PEL-002']) }}">Pinjam</a>
        </div>
      </div>

      <!-- Cerita 2 -->
      <div class="book-card" data-category="cerita">
        <img class="book-cover"
          src="{{ asset('asset/bukuceritadanautoba.remove.png')}}"
          alt="Asal Mula Danau Toba"/>
        <div class="book-info">
          <div class="book-title">Asal Mula Danau Toba</div>
          <div class="book-author">Legenda Nusantara</div>
          <a class="btn-pinjam" href="{{ route('pinjam', ['code' => 'BK-CER-002']) }}">Pinjam</a>
        </div>
      </div>

    </div>
  </section>

  <!-- FOOTER -->
  <footer>
    <div class="footer-inner" id="kontak">
      <div class="footer-item">
        <svg viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
        <span>Email: <a href="mailto:LibraTech@perpustakaan.com">LibraTech@perpustakaan.com</a></span>
      </div>
      <div class="footer-item">
        <svg viewBox="0 0 24 24"><path d="M6.6 10.8c1.4 2.8 3.8 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1-9.4 0-17-7.6-17-17 0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1L6.6 10.8z"/></svg>
        <span>Telepon: 0882942868648</span>
      </div>
      <div class="footer-item">
        <svg viewBox="0 0 24 24"><path d="M12 2C8.1 2 5 5.1 5 9c0 5.2 7 13 7 13s7-7.8 7-13c0-3.9-3.1-7-7-7zm0 9.5c-1.4 0-2.5-1.1-2.5-2.5S10.6 6.5 12 6.5s2.5 1.1 2.5 2.5S13.4 11.5 12 11.5z"/></svg>
        <span>Jl. Raya Tajur No.1, Bogor Utara<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Kota Bogor, Jawa Barat 16153</span>
      </div>
    </div>
  </footer>

  <script>
    function filterBooks(category, btn) {
      // Update active tab
      document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
      btn.classList.add('active');

      // Show/hide cards with animation
      document.querySelectorAll('.book-card').forEach(card => {
        if (category === 'all' || card.dataset.category === category) {
          card.style.display = 'flex';
          card.style.animation = 'fadeSlideUp 0.35s ease both';
        } else {
          card.style.display = 'none';
        }
      });
    }
  </script>

</body>
</html>
