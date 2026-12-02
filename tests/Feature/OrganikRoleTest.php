<?php

use App\Models\Berita;
use App\Models\BeritaCategory;
use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->admin = User::firstOrCreate(
        ['email' => 'admin_organik_test@bps.go.id'],
        [
            'name' => 'Admin Pengujian',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_ADMIN,
            'status' => 'active',
        ]
    );

    $this->organik = User::firstOrCreate(
        ['email' => 'organik_satu@bps.go.id'],
        [
            'name' => 'Organik Satu',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_ORGANIK,
            'status' => 'active',
        ]
    );

    $this->otherOrganik = User::firstOrCreate(
        ['email' => 'organik_dua@bps.go.id'],
        [
            'name' => 'Organik Dua',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_ORGANIK,
            'status' => 'active',
        ]
    );

    $this->bookCategory = Category::firstOrCreate(
        ['name' => 'Ekonomi & PDRB Uji'],
        ['slug' => 'ekonomi-pdrb-uji', 'icon' => 'trending-up']
    );

    $this->beritaCategory = BeritaCategory::firstOrCreate(
        ['slug' => 'kegiatan-uji-organik'],
        ['name' => 'Kegiatan Uji Organik', 'badge_color' => 'blue']
    );
});

test('admin can assign organik role when creating and editing users', function () {
    $createResponse = $this->actingAs($this->admin)->post(route('admin.users.store'), [
        'name' => 'Pegawai Organik Baru',
        'email' => 'organik.baru@bps.go.id',
        'password' => 'password123',
        'role' => User::ROLE_ORGANIK,
        'status' => 'active',
        'phone' => '08123456789',
    ]);

    $createResponse->assertRedirect(route('admin.users.index'));
    $this->assertDatabaseHas('users', [
        'email' => 'organik.baru@bps.go.id',
        'role' => User::ROLE_ORGANIK,
    ]);

    $createdUser = User::where('email', 'organik.baru@bps.go.id')->firstOrFail();

    $updateResponse = $this->actingAs($this->admin)->put(route('admin.users.update', $createdUser), [
        'name' => 'Pegawai Organik Diperbarui',
        'email' => 'organik.baru@bps.go.id',
        'role' => User::ROLE_ORGANIK,
        'status' => 'active',
    ]);

    $updateResponse->assertRedirect(route('admin.users.index'));
    expect($createdUser->fresh()->name)->toBe('Pegawai Organik Diperbarui');
    expect($createdUser->fresh()->role)->toBe(User::ROLE_ORGANIK);
});

test('organik logs in and redirects to organik dashboard and can log out', function () {
    $loginResponse = $this->post(route('admin.login.submit'), [
        'email' => $this->organik->email,
        'password' => 'password123',
    ]);

    $loginResponse->assertRedirect(route('organik.dashboard'));
    $this->assertAuthenticatedAs($this->organik);

    // Visiting /organik/login or /admin/login while authenticated redirects to organik dashboard
    $this->actingAs($this->organik)->get(route('organik.login'))->assertRedirect(route('organik.dashboard'));
    $this->actingAs($this->organik)->get(route('admin.login'))->assertRedirect(route('organik.dashboard'));

    // Dashboard renders Organik sidebar only
    $dashboardResponse = $this->actingAs($this->organik)->get(route('organik.dashboard'));
    $dashboardResponse->assertStatus(200);
    $dashboardResponse->assertSee('PANEL ORGANIK BPS');
    $dashboardResponse->assertSee('Buku Dipublikasikan');
    $dashboardResponse->assertSee('Berita Dipublikasikan');
    $dashboardResponse->assertDontSee('Manajemen User');
    $dashboardResponse->assertDontSee('Pengaturan');

    // Logout
    $logoutResponse = $this->actingAs($this->organik)->post(route('organik.logout'));
    $logoutResponse->assertRedirect(route('admin.login'));
    $this->assertGuest();
});

