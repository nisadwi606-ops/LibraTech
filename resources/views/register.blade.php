<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Register</title>

<style>
* { box-sizing: border-box; margin: 0; padding: 0; }

body {
  font-family: 'Segoe UI', sans-serif;
  background: #f0ede8;
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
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
  display: flex;
  align-items: center;
  justify-content: center;
}

.card-right {
  flex: 1;
  padding: 32px 24px;
}

.card-right h2 {
  text-align: center;
  margin-bottom: 20px;
}

.field {
  display: flex;
  align-items: center;
  gap: 8px;
  border-bottom: 1px solid #ddd;
  padding: 8px 0;
  margin-bottom: 12px;
}

.field svg {
  width: 16px;
  height: 16px;
  opacity: 0.6;
}

/* KHUSUS ALAMAT */
.field.alamat {
  align-items: flex-start;
}

.field.alamat svg {
  margin-top: 4px;
}

.field input,
.field select {
  border: none;
  outline: none;
  width: 100%;
  font-size: 13px;
  background: transparent;
  font-family: inherit;
}

.field select {
  color: #333;
}

.field select:invalid {
  color: #999;
}

.btn {
  width: 100%;
  padding: 10px;
  border-radius: 20px;
  border: none;
  background: #C9996A;
  color: white;
  cursor: pointer;
  margin-top: 16px;
}

