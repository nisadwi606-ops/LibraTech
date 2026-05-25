<?php

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\PersonalCollection;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

if (! function_exists('libratech_book_images')) {
    function libratech_book_images(): array
    {
        return [
            'BK-NOV-001' => 'asset/novelyangkatanyacemara.remove.png',
            'BK-PEL-001' => 'asset/bukuingrris.remove.png',
            'BK-CER-001' => 'asset/bukuceritakancil.remove.png',
            'BK-NOV-002' => 'asset/novel5.remove.png',
            'BK-PEL-002' => 'asset/bukupelajaran2.remove.png',
            'BK-CER-002' => 'asset/bukuceritadanautoba.remove.png',
        ];
    }
}

Route::get('/', fn () => redirect()->route('home'));
Route::view('/home', 'landingpage')->name('home');

Route::redirect('/login', '/login/user')->name('login');
Route::view('/login/user', 'loginuser')->name('login.user');
Route::post('/login/user', function (Request $request) {
    $credentials = $request->validate([
        'username' => ['required', 'string'],
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    $user = User::query()
        ->where('username', $credentials['username'])
        ->where('email', $credentials['email'])
        ->where('role', 'user')
        ->first();

    if (! $user || ! Hash::check($credentials['password'], $user->password)) {
        return back()
            ->withErrors(['login' => 'Username, email, atau password tidak cocok.'])
            ->withInput($request->except('password'));
    }

    $request->session()->put('logged_in_user', [
        'id' => $user->id,
        'name' => $user->name,
        'username' => $user->username,
        'email' => $user->email,
        'address' => $user->address,
    ]);

    if ($request->session()->has('pending_book_code')) {
        $bookCode = $request->session()->pull('pending_book_code');

        return redirect()->route('pinjam', ['code' => $bookCode]);
    }

    return redirect()->route('dashboarduser');
})->name('login.user.submit');
Route::view('/login/admin', 'loginadmin')->name('login.admin');
Route::post('/login/admin', function (Request $request) {
    $credentials = $request->validate([
        'username' => ['required', 'string'],
        'password' => ['required', 'string'],
    ]);

    $admin = User::query()
        ->where('username', $credentials['username'])
        ->where('role', 'admin')
        ->first();

    if (
        ! $admin ||
        ! Hash::check($credentials['password'], $admin->password)
    ) {
        return back()
            ->withErrors(['login' => 'Username admin, email, atau password tidak cocok.'])
            ->withInput($request->except('password'));
    }

    $admin->forceFill([
        'last_login_at' => now(),
    ])->save();

    $request->session()->put('logged_in_admin', [
        'id' => $admin->id,
        'name' => $admin->name,
        'username' => $admin->username,
        'email' => $admin->email,
        'address' => $admin->address,
    ]);

    return redirect()->route('dashboardadmin');
})->name('login.admin.submit');
Route::view('/login/petugas', 'loginpetugas')->name('login.petugas');
Route::post('/login/petugas', function (Request $request) {
    $credentials = $request->validate([
        'username' => ['required', 'string'],
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    $petugas = User::query()
        ->where('username', $credentials['username'])
        ->where('email', $credentials['email'])
        ->where('role', 'petugas')
        ->first();

    $validPassword = false;
    if ($petugas) {
        $validPassword = Hash::check($credentials['password'], $petugas->password);

        // Backward compatibility for legacy plaintext passwords.
        if (! $validPassword && hash_equals((string) $petugas->password, (string) $credentials['password'])) {
            $petugas->forceFill([
                'password' => $credentials['password'],
            ])->save();
            $validPassword = true;
        }
    }

    if (! $petugas || ! $validPassword) {
        return back()
            ->withErrors(['login' => 'Username, email, atau password petugas tidak cocok.'])
            ->withInput($request->except('password'));
    }

    $petugas->forceFill([
        'last_login_at' => now(),
    ])->save();

    $request->session()->put('logged_in_petugas', [
        'id' => $petugas->id,
        'name' => $petugas->name,
        'username' => $petugas->username,
        'email' => $petugas->email,
        'address' => $petugas->address,
    ]);

    return redirect()->route('dashboardpetugas');
})->name('login.petugas.submit');
Route::get('/dashboarduser', function (Request $request) {
    $user = $request->session()->get('logged_in_user');

    if (! $user) {
        return redirect()
            ->route('login.user')
            ->withErrors(['login' => 'Silakan login dulu untuk melihat dashboard user.']);
    }

    $bookImages = libratech_book_images();
    $savedBookIds = PersonalCollection::query()
        ->where('user_id', $user['id'])
        ->pluck('book_id')
        ->all();

    $books = Book::query()
        ->with('category')
        ->where('is_active', true)
        ->orderBy('title')
        ->get()
        ->map(function (Book $book) use ($bookImages, $savedBookIds) {
            return [
                'code' => $book->code,
                'title' => $book->title,
                'author' => $book->author,
                'category' => $book->category?->name ?? 'Umum',
                'image' => $bookImages[$book->code] ?? $book->cover_image ?? 'asset/logobuku.remove.png',
                'stock' => $book->available_stock,
                'is_saved' => in_array($book->id, $savedBookIds, true),
            ];
        });

    $loanHistory = Loan::query()
        ->with(['book.category'])
        ->where('user_id', $user['id'])
        ->latest()
        ->get()
        ->map(function (Loan $loan) use ($bookImages) {
            $loan->display_image = $bookImages[$loan->book?->code] ?? 'asset/logobuku.remove.png';

            return $loan;
        });

    return view('dashboarduser', [
        'user' => $user,
        'books' => $books,
        'loanHistory' => $loanHistory,
        'activeLoansCount' => $loanHistory->whereIn('status', ['borrowed', 'approved', 'pending'])->count(),
        'savedBooksCount' => count($savedBookIds),
    ]);
})->name('dashboarduser');
Route::get('/dashboardadmin', function (Request $request) {
    $admin = $request->session()->get('logged_in_admin');

    if (! $admin) {
        return redirect()
            ->route('login.admin')
            ->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    $loans = Loan::query()
        ->with(['user', 'book.category', 'processor'])
        ->latest()
        ->take(20)
        ->get();

    return view('dashboardadmin', [
        'admin' => $admin,
        'loans' => $loans,
        'usersCount' => User::where('role', 'user')->count(),
        'booksCount' => Book::count(),
        'pendingLoansCount' => Loan::where('status', 'pending')->count(),
    ]);
})->name('dashboardadmin');

Route::match(['get', 'post'], '/logout/admin', function (Request $request) {
    $request->session()->forget('logged_in_admin');
    $request->session()->regenerateToken();

    return redirect()
        ->route('login.admin')
        ->with('success', 'Admin berhasil keluar dari dashboard.');
})->name('logout.admin');

Route::get('/admin/anggota', function (Request $request) {
    $admin = $request->session()->get('logged_in_admin');
    if (! $admin) {
        return redirect()->route('login.admin')->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    return view('adminpanel', [
        'admin' => $admin,
        'page' => 'anggota',
        'title' => 'Kelola Anggota',
        'users' => User::whereIn('role', ['user', 'petugas'])->latest()->get(),
    ]);
})->name('admin.anggota');

Route::get('/admin/pengguna', function (Request $request) {
    $admin = $request->session()->get('logged_in_admin');
    if (! $admin) {
        return redirect()->route('login.admin')->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    return view('adminpanel', [
        'admin' => $admin,
        'page' => 'pengguna',
        'title' => 'Data Pengguna',
        'users' => User::whereIn('role', ['user', 'petugas'])->latest()->get(),
    ]);
})->name('admin.pengguna');

Route::get('/admin/buku', function (Request $request) {
    $admin = $request->session()->get('logged_in_admin');
    if (! $admin) {
        return redirect()->route('login.admin')->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    return view('adminpanel', [
        'admin' => $admin,
        'page' => 'buku',
        'title' => 'Kelola Buku',
        'books' => Book::with('category')->latest()->get(),
        'categories' => Category::orderBy('name')->get(),
    ]);
})->name('admin.buku');

Route::post('/admin/buku', function (Request $request) {
    $admin = $request->session()->get('logged_in_admin');
    if (! $admin) {
        return redirect()->route('login.admin')->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    $validated = $request->validate([
        'category_id' => ['required', 'exists:categories,id'],
        'code' => ['required', 'string', 'max:100', 'unique:books,code'],
        'title' => ['required', 'string', 'max:255'],
        'author' => ['required', 'string', 'max:255'],
        'stock' => ['required', 'integer', 'min:0'],
    ]);

    Book::create([
        'category_id' => $validated['category_id'],
        'code' => $validated['code'],
        'title' => $validated['title'],
        'author' => $validated['author'],
        'stock' => $validated['stock'],
        'available_stock' => $validated['stock'],
        'is_active' => true,
    ]);

    return redirect()->route('admin.buku')->with('success', 'Buku berhasil ditambahkan.');
})->name('admin.buku.store');

Route::patch('/admin/buku/{book}', function (Request $request, Book $book) {
    $admin = $request->session()->get('logged_in_admin');
    if (! $admin) {
        return redirect()->route('login.admin')->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    $validated = $request->validate([
        'category_id' => ['required', 'exists:categories,id'],
        'code' => ['required', 'string', 'max:100', 'unique:books,code,' . $book->id],
        'title' => ['required', 'string', 'max:255'],
        'author' => ['required', 'string', 'max:255'],
        'stock' => ['required', 'integer', 'min:0'],
        'available_stock' => ['required', 'integer', 'min:0'],
    ]);

    $book->update($validated);

    return redirect()->route('admin.buku')->with('success', 'Buku berhasil diperbarui.');
})->name('admin.buku.update');

Route::delete('/admin/buku/{book}', function (Request $request, Book $book) {
    $admin = $request->session()->get('logged_in_admin');
    if (! $admin) {
        return redirect()->route('login.admin')->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    $book->delete();

    return redirect()->route('admin.buku')->with('success', 'Buku berhasil dihapus.');
})->name('admin.buku.destroy');

Route::get('/admin/peminjaman', function (Request $request) {
    $admin = $request->session()->get('logged_in_admin');
    if (! $admin) {
        return redirect()->route('login.admin')->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    return view('adminpanel', [
        'admin' => $admin,
        'page' => 'peminjaman',
        'title' => 'Peminjaman',
        'loans' => Loan::with(['user', 'book.category', 'processor'])->latest()->get(),
    ]);
})->name('admin.peminjaman');

Route::get('/admin/pengembalian', function (Request $request) {
    $admin = $request->session()->get('logged_in_admin');
    if (! $admin) {
        return redirect()->route('login.admin')->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    return view('adminpanel', [
        'admin' => $admin,
        'page' => 'pengembalian',
        'title' => 'Pengembalian Buku',
        'returns' => Loan::with(['user', 'book.category', 'processor'])
            ->where('status', 'returned')
            ->latest('returned_at')
            ->get(),
    ]);
})->name('admin.pengembalian');

Route::get('/admin/kategori', function (Request $request) {
    $admin = $request->session()->get('logged_in_admin');
    if (! $admin) {
        return redirect()->route('login.admin')->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    return view('adminpanel', [
        'admin' => $admin,
        'page' => 'kategori',
        'title' => 'Kelola Kategori',
        'categories' => Category::withCount('books')->orderBy('name')->get(),
    ]);
})->name('admin.kategori');

Route::post('/admin/kategori', function (Request $request) {
    $admin = $request->session()->get('logged_in_admin');
    if (! $admin) {
        return redirect()->route('login.admin')->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
        'description' => ['nullable', 'string', 'max:1000'],
    ]);

    Category::create([
        'name' => $validated['name'],
        'slug' => Str::slug($validated['name']) . '-' . Str::lower(Str::random(4)),
        'description' => $validated['description'] ?? null,
    ]);

    return redirect()->route('admin.kategori')->with('success', 'Kategori berhasil ditambahkan.');
})->name('admin.kategori.store');

Route::patch('/admin/kategori/{category}', function (Request $request, Category $category) {
    $admin = $request->session()->get('logged_in_admin');
    if (! $admin) {
        return redirect()->route('login.admin')->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255', 'unique:categories,name,' . $category->id],
        'description' => ['nullable', 'string', 'max:1000'],
    ]);

    $category->update([
        'name' => $validated['name'],
        'slug' => Str::slug($validated['name']) . '-' . $category->id,
        'description' => $validated['description'] ?? null,
    ]);

    return redirect()->route('admin.kategori')->with('success', 'Kategori berhasil diperbarui.');
})->name('admin.kategori.update');

Route::delete('/admin/kategori/{category}', function (Request $request, Category $category) {
    $admin = $request->session()->get('logged_in_admin');
    if (! $admin) {
        return redirect()->route('login.admin')->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    if ($category->books()->exists()) {
        return redirect()->route('admin.kategori')->withErrors(['kategori' => 'Kategori tidak bisa dihapus karena masih dipakai buku.']);
    }

    $category->delete();

    return redirect()->route('admin.kategori')->with('success', 'Kategori berhasil dihapus.');
})->name('admin.kategori.destroy');

Route::get('/admin/petugas', function (Request $request) {
    $admin = $request->session()->get('logged_in_admin');
    if (! $admin) {
        return redirect()->route('login.admin')->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    return view('adminpanel', [
        'admin' => $admin,
        'page' => 'petugas',
        'title' => 'Petugas',
        'petugasList' => User::where('role', 'petugas')->latest()->get(),
    ]);
})->name('admin.petugas');

Route::post('/admin/petugas', function (Request $request) {
    $admin = $request->session()->get('logged_in_admin');
    if (! $admin) {
        return redirect()->route('login.admin')->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'username' => ['required', 'string', 'max:255', 'unique:users,username'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'string', 'min:6'],
    ]);

    User::create([
        'name' => $validated['name'],
        'username' => $validated['username'],
        'email' => $validated['email'],
        'password' => $validated['password'],
        'role' => 'petugas',
        'is_active' => true,
    ]);

    return redirect()->route('admin.petugas')->with('success', 'Petugas berhasil ditambahkan.');
})->name('admin.petugas.store');

Route::patch('/admin/petugas/{petugas}', function (Request $request, User $petugas) {
    $admin = $request->session()->get('logged_in_admin');
    if (! $admin) {
        return redirect()->route('login.admin')->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    abort_unless($petugas->role === 'petugas', 404);

    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'username' => ['required', 'string', 'max:255', 'unique:users,username,' . $petugas->id],
        'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $petugas->id],
    ]);

    $petugas->update($validated);

    return redirect()->route('admin.petugas')->with('success', 'Data petugas berhasil diperbarui.');
})->name('admin.petugas.update');

Route::delete('/admin/petugas/{petugas}', function (Request $request, User $petugas) {
    $admin = $request->session()->get('logged_in_admin');
    if (! $admin) {
        return redirect()->route('login.admin')->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    abort_unless($petugas->role === 'petugas', 404);
    $petugas->delete();

    return redirect()->route('admin.petugas')->with('success', 'Petugas berhasil dihapus.');
})->name('admin.petugas.destroy');

Route::get('/admin/profil', function (Request $request) {
    $admin = $request->session()->get('logged_in_admin');
    if (! $admin) {
        return redirect()->route('login.admin')->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    return view('adminpanel', [
        'admin' => $admin,
        'page' => 'profil',
        'title' => 'Profil Admin',
    ]);
})->name('admin.profil');

Route::patch('/admin/profil', function (Request $request) {
    $sessionAdmin = $request->session()->get('logged_in_admin');
    if (! $sessionAdmin) {
        return redirect()->route('login.admin')->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    $admin = User::query()
        ->whereKey($sessionAdmin['id'])
        ->where('role', 'admin')
        ->firstOrFail();

    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'username' => ['required', 'string', 'max:255', 'unique:users,username,' . $admin->id],
        'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $admin->id],
        'address' => ['nullable', 'string', 'max:255'],
    ]);

    $admin->update($validated);

    $request->session()->put('logged_in_admin', [
        'id' => $admin->id,
        'name' => $admin->name,
        'username' => $admin->username,
        'email' => $admin->email,
        'address' => $admin->address,
    ]);

    return redirect()->route('admin.profil')->with('success', 'Profil admin berhasil diperbarui.');
})->name('admin.profil.update');

$buildAdminLaporanPayload = function (array $admin, string $page, string $title, string $laporanTab): array {
    return [
        'admin' => $admin,
        'page' => $page,
        'title' => $title,
        'laporanTab' => $laporanTab,
        'booksCount' => Book::count(),
        'usersCount' => User::where('role', 'user')->count(),
        'petugasCount' => User::where('role', 'petugas')->count(),
        'categoriesCount' => Category::count(),
        'pendingLoansCount' => Loan::where('status', 'pending')->count(),
        'returnedLoansCount' => Loan::where('status', 'returned')->count(),
        'reviewsCount' => Review::count(),
        'reportUsers' => User::where('role', 'user')->latest()->get(),
        'reportCategories' => Category::withCount('books')->orderBy('name')->get(),
        'reportBooks' => Book::with('category')->latest()->get(),
        'reportLoans' => Loan::with(['user', 'book'])->latest()->get(),
        'reportReturns' => Loan::with(['user', 'book'])->where('status', 'returned')->latest('returned_at')->get(),
    ];
};

Route::get('/admin/laporan', function (Request $request) use ($buildAdminLaporanPayload) {
    $admin = $request->session()->get('logged_in_admin');
    if (! $admin) {
        return redirect()->route('login.admin')->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    return view('adminpanel', $buildAdminLaporanPayload($admin, 'laporan.pengguna', 'Laporan Pengguna', 'pengguna'));
})->name('admin.laporan');

Route::get('/admin/laporan/pengguna', function (Request $request) use ($buildAdminLaporanPayload) {
    $admin = $request->session()->get('logged_in_admin');
    if (! $admin) {
        return redirect()->route('login.admin')->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    return view('adminpanel', $buildAdminLaporanPayload($admin, 'laporan.pengguna', 'Laporan Pengguna', 'pengguna'));
})->name('admin.laporan.pengguna');

Route::get('/admin/laporan/kategori', function (Request $request) use ($buildAdminLaporanPayload) {
    $admin = $request->session()->get('logged_in_admin');
    if (! $admin) {
        return redirect()->route('login.admin')->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    return view('adminpanel', $buildAdminLaporanPayload($admin, 'laporan.kategori', 'Laporan Kategori', 'kategori'));
})->name('admin.laporan.kategori');

Route::get('/admin/laporan/manajemen-buku', function (Request $request) use ($buildAdminLaporanPayload) {
    $admin = $request->session()->get('logged_in_admin');
    if (! $admin) {
        return redirect()->route('login.admin')->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    return view('adminpanel', $buildAdminLaporanPayload($admin, 'laporan.buku', 'Laporan Manajemen Buku', 'buku'));
})->name('admin.laporan.buku');

Route::get('/admin/laporan/pinjam-buku', function (Request $request) use ($buildAdminLaporanPayload) {
    $admin = $request->session()->get('logged_in_admin');
    if (! $admin) {
        return redirect()->route('login.admin')->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    return view('adminpanel', $buildAdminLaporanPayload($admin, 'laporan.pinjam', 'Laporan Pinjam Buku', 'pinjam'));
})->name('admin.laporan.pinjam');

Route::get('/admin/laporan/pengembalian-buku', function (Request $request) use ($buildAdminLaporanPayload) {
    $admin = $request->session()->get('logged_in_admin');
    if (! $admin) {
        return redirect()->route('login.admin')->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    return view('adminpanel', $buildAdminLaporanPayload($admin, 'laporan.kembali', 'Laporan Pengembalian Buku', 'kembali'));
})->name('admin.laporan.kembali');

Route::get('/admin/ulasan', function (Request $request) {
    $admin = $request->session()->get('logged_in_admin');
    if (! $admin) {
        return redirect()->route('login.admin')->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    return view('adminpanel', [
        'admin' => $admin,
        'page' => 'ulasan',
        'title' => 'Ulasan',
        'reviews' => Review::with(['user', 'book'])->latest()->get(),
    ]);
})->name('admin.ulasan');

Route::delete('/admin/anggota/{user}', function (Request $request, User $user) {
    $admin = $request->session()->get('logged_in_admin');
    if (! $admin) {
        return redirect()->route('login.admin')->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    abort_unless(in_array($user->role, ['user', 'petugas'], true), 404);
    $user->delete();

    return back()->with('success', 'Data anggota berhasil dihapus.');
})->name('admin.anggota.destroy');

Route::delete('/admin/peminjaman/{loan}', function (Request $request, Loan $loan) {
    $admin = $request->session()->get('logged_in_admin');
    if (! $admin) {
        return redirect()->route('login.admin')->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    $loan->delete();

    return back()->with('success', 'Data peminjaman berhasil dihapus.');
})->name('admin.peminjaman.destroy');

Route::delete('/admin/ulasan/{review}', function (Request $request, Review $review) {
    $admin = $request->session()->get('logged_in_admin');
    if (! $admin) {
        return redirect()->route('login.admin')->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    $review->delete();

    return back()->with('success', 'Ulasan berhasil dihapus.');
})->name('admin.ulasan.destroy');
Route::get('/dashboardpetugas', function (Request $request) {
    $petugas = $request->session()->get('logged_in_petugas');

    if (! $petugas) {
        return redirect()
            ->route('login.petugas')
            ->withErrors(['login' => 'Silakan login petugas terlebih dahulu.']);
    }

    $loans = Loan::query()
        ->with(['user', 'book.category'])
        ->latest()
        ->take(12)
        ->get();

    $books = Book::query()
        ->with('category')
        ->orderBy('title')
        ->take(8)
        ->get();

    return view('dashboardpetugas', [
        'petugas' => $petugas,
        'loans' => $loans,
        'books' => $books,
        'usersCount' => User::where('role', 'user')->count(),
        'booksCount' => Book::count(),
        'activeLoansCount' => Loan::whereIn('status', ['pending', 'approved', 'borrowed'])->count(),
        'pendingLoansCount' => Loan::where('status', 'pending')->count(),
        'returnedLoansCount' => Loan::where('status', 'returned')->count(),
    ]);
})->name('dashboardpetugas');

Route::get('/petugas/buku', function (Request $request) {
    $petugas = $request->session()->get('logged_in_petugas');
    if (! $petugas) {
        return redirect()->route('login.petugas')->withErrors(['login' => 'Silakan login petugas terlebih dahulu.']);
    }

    return view('petugaspanel', [
        'petugas' => $petugas,
        'page' => 'buku',
        'title' => 'Kelola Buku',
        'books' => Book::with('category')->latest()->get(),
        'categories' => Category::orderBy('name')->get(),
    ]);
})->name('petugas.buku');

Route::post('/petugas/buku', function (Request $request) {
    $petugas = $request->session()->get('logged_in_petugas');
    if (! $petugas) {
        return redirect()->route('login.petugas')->withErrors(['login' => 'Silakan login petugas terlebih dahulu.']);
    }

    $validated = $request->validate([
        'category_id' => ['required', 'exists:categories,id'],
        'code' => ['required', 'string', 'max:100', 'unique:books,code'],
        'title' => ['required', 'string', 'max:255'],
        'author' => ['required', 'string', 'max:255'],
        'stock' => ['required', 'integer', 'min:0'],
    ]);

    Book::create([
        'category_id' => $validated['category_id'],
        'code' => $validated['code'],
        'title' => $validated['title'],
        'author' => $validated['author'],
        'stock' => $validated['stock'],
        'available_stock' => $validated['stock'],
        'is_active' => true,
    ]);

    return redirect()->route('petugas.buku')->with('success', 'Buku berhasil ditambahkan.');
})->name('petugas.buku.store');

Route::patch('/petugas/buku/{book}', function (Request $request, Book $book) {
    $petugas = $request->session()->get('logged_in_petugas');
    if (! $petugas) {
        return redirect()->route('login.petugas')->withErrors(['login' => 'Silakan login petugas terlebih dahulu.']);
    }

    $validated = $request->validate([
        'category_id' => ['required', 'exists:categories,id'],
        'code' => ['required', 'string', 'max:100', 'unique:books,code,' . $book->id],
        'title' => ['required', 'string', 'max:255'],
        'author' => ['required', 'string', 'max:255'],
        'stock' => ['required', 'integer', 'min:0'],
        'available_stock' => ['required', 'integer', 'min:0'],
    ]);

    $book->update($validated);

    return redirect()->route('petugas.buku')->with('success', 'Buku berhasil diperbarui.');
})->name('petugas.buku.update');

Route::delete('/petugas/buku/{book}', function (Request $request, Book $book) {
    $petugas = $request->session()->get('logged_in_petugas');
    if (! $petugas) {
        return redirect()->route('login.petugas')->withErrors(['login' => 'Silakan login petugas terlebih dahulu.']);
    }

    $book->delete();

    return redirect()->route('petugas.buku')->with('success', 'Buku berhasil dihapus.');
})->name('petugas.buku.destroy');

Route::get('/petugas/peminjaman', function (Request $request) {
    $petugas = $request->session()->get('logged_in_petugas');
    if (! $petugas) {
        return redirect()->route('login.petugas')->withErrors(['login' => 'Silakan login petugas terlebih dahulu.']);
    }

    return view('petugaspanel', [
        'petugas' => $petugas,
        'page' => 'peminjaman',
        'title' => 'Peminjaman',
        'loans' => Loan::with(['user', 'book.category', 'processor'])->latest()->get(),
    ]);
})->name('petugas.peminjaman');

Route::get('/petugas/pengembalian', function (Request $request) {
    $petugas = $request->session()->get('logged_in_petugas');
    if (! $petugas) {
        return redirect()->route('login.petugas')->withErrors(['login' => 'Silakan login petugas terlebih dahulu.']);
    }

    return view('petugaspanel', [
        'petugas' => $petugas,
        'page' => 'pengembalian',
        'title' => 'Pengembalian Buku',
        'returns' => Loan::with(['user', 'book.category', 'processor'])
            ->where('status', 'returned')
            ->latest('returned_at')
            ->get(),
    ]);
})->name('petugas.pengembalian');

Route::delete('/petugas/peminjaman/{loan}', function (Request $request, Loan $loan) {
    $petugas = $request->session()->get('logged_in_petugas');
    if (! $petugas) {
        return redirect()->route('login.petugas')->withErrors(['login' => 'Silakan login petugas terlebih dahulu.']);
    }

    $loan->delete();

    return back()->with('success', 'Data peminjaman berhasil dihapus.');
})->name('petugas.peminjaman.destroy');

$buildPetugasLaporanPayload = function (array $petugas, string $page, string $title, string $laporanTab): array {
    return [
        'petugas' => $petugas,
        'page' => $page,
        'title' => $title,
        'laporanTab' => $laporanTab,
        'booksCount' => Book::count(),
        'usersCount' => User::where('role', 'user')->count(),
        'categoriesCount' => Category::count(),
        'pendingLoansCount' => Loan::where('status', 'pending')->count(),
        'returnedLoansCount' => Loan::where('status', 'returned')->count(),
        'reportUsers' => User::where('role', 'user')->latest()->get(),
        'reportCategories' => Category::withCount('books')->orderBy('name')->get(),
        'reportBooks' => Book::with('category')->latest()->get(),
        'reportLoans' => Loan::with(['user', 'book'])->latest()->get(),
        'reportReturns' => Loan::with(['user', 'book'])->where('status', 'returned')->latest('returned_at')->get(),
    ];
};

Route::get('/petugas/laporan', function (Request $request) use ($buildPetugasLaporanPayload) {
    $petugas = $request->session()->get('logged_in_petugas');
    if (! $petugas) {
        return redirect()->route('login.petugas')->withErrors(['login' => 'Silakan login petugas terlebih dahulu.']);
    }

    return view('petugaspanel', $buildPetugasLaporanPayload($petugas, 'laporan.pengguna', 'Laporan Pengguna', 'pengguna'));
})->name('petugas.laporan');

Route::get('/petugas/laporan/pengguna', function (Request $request) use ($buildPetugasLaporanPayload) {
    $petugas = $request->session()->get('logged_in_petugas');
    if (! $petugas) {
        return redirect()->route('login.petugas')->withErrors(['login' => 'Silakan login petugas terlebih dahulu.']);
    }

    return view('petugaspanel', $buildPetugasLaporanPayload($petugas, 'laporan.pengguna', 'Laporan Pengguna', 'pengguna'));
})->name('petugas.laporan.pengguna');

Route::get('/petugas/laporan/kategori', function (Request $request) use ($buildPetugasLaporanPayload) {
    $petugas = $request->session()->get('logged_in_petugas');
    if (! $petugas) {
        return redirect()->route('login.petugas')->withErrors(['login' => 'Silakan login petugas terlebih dahulu.']);
    }

    return view('petugaspanel', $buildPetugasLaporanPayload($petugas, 'laporan.kategori', 'Laporan Kategori', 'kategori'));
})->name('petugas.laporan.kategori');

Route::get('/petugas/laporan/manajemen-buku', function (Request $request) use ($buildPetugasLaporanPayload) {
    $petugas = $request->session()->get('logged_in_petugas');
    if (! $petugas) {
        return redirect()->route('login.petugas')->withErrors(['login' => 'Silakan login petugas terlebih dahulu.']);
    }

    return view('petugaspanel', $buildPetugasLaporanPayload($petugas, 'laporan.buku', 'Laporan Manajemen Buku', 'buku'));
})->name('petugas.laporan.buku');

Route::get('/petugas/laporan/pinjam-buku', function (Request $request) use ($buildPetugasLaporanPayload) {
    $petugas = $request->session()->get('logged_in_petugas');
    if (! $petugas) {
        return redirect()->route('login.petugas')->withErrors(['login' => 'Silakan login petugas terlebih dahulu.']);
    }

    return view('petugaspanel', $buildPetugasLaporanPayload($petugas, 'laporan.pinjam', 'Laporan Pinjam Buku', 'pinjam'));
})->name('petugas.laporan.pinjam');

Route::get('/petugas/laporan/pengembalian-buku', function (Request $request) use ($buildPetugasLaporanPayload) {
    $petugas = $request->session()->get('logged_in_petugas');
    if (! $petugas) {
        return redirect()->route('login.petugas')->withErrors(['login' => 'Silakan login petugas terlebih dahulu.']);
    }

    return view('petugaspanel', $buildPetugasLaporanPayload($petugas, 'laporan.kembali', 'Laporan Pengembalian Buku', 'kembali'));
})->name('petugas.laporan.kembali');
Route::get('/profil/user', function (Request $request) {
    $user = $request->session()->get('logged_in_user');

    if (! $user) {
        return redirect()
            ->route('login.user')
            ->withErrors(['login' => 'Silakan login dulu untuk melihat profil.']);
    }

    $bookImages = libratech_book_images();
    $userModel = User::find($user['id']);

    if (! $userModel) {
        $request->session()->forget('logged_in_user');

        return redirect()
            ->route('login.user')
            ->withErrors(['login' => 'Akun tidak ditemukan. Silakan login ulang.']);
    }

    $personalLoans = Loan::query()
        ->with(['book.category'])
        ->where('user_id', $user['id'])
        ->whereIn('status', ['borrowed', 'approved', 'pending'])
        ->latest('borrowed_at')
        ->get()
        ->map(function (Loan $loan) use ($bookImages) {
            $loan->display_image = $bookImages[$loan->book?->code] ?? 'asset/logobuku.remove.png';

            return $loan;
        });

    $personalCollections = PersonalCollection::query()
        ->with(['book.category'])
        ->where('user_id', $user['id'])
        ->latest()
        ->get()
        ->map(function (PersonalCollection $collection) use ($bookImages) {
            $collection->display_image = $bookImages[$collection->book?->code] ?? $collection->book?->cover_image ?? 'asset/logobuku.remove.png';

            return $collection;
        });

    $loanHistory = Loan::query()
        ->with(['book.category'])
        ->where('user_id', $user['id'])
        ->latest()
        ->get()
        ->map(function (Loan $loan) use ($bookImages) {
            $loan->display_image = $bookImages[$loan->book?->code] ?? $loan->book?->cover_image ?? 'asset/logobuku.remove.png';

            return $loan;
        });

    $reviewableLoans = Loan::query()
        ->with('book')
        ->where('user_id', $user['id'])
        ->where('status', 'returned')
        ->whereDoesntHave('review')
        ->latest('returned_at')
        ->get();

    $userReviews = Review::query()
        ->with('book')
        ->where('user_id', $user['id'])
        ->latest()
        ->get();

    return view('profiluser', [
        'user' => $userModel,
        'personalLoans' => $personalLoans,
        'personalCollections' => $personalCollections,
        'loanHistory' => $loanHistory,
        'reviewableLoans' => $reviewableLoans,
        'userReviews' => $userReviews,
    ]);
})->name('profil.user');

Route::patch('/profil/user', function (Request $request) {
    $sessionUser = $request->session()->get('logged_in_user');

    if (! $sessionUser) {
        return redirect()
            ->route('login.user')
            ->withErrors(['login' => 'Silakan login dulu untuk mengubah profil.']);
    }

    $user = User::findOrFail($sessionUser['id']);
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'username' => ['required', 'string', 'max:255', 'unique:users,username,' . $user->id],
        'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
        'phone' => ['nullable', 'string', 'max:30'],
        'address' => ['nullable', 'string', 'max:255'],
        'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
    ]);

    if ($request->hasFile('profile_photo')) {
        $photo = $request->file('profile_photo');
        $directory = public_path('uploads/profile');

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $filename = 'user-' . $user->id . '-' . now()->format('YmdHis') . '-' . Str::lower(Str::random(6)) . '.' . $photo->getClientOriginalExtension();
        $photo->move($directory, $filename);
        $newPhotoPath = 'uploads/profile/' . $filename;

        if ($user->profile_photo && str_starts_with($user->profile_photo, 'uploads/profile/')) {
            $oldPhoto = public_path($user->profile_photo);
            if (is_file($oldPhoto)) {
                unlink($oldPhoto);
            }
        }

        $validated['profile_photo'] = $newPhotoPath;
    } else {
        unset($validated['profile_photo']);
    }

    $user->update($validated);

    $request->session()->put('logged_in_user', [
        'id' => $user->id,
        'name' => $user->name,
        'username' => $user->username,
        'email' => $user->email,
        'address' => $user->address,
    ]);

    return redirect()
        ->route('profil.user')
        ->with('success', 'Pengaturan profil berhasil disimpan.');
})->name('profil.user.update');

Route::post('/koleksi-pribadi', function (Request $request) {
    $user = $request->session()->get('logged_in_user');

    if (! $user) {
        return redirect()
            ->route('login.user')
            ->withErrors(['login' => 'Silakan login dulu untuk menambah koleksi pribadi.']);
    }

    $validated = $request->validate([
        'book_code' => ['required', 'string', 'exists:books,code'],
    ]);

    $book = Book::where('code', $validated['book_code'])->firstOrFail();

    PersonalCollection::firstOrCreate([
        'user_id' => $user['id'],
        'book_id' => $book->id,
    ]);

    return back()->with('success', 'Buku berhasil ditambahkan ke koleksi pribadi.');
})->name('koleksi-pribadi.store');

Route::delete('/koleksi-pribadi/{collection}', function (Request $request, PersonalCollection $collection) {
    $user = $request->session()->get('logged_in_user');

    if (! $user) {
        return redirect()
            ->route('login.user')
            ->withErrors(['login' => 'Silakan login dulu untuk mengubah koleksi pribadi.']);
    }

    abort_unless((int) $collection->user_id === (int) $user['id'], 403);

    $collection->delete();

    return back()->with('success', 'Buku dihapus dari koleksi pribadi.');
})->name('koleksi-pribadi.destroy');

Route::match(['get', 'post'], '/logout/user', function (Request $request) {
    $request->session()->forget('logged_in_user');
    $request->session()->regenerateToken();

    return redirect()
        ->route('home')
        ->with('success', 'Kamu berhasil keluar dari akun.');
})->name('logout.user');
Route::match(['get', 'post'], '/logout/petugas', function (Request $request) {
    $request->session()->forget('logged_in_petugas');
    $request->session()->regenerateToken();

    return redirect()
        ->route('login.petugas')
        ->with('success', 'Petugas berhasil keluar dari dashboard.');
})->name('logout.petugas');
Route::view('/register', 'register')->name('register');
Route::post('/register', function (Request $request) {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'username' => ['required', 'string', 'max:255', 'unique:users,username'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'string', 'min:6'],
        'address' => ['required', 'string', 'max:255'],
    ]);

    User::create([
        'name' => $validated['name'],
        'username' => $validated['username'],
        'email' => $validated['email'],
        'password' => $validated['password'],
        'address' => $validated['address'],
        'role' => 'user',
        'is_active' => true,
    ]);

    return redirect()
        ->route('login.user')
        ->with('success', 'Registrasi berhasil. Silakan login.');
})->name('register.submit');
Route::get('/pinjam', function (Request $request) {
    $user = $request->session()->get('logged_in_user');
    $book = Book::query()
        ->with('category')
        ->where('code', $request->query('code'))
        ->first();

    if ($book && ! $user) {
        $request->session()->put('pending_book_code', $book->code);
    }

    return view('pinjam', [
        'book' => $book,
        'user' => $user,
        'bookImage' => $book ? (libratech_book_images()[$book->code] ?? $book->cover_image ?? 'asset/logobuku.remove.png') : null,
    ]);
})->name('pinjam');

Route::post('/pinjam', function (Request $request) {
    $user = $request->session()->get('logged_in_user');

    if (! $user) {
        return redirect()
            ->route('login.user')
            ->withErrors(['login' => 'Silakan login dulu untuk meminjam buku.']);
    }

    $validated = $request->validate([
        'book_code' => ['required', 'string', 'exists:books,code'],
        'borrower_name' => ['required', 'string', 'max:255'],
        'borrower_email' => ['required', 'email', 'max:255'],
        'notes' => ['nullable', 'string', 'max:1000'],
    ]);

    $loan = DB::transaction(function () use ($validated, $user) {
        $book = Book::query()
            ->where('code', $validated['book_code'])
            ->lockForUpdate()
            ->firstOrFail();

        $activeLoan = Loan::query()
            ->where('user_id', $user['id'])
            ->where('book_id', $book->id)
            ->whereIn('status', ['borrowed', 'approved', 'pending'])
            ->first();

        if ($activeLoan) {
            PersonalCollection::firstOrCreate([
                'user_id' => $user['id'],
                'book_id' => $book->id,
            ]);

            return $activeLoan;
        }

        if ($book->available_stock < 1) {
            return null;
        }

        $loan = Loan::create([
            'loan_code' => 'LN-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
            'user_id' => $user['id'],
            'book_id' => $book->id,
            'quantity' => 1,
            'status' => 'pending',
            'notes' => trim(($validated['notes'] ?? '') . "\n\nMenunggu persetujuan admin."),
        ]);

        PersonalCollection::firstOrCreate([
            'user_id' => $user['id'],
            'book_id' => $book->id,
        ]);

        return $loan;
    });

    if (! $loan) {
        return back()->withErrors(['book_code' => 'Stok buku sedang habis.']);
    }

    return redirect()
        ->route('peminjaman.bukti', $loan)
        ->with('success', 'Pengajuan peminjaman berhasil dikirim. Tunggu persetujuan admin.');
})->name('pinjam.submit');

Route::patch('/peminjaman/{loan}/kembalikan', function (Request $request, Loan $loan) {
    $user = $request->session()->get('logged_in_user');

    if (! $user) {
        return redirect()
            ->route('login.user')
            ->withErrors(['login' => 'Silakan login dulu untuk mengembalikan buku.']);
    }

    abort_unless((int) $loan->user_id === (int) $user['id'], 403);

    if (! in_array($loan->status, ['approved', 'borrowed', 'late'], true)) {
        return back()->withErrors(['status' => 'Buku ini tidak dalam status yang bisa dikembalikan.']);
    }

    DB::transaction(function () use ($loan) {
        $lockedLoan = Loan::query()
            ->whereKey($loan->id)
            ->lockForUpdate()
            ->firstOrFail();

        if (! in_array($lockedLoan->status, ['approved', 'borrowed', 'late'], true)) {
            return;
        }

        $book = Book::query()
            ->whereKey($lockedLoan->book_id)
            ->lockForUpdate()
            ->firstOrFail();

        $book->increment('available_stock', $lockedLoan->quantity);

        $lockedLoan->forceFill([
            'status' => 'returned',
            'returned_at' => now(),
            'notes' => trim(($lockedLoan->notes ? $lockedLoan->notes . "\n" : '') . 'Dikembalikan oleh user.'),
        ])->save();
    });

    return redirect()
        ->route('peminjaman.bukti-pengembalian', $loan)
        ->with('success', 'Buku berhasil dikembalikan.');
})->name('peminjaman.kembalikan');

Route::post('/ulasan', function (Request $request) {
    $sessionUser = $request->session()->get('logged_in_user');

    if (! $sessionUser) {
        return redirect()
            ->route('login.user')
            ->withErrors(['login' => 'Silakan login dulu untuk memberi ulasan.']);
    }

    $validated = $request->validate([
        'loan_id' => ['required', 'integer', 'exists:loans,id'],
        'rating' => ['required', 'integer', 'min:1', 'max:5'],
        'review' => ['required', 'string', 'max:1000'],
    ]);

    $loan = Loan::query()
        ->whereKey($validated['loan_id'])
        ->where('user_id', $sessionUser['id'])
        ->where('status', 'returned')
        ->first();

    if (! $loan) {
        return back()->withErrors(['ulasan' => 'Ulasan hanya bisa dibuat untuk buku yang sudah dikembalikan.']);
    }

    Review::updateOrCreate(
        ['loan_id' => $loan->id],
        [
            'user_id' => $sessionUser['id'],
            'book_id' => $loan->book_id,
            'rating' => $validated['rating'],
            'review' => $validated['review'],
        ]
    );

    return back()->with('success', 'Ulasan dan rating berhasil disimpan.');
})->name('ulasan.store');

Route::get('/peminjaman/{loan}/bukti', function (Request $request, Loan $loan) {
    $user = $request->session()->get('logged_in_user');
    $admin = $request->session()->get('logged_in_admin');
    $petugas = $request->session()->get('logged_in_petugas');

    if (! $user && ! $admin && ! $petugas) {
        return redirect()
            ->route('login.user')
            ->withErrors(['login' => 'Silakan login dulu untuk melihat bukti peminjaman.']);
    }

    if ($user && (int) $loan->user_id !== (int) $user['id']) {
        abort(403);
    }

    $loan->load(['user', 'book.category', 'processor']);
    $bookImages = libratech_book_images();

    return view('buktipeminjaman', [
        'loan' => $loan,
        'bookImage' => $bookImages[$loan->book?->code] ?? $loan->book?->cover_image ?? 'asset/logobuku.remove.png',
        'backRoute' => $user ? 'profil.user' : ($petugas ? 'dashboardpetugas' : 'dashboardadmin'),
    ]);
})->name('peminjaman.bukti');

Route::get('/peminjaman/{loan}/bukti-pengembalian', function (Request $request, int $loan) {
    $user = $request->session()->get('logged_in_user');
    $admin = $request->session()->get('logged_in_admin');
    $petugas = $request->session()->get('logged_in_petugas');

    if (! $user && ! $admin && ! $petugas) {
        return redirect()
            ->route('login.user')
            ->withErrors(['login' => 'Silakan login dulu untuk melihat bukti pengembalian.']);
    }

    $loanModel = Loan::query()
        ->with(['user', 'book.category', 'processor'])
        ->find($loan);

    if (! $loanModel) {
        $targetRoute = $admin
            ? 'admin.pengembalian'
            : ($petugas ? 'petugas.pengembalian' : 'profil.user');

        return redirect()
            ->route($targetRoute)
            ->withErrors(['status' => 'Data pengembalian tidak ditemukan atau sudah dihapus.']);
    }

    if ($user && (int) $loanModel->user_id !== (int) $user['id']) {
        abort(403);
    }

    if ($loanModel->status !== 'returned') {
        return redirect()
            ->route('peminjaman.bukti', $loanModel)
            ->withErrors(['status' => 'Bukti pengembalian hanya tersedia untuk buku yang sudah dikembalikan.']);
    }

    $bookImages = libratech_book_images();

    return view('buktipengembalian', [
        'loan' => $loanModel,
        'bookImage' => $bookImages[$loanModel->book?->code] ?? $loanModel->book?->cover_image ?? 'asset/logobuku.remove.png',
        'backRoute' => $user ? 'profil.user' : ($petugas ? 'dashboardpetugas' : 'dashboardadmin'),
    ]);
})->name('peminjaman.bukti-pengembalian');

Route::patch('/admin/peminjaman/{loan}/setujui', function (Request $request, Loan $loan) {
    $admin = $request->session()->get('logged_in_admin');

    if (! $admin) {
        return redirect()
            ->route('login.admin')
            ->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    if ($loan->status !== 'pending') {
        return back()->withErrors(['status' => 'Peminjaman ini sudah diproses.']);
    }

    $approvedLoan = DB::transaction(function () use ($loan, $admin) {
        $loan->load('book');
        $book = Book::query()
            ->whereKey($loan->book_id)
            ->lockForUpdate()
            ->firstOrFail();

        if ($book->available_stock < $loan->quantity) {
            return null;
        }

        $book->decrement('available_stock', $loan->quantity);

        $loan->forceFill([
            'processed_by' => $admin['id'],
            'borrowed_at' => now(),
            'due_at' => now()->addDays(7),
            'status' => 'approved',
            'notes' => 'Disetujui oleh admin.',
        ])->save();

        return $loan;
    });

    if (! $approvedLoan) {
        return back()->withErrors(['stock' => 'Stok buku tidak cukup untuk menyetujui peminjaman ini.']);
    }

    return redirect()
        ->route('admin.peminjaman')
        ->with('success', 'Peminjaman berhasil disetujui.');
})->name('admin.peminjaman.setujui');

Route::patch('/admin/peminjaman/{loan}/tolak', function (Request $request, Loan $loan) {
    $admin = $request->session()->get('logged_in_admin');

    if (! $admin) {
        return redirect()
            ->route('login.admin')
            ->withErrors(['login' => 'Silakan login admin terlebih dahulu.']);
    }

    if ($loan->status !== 'pending') {
        return back()->withErrors(['status' => 'Peminjaman ini sudah diproses.']);
    }

    $loan->forceFill([
        'processed_by' => $admin['id'],
        'status' => 'rejected',
        'notes' => 'Ditolak oleh admin.',
    ])->save();

    return redirect()
        ->route('admin.peminjaman')
        ->with('success', 'Peminjaman berhasil ditolak.');
})->name('admin.peminjaman.tolak');