test('user role is removed and guests can access all public features without login', function () {
    expect(defined(User::class.'::ROLE_USER'))->toBeFalse();

    $publishedBook = Book::create([
        'file_cover' => 'assets/images/cover-buku1.jpg',
        'file_books' => 'assets/file/pdf/file1.pdf',
        'name' => 'Publikasi Terbuka Untuk Pengunjung',
        'published_year' => 2026,
        'describe' => 'Publikasi yang dapat dibaca langsung oleh guest tanpa login.',
        'category_id' => $this->bookCategory->id,
        'status' => Book::STATUS_PUBLISHED,
        'created_by' => $this->admin->id,
    ]);

    $publishedBerita = Berita::create([
        'nama_kegiatan' => 'Berita Terbuka Untuk Pengunjung',
        'berita_category_id' => $this->beritaCategory->id,
        'tanggal_kegiatan' => '2026-09-01',
        'narasi' => '<p>Berita publik tanpa login.</p>',
        'status' => Berita::STATUS_PUBLISHED,
        'user_id' => $this->admin->id,
    ]);

    $this->get(route('home'))
        ->assertStatus(200)
        ->assertDontSee('Masuk Anggota');

    $this->get(route('katalog.index'))->assertStatus(200)->assertSee($publishedBook->name);
    $this->get(route('katalog.show', $publishedBook))->assertStatus(200)->assertSee($publishedBook->name);
    $this->get(route('katalog.baca', $publishedBook))->assertStatus(200)->assertSee($publishedBook->name);
    $this->get(route('berita.index'))->assertStatus(200)->assertSee($publishedBerita->nama_kegiatan);
    $this->get(route('berita.show', $publishedBerita))->assertStatus(200)->assertSee($publishedBerita->nama_kegiatan);
    $this->get(route('feedback.index'))->assertStatus(200);

    // Unauthenticated guest is redirected when accessing protected admin or organik routes
    $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    $this->get(route('organik.dashboard'))->assertRedirect(route('admin.login'));
    $this->get(route('organik.books.index'))->assertRedirect(route('admin.login'));
    $this->get(route('organik.berita.index'))->assertRedirect(route('admin.login'));
});

test('organik cannot access any admin routes and admin cannot access organik dashboard', function () {
    $adminRoutes = [
        route('admin.dashboard'),
        route('admin.users.index'),
        route('admin.users.create'),
        route('admin.categories.index'),
        route('admin.contributor.index'),
        route('admin.favorites.index'),
        route('admin.reading_logs.index'),
        route('admin.reports.index'),
        route('admin.feedback.index'),
        route('admin.books.index'),
        route('admin.berita.index'),
        route('admin.berita-categories.index'),
    ];

    foreach ($adminRoutes as $url) {
        $this->actingAs($this->organik)->get($url)->assertForbidden();
    }

    $this->actingAs($this->organik)->post(route('admin.users.store'), [
        'name' => 'Hacker',
        'email' => 'hacker@bps.go.id',
        'password' => 'password123',
        'role' => User::ROLE_ADMIN,
        'status' => 'active',
    ])->assertForbidden();

    $this->actingAs($this->admin)->get(route('organik.dashboard'))->assertForbidden();
});