.btn:hover { background: #b8865a; }

.link-text {
  text-align: center;
  font-size: 12px;
  margin-top: 10px;
}

.alert {
  border-radius: 10px;
  padding: 10px 12px;
  font-size: 12px;
  margin-bottom: 14px;
}

.alert-danger {
  background: #fde8e8;
  color: #9b1c1c;
  border: 1px solid #f5c2c7;
}
</style>
</head>

<body>

<div class="card">
  <div class="card-left">
    <img src="asset/logOlogin.remove.png" width="50px">
  </div>

  <div class="card-right">
    <h2>Register</h2>
    <form method="POST" action="{{ route('register.submit') }}">
      @csrf
      @if ($errors->any())
        <div class="alert alert-danger">
          {{ $errors->first() }}
        </div>
      @endif

    <!-- Nama -->
    <div class="field">
      <svg viewBox="0 0 24 24" fill="none" stroke="#333" stroke-width="2">
        <circle cx="12" cy="7" r="4"/>
        <path d="M5.5 21a6.5 6.5 0 0 1 13 0"/>
      </svg>
      <input type="text" name="name" placeholder="Nama Lengkap" value="{{ old('name') }}" required>
    </div>

    <!-- Username -->
    <div class="field">
      <svg viewBox="0 0 24 24" fill="none" stroke="#333" stroke-width="2">
        <circle cx="12" cy="7" r="4"/>
        <path d="M5.5 21a6.5 6.5 0 0 1 13 0"/>
      </svg>
      <input type="text" name="username" placeholder="Username" value="{{ old('username') }}" required>
    </div>

    <!-- Email -->
    <div class="field">
      <svg viewBox="0 0 24 24" fill="none" stroke="#333" stroke-width="2">
        <rect x="2" y="5" width="20" height="14" rx="2"/>
        <path d="M2 7l10 6 10-6"/>
      </svg>
      <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
    </div>

    <!-- Password -->
    <div class="field">
      <svg viewBox="0 0 24 24" fill="none" stroke="#333" stroke-width="2">
        <rect x="3" y="11" width="18" height="10" rx="2"/>
        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
      </svg>
      <input type="password" name="password" placeholder="Password" required>
    </div>

    
    

  
    <!-- Alamat -->
<div class="field alamat">
  <svg viewBox="0 0 24 24" fill="none" stroke="#333" stroke-width="2">
    <path d="M21 10c0 6-9 11-9 11S3 16 3 10a9 9 0 1 1 18 0z"/>
    <circle cx="12" cy="10" r="3"/>
  </svg>
  <select name="address" required>
    <option value="" selected disabled>Pilih Kecamatan di Kabupaten Bogor</option>
    <optgroup label="Kabupaten Bogor">
      <option value="Kabupaten Bogor - Babakan Madang" @selected(old('address') === 'Kabupaten Bogor - Babakan Madang')>Babakan Madang</option>
      <option value="Kabupaten Bogor - Bojonggede" @selected(old('address') === 'Kabupaten Bogor - Bojonggede')>Bojonggede</option>
      <option value="Kabupaten Bogor - Caringin" @selected(old('address') === 'Kabupaten Bogor - Caringin')>Caringin</option>
      <option value="Kabupaten Bogor - Cariu" @selected(old('address') === 'Kabupaten Bogor - Cariu')>Cariu</option>
      <option value="Kabupaten Bogor - Ciampea" @selected(old('address') === 'Kabupaten Bogor - Ciampea')>Ciampea</option>
      <option value="Kabupaten Bogor - Ciawi" @selected(old('address') === 'Kabupaten Bogor - Ciawi')>Ciawi</option>
      <option value="Kabupaten Bogor - Cibinong" @selected(old('address') === 'Kabupaten Bogor - Cibinong')>Cibinong</option>
      <option value="Kabupaten Bogor - Cibungbulang" @selected(old('address') === 'Kabupaten Bogor - Cibungbulang')>Cibungbulang</option>
      <option value="Kabupaten Bogor - Cigombong" @selected(old('address') === 'Kabupaten Bogor - Cigombong')>Cigombong</option>
      <option value="Kabupaten Bogor - Cigudeg" @selected(old('address') === 'Kabupaten Bogor - Cigudeg')>Cigudeg</option>
      <option value="Kabupaten Bogor - Cijeruk" @selected(old('address') === 'Kabupaten Bogor - Cijeruk')>Cijeruk</option>
      <option value="Kabupaten Bogor - Cileungsi" @selected(old('address') === 'Kabupaten Bogor - Cileungsi')>Cileungsi</option>
      <option value="Kabupaten Bogor - Ciomas" @selected(old('address') === 'Kabupaten Bogor - Ciomas')>Ciomas</option>
      <option value="Kabupaten Bogor - Cisarua" @selected(old('address') === 'Kabupaten Bogor - Cisarua')>Cisarua</option>
      <option value="Kabupaten Bogor - Ciseeng" @selected(old('address') === 'Kabupaten Bogor - Ciseeng')>Ciseeng</option>
      <option value="Kabupaten Bogor - Citeureup" @selected(old('address') === 'Kabupaten Bogor - Citeureup')>Citeureup</option>
      <option value="Kabupaten Bogor - Dramaga" @selected(old('address') === 'Kabupaten Bogor - Dramaga')>Dramaga</option>
      <option value="Kabupaten Bogor - Gunung Putri" @selected(old('address') === 'Kabupaten Bogor - Gunung Putri')>Gunung Putri</option>
      <option value="Kabupaten Bogor - Gunung Sindur" @selected(old('address') === 'Kabupaten Bogor - Gunung Sindur')>Gunung Sindur</option>
      <option value="Kabupaten Bogor - Jasinga" @selected(old('address') === 'Kabupaten Bogor - Jasinga')>Jasinga</option>
      <option value="Kabupaten Bogor - Jonggol" @selected(old('address') === 'Kabupaten Bogor - Jonggol')>Jonggol</option>
      <option value="Kabupaten Bogor - Klapanunggal" @selected(old('address') === 'Kabupaten Bogor - Klapanunggal')>Klapanunggal</option>
      <option value="Kabupaten Bogor - Kemang" @selected(old('address') === 'Kabupaten Bogor - Kemang')>Kemang</option>
      <option value="Kabupaten Bogor - Leuwiliang" @selected(old('address') === 'Kabupaten Bogor - Leuwiliang')>Leuwiliang</option>
      <option value="Kabupaten Bogor - Leuwisadeng" @selected(old('address') === 'Kabupaten Bogor - Leuwisadeng')>Leuwisadeng</option>
      <option value="Kabupaten Bogor - Megamendung" @selected(old('address') === 'Kabupaten Bogor - Megamendung')>Megamendung</option>
      <option value="Kabupaten Bogor - Nanggung" @selected(old('address') === 'Kabupaten Bogor - Nanggung')>Nanggung</option>
      <option value="Kabupaten Bogor - Pamijahan" @selected(old('address') === 'Kabupaten Bogor - Pamijahan')>Pamijahan</option>
      <option value="Kabupaten Bogor - Parung" @selected(old('address') === 'Kabupaten Bogor - Parung')>Parung</option>
      <option value="Kabupaten Bogor - Parung Panjang" @selected(old('address') === 'Kabupaten Bogor - Parung Panjang')>Parung Panjang</option>
      <option value="Kabupaten Bogor - Ranca Bungur" @selected(old('address') === 'Kabupaten Bogor - Ranca Bungur')>Ranca Bungur</option>
      <option value="Kabupaten Bogor - Rumpin" @selected(old('address') === 'Kabupaten Bogor - Rumpin')>Rumpin</option>
      <option value="Kabupaten Bogor - Sukajaya" @selected(old('address') === 'Kabupaten Bogor - Sukajaya')>Sukajaya</option>
      <option value="Kabupaten Bogor - Sukamakmur" @selected(old('address') === 'Kabupaten Bogor - Sukamakmur')>Sukamakmur</option>
      <option value="Kabupaten Bogor - Sukaraja" @selected(old('address') === 'Kabupaten Bogor - Sukaraja')>Sukaraja</option>
      <option value="Kabupaten Bogor - Tajurhalang" @selected(old('address') === 'Kabupaten Bogor - Tajurhalang')>Tajurhalang</option>
      <option value="Kabupaten Bogor - Tamansari" @selected(old('address') === 'Kabupaten Bogor - Tamansari')>Tamansari</option>
      <option value="Kabupaten Bogor - Tanjungsari" @selected(old('address') === 'Kabupaten Bogor - Tanjungsari')>Tanjungsari</option>
      <option value="Kabupaten Bogor - Tenjo" @selected(old('address') === 'Kabupaten Bogor - Tenjo')>Tenjo</option>
      <option value="Kabupaten Bogor - Tenjolaya" @selected(old('address') === 'Kabupaten Bogor - Tenjolaya')>Tenjolaya</option>
    </optgroup>
  </select>
</div>

    <button class="btn" type="submit">Register</button>

    <p class="link-text">Sudah punya akun? <a href="{{ route('login.user') }}">Login User</a></p>
    </form>

  </div>
</div>

</body>
</html>