test('organik can create draft book, keep it hidden from public, publish, unpublish, edit and delete own book', function () {
    $cover = UploadedFile::fake()->image('sampul-uji.jpg', 600, 800);
    $pdf = UploadedFile::fake()->createWithContent(
        'publikasi-uji.pdf',
        "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF"
    );

    // 1. Store book as Draft (omitting status defaults to draft for organik)
    $storeResponse = $this->actingAs($this->organik)->post(route('organik.books.store'), [
        'name' => 'Statistik Daerah Jember Draft Organik',
        'author' => 'Tim Organik BPS',
        'publisher' => 'BPS Kabupaten Jember',
        'published_year' => 2026,
        'isbn' => '978-602-5412-99-9',
        'category_id' => $this->bookCategory->id,
        'describe' => 'Deskripsi buku statistik draft oleh organik.',
        'cover' => $cover,
        'file_book' => $pdf,
    ]);

    $storeResponse->assertRedirect(route('organik.books.index'));
    $book = Book::where('name', 'Statistik Daerah Jember Draft Organik')->firstOrFail();

    expect($book->status)->toBe(Book::STATUS_DRAFT);
    expect($book->created_by)->toBe($this->organik->id);
    expect(File::exists(public_path($book->file_cover)))->toBeTrue();
    expect(File::exists(public_path($book->file_books)))->toBeTrue();

    // 2. Draft book must NOT appear in public pages
    $this->get(route('home'))->assertDontSee($book->name);
    $this->get(route('katalog.index'))->assertDontSee($book->name);
    $this->get(route('katalog.show', $book))->assertNotFound();
    $this->get(route('katalog.baca', $book))->assertNotFound();
    $this->get(route('katalog.api', $book))->assertNotFound();

    // 3. Organik publishes the book via toggleStatus
    $this->actingAs($this->organik)
        ->patch(route('organik.books.toggle_status', $book))
        ->assertRedirect();

    expect($book->fresh()->status)->toBe(Book::STATUS_PUBLISHED);

    // 4. Published book appears in public katalog
    $this->get(route('katalog.index'))->assertStatus(200)->assertSee($book->name);
    $this->get(route('katalog.show', $book))->assertStatus(200)->assertSee($book->name);

    // 5. Organik edits own book
    $this->actingAs($this->organik)->put(route('organik.books.update', $book), [
        'name' => 'Statistik Daerah Jember Published Update',
        'author' => 'Tim Organik BPS Update',
        'publisher' => 'BPS Kabupaten Jember',
        'published_year' => 2026,
        'isbn' => '978-602-5412-99-9',
        'category_id' => $this->bookCategory->id,
        'describe' => 'Deskripsi diperbarui.',
        'status' => Book::STATUS_PUBLISHED,
    ])->assertRedirect(route('organik.books.index'));

    expect($book->fresh()->name)->toBe('Statistik Daerah Jember Published Update');

    // 6. Organik unpublishes book back to Draft
    $this->actingAs($this->organik)
        ->patch(route('organik.books.toggle_status', $book))
        ->assertRedirect();

    expect($book->fresh()->status)->toBe(Book::STATUS_DRAFT);
    $this->get(route('katalog.index'))->assertDontSee('Statistik Daerah Jember Published Update');

    // 7. Organik deletes own book and uploaded files are removed
    $coverPath = $book->file_cover;
    $pdfPath = $book->file_books;

    $this->actingAs($this->organik)
        ->delete(route('organik.books.destroy', $book))
        ->assertRedirect(route('organik.books.index'));

    $this->assertDatabaseMissing('books', ['id' => $book->id]);
    expect(File::exists(public_path($coverPath)))->toBeFalse();
    expect(File::exists(public_path($pdfPath)))->toBeFalse();
});

test('organik validates cover image and pdf uploads strictly', function () {
    $badCover = UploadedFile::fake()->create('script.php', 10, 'application/x-php');
    $badPdf = UploadedFile::fake()->create('not-a-pdf.txt', 10, 'text/plain');

    $response = $this->actingAs($this->organik)->post(route('organik.books.store'), [
        'name' => 'Buku Invalid Upload',
        'published_year' => 2026,
        'category_id' => $this->bookCategory->id,
        'describe' => 'Deskripsi uji validasi file.',
        'status' => Book::STATUS_DRAFT,
        'cover' => $badCover,
        'file_book' => $badPdf,
    ]);

    $response->assertSessionHasErrors(['cover', 'file_book']);
});

test('organik can create draft berita, publish, unpublish, edit, and delete own berita', function () {
    Storage::fake('public');

    $image = UploadedFile::fake()->image('liputan.jpg', 1200, 675);

    // 1. Store Draft berita
    $storeResponse = $this->actingAs($this->organik)->post(route('organik.berita.store'), [
        'nama_kegiatan' => 'Rilis Berita Draft Organik BPS',
        'berita_category_id' => $this->beritaCategory->id,
        'tanggal_kegiatan' => '2026-08-10',
        'excerpt' => 'Ringkasan kegiatan oleh organik.',
        'narasi' => '<p>Narasi lengkap kegiatan survei BPS Kabupaten Jember.</p>',
        'status' => Berita::STATUS_DRAFT,
        'foto_kegiatan' => $image,
    ]);

    $storeResponse->assertRedirect(route('organik.berita.index'));
    $berita = Berita::where('nama_kegiatan', 'Rilis Berita Draft Organik BPS')->firstOrFail();

    expect($berita->status)->toBe(Berita::STATUS_DRAFT);
    expect($berita->user_id)->toBe($this->organik->id);
    Storage::disk('public')->assertExists($berita->foto_kegiatan);

    // 2. Draft berita must NOT appear in public pages
    $this->get(route('home'))->assertDontSee($berita->nama_kegiatan);
    $this->get(route('berita.index'))->assertDontSee($berita->nama_kegiatan);
    $this->get(route('berita.show', $berita))->assertNotFound();

    // 3. Organik publishes berita
    $this->actingAs($this->organik)
        ->patch(route('organik.berita.toggle_status', $berita))
        ->assertRedirect();

    expect($berita->fresh()->status)->toBe(Berita::STATUS_PUBLISHED);

    // 4. Published berita appears in public berita
    $this->get(route('berita.index'))->assertStatus(200)->assertSee($berita->nama_kegiatan);
    $this->get(route('berita.show', $berita))->assertStatus(200)->assertSee($berita->nama_kegiatan);

    // 5. Organik edits own berita
    $this->actingAs($this->organik)->put(route('organik.berita.update', $berita), [
        'nama_kegiatan' => 'Rilis Berita Organik Diperbarui',
        'slug' => $berita->slug,
        'berita_category_id' => $this->beritaCategory->id,
        'tanggal_kegiatan' => '2026-08-12',
        'excerpt' => 'Ringkasan diperbarui.',
        'narasi' => '<p>Narasi diperbarui lengkap.</p>',
        'status' => Berita::STATUS_PUBLISHED,
    ])->assertRedirect(route('organik.berita.index'));

    expect($berita->fresh()->nama_kegiatan)->toBe('Rilis Berita Organik Diperbarui');

    // 6. Organik unpublishes berita
    $this->actingAs($this->organik)
        ->patch(route('organik.berita.toggle_status', $berita))
        ->assertRedirect();

    expect($berita->fresh()->status)->toBe(Berita::STATUS_DRAFT);
    $this->get(route('berita.index'))->assertDontSee('Rilis Berita Organik Diperbarui');

    // 7. Organik deletes own berita
    $fotoPath = $berita->foto_kegiatan;
    $this->actingAs($this->organik)
        ->delete(route('organik.berita.destroy', $berita))
        ->assertRedirect(route('organik.berita.index'));

    $this->assertDatabaseMissing('beritas', ['id' => $berita->id]);
    Storage::disk('public')->assertMissing($fotoPath);
});

test('organik cannot edit, toggle, or delete books or berita created by admin or another organik while admin can manage all', function () {
    $adminBook = Book::create([
        'file_cover' => 'assets/images/cover-buku1.jpg',
        'file_books' => 'assets/file/pdf/file1.pdf',
        'name' => 'Buku Milik Admin',
        'published_year' => 2026,
        'describe' => 'Deskripsi buku admin.',
        'category_id' => $this->bookCategory->id,
        'status' => Book::STATUS_PUBLISHED,
        'created_by' => $this->admin->id,
    ]);

    $organikBook = Book::create([
        'file_cover' => 'assets/images/cover-buku1.jpg',
        'file_books' => 'assets/file/pdf/file1.pdf',
        'name' => 'Buku Milik Organik Satu',
        'published_year' => 2026,
        'describe' => 'Deskripsi buku organik satu.',
        'category_id' => $this->bookCategory->id,
        'status' => Book::STATUS_DRAFT,
        'created_by' => $this->organik->id,
    ]);

    $adminBerita = Berita::create([
        'nama_kegiatan' => 'Berita Milik Admin',
        'berita_category_id' => $this->beritaCategory->id,
        'tanggal_kegiatan' => '2026-09-01',
        'narasi' => '<p>Konten berita admin.</p>',
        'status' => Berita::STATUS_PUBLISHED,
        'user_id' => $this->admin->id,
    ]);

    $organikBerita = Berita::create([
        'nama_kegiatan' => 'Berita Milik Organik Satu',
        'berita_category_id' => $this->beritaCategory->id,
        'tanggal_kegiatan' => '2026-09-02',
        'narasi' => '<p>Konten berita organik satu.</p>',
        'status' => Berita::STATUS_DRAFT,
        'user_id' => $this->organik->id,
    ]);

    // Organik Satu cannot edit/toggle/delete Admin's book or berita
    $this->actingAs($this->organik)->get(route('organik.books.edit', $adminBook))->assertForbidden();
    $this->actingAs($this->organik)->put(route('organik.books.update', $adminBook), [
        'name' => 'Ubah Paksa',
        'published_year' => 2026,
        'category_id' => $this->bookCategory->id,
        'describe' => 'Ubah paksa',
        'status' => Book::STATUS_DRAFT,
    ])->assertForbidden();
    $this->actingAs($this->organik)->patch(route('organik.books.toggle_status', $adminBook))->assertForbidden();
    $this->actingAs($this->organik)->delete(route('organik.books.destroy', $adminBook))->assertForbidden();

    $this->actingAs($this->organik)->get(route('organik.berita.edit', $adminBerita))->assertForbidden();
    $this->actingAs($this->organik)->put(route('organik.berita.update', $adminBerita), [
        'nama_kegiatan' => 'Ubah Paksa',
        'tanggal_kegiatan' => '2026-09-01',
        'narasi' => '<p>Ubah paksa</p>',
        'status' => Berita::STATUS_DRAFT,
    ])->assertForbidden();
    $this->actingAs($this->organik)->patch(route('organik.berita.toggle_status', $adminBerita))->assertForbidden();
    $this->actingAs($this->organik)->delete(route('organik.berita.destroy', $adminBerita))->assertForbidden();

    // Organik Dua cannot edit/toggle/delete Organik Satu's book or berita
    $this->actingAs($this->otherOrganik)->get(route('organik.books.edit', $organikBook))->assertForbidden();
    $this->actingAs($this->otherOrganik)->patch(route('organik.books.toggle_status', $organikBook))->assertForbidden();
    $this->actingAs($this->otherOrganik)->delete(route('organik.books.destroy', $organikBook))->assertForbidden();

    $this->actingAs($this->otherOrganik)->get(route('organik.berita.edit', $organikBerita))->assertForbidden();
    $this->actingAs($this->otherOrganik)->patch(route('organik.berita.toggle_status', $organikBerita))->assertForbidden();
    $this->actingAs($this->otherOrganik)->delete(route('organik.berita.destroy', $organikBerita))->assertForbidden();

    // Admin has full access to edit and delete content created by Organik Satu
    $this->actingAs($this->admin)->put(route('admin.books.update', $organikBook), [
        'name' => 'Buku Organik Disetujui Admin',
        'published_year' => 2026,
        'category_id' => $this->bookCategory->id,
        'describe' => 'Disetujui admin.',
        'status' => Book::STATUS_PUBLISHED,
    ])->assertRedirect(route('admin.books.index'));

    expect($organikBook->fresh()->status)->toBe(Book::STATUS_PUBLISHED);

    $this->actingAs($this->admin)->put(route('admin.berita.update', $organikBerita), [
        'nama_kegiatan' => 'Berita Organik Disetujui Admin',
        'slug' => $organikBerita->slug,
        'berita_category_id' => $this->beritaCategory->id,
        'tanggal_kegiatan' => '2026-09-02',
        'narasi' => '<p>Disetujui admin.</p>',
        'status' => Berita::STATUS_PUBLISHED,
    ])->assertRedirect(route('admin.berita.index'));

    expect($organikBerita->fresh()->status)->toBe(Berita::STATUS_PUBLISHED);

    $this->actingAs($this->admin)->delete(route('admin.books.destroy', $organikBook))->assertRedirect(route('admin.books.index'));
    $this->actingAs($this->admin)->delete(route('admin.berita.destroy', $organikBerita))->assertRedirect(route('admin.berita.index'));
});
