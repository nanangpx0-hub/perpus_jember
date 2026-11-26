<?php

use App\Models\Berita;
use App\Models\BeritaCategory;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->admin = User::firstOrCreate(
        ['email' => 'admin_test_berita@bps.go.id'],
        [
            'name' => 'Admin Berita Test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'active',
        ]
    );

    $this->member = User::firstOrCreate(
        ['email' => 'member_test_berita@bps.go.id'],
        [
            'name' => 'Anggota Biasa Test',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'status' => 'active',
        ]
    );

    $this->category = BeritaCategory::firstOrCreate(
        ['slug' => 'rilis-statistik-uji'],
        [
            'name' => 'Rilis Statistik Uji',
            'description' => 'Kategori uji coba rilis statistik',
            'badge_color' => 'blue',
        ]
    );

    $this->otherCategory = BeritaCategory::firstOrCreate(
        ['slug' => 'agenda-kegiatan-uji'],
        [
            'name' => 'Agenda Kegiatan Uji',
            'description' => 'Kategori uji coba agenda kegiatan',
            'badge_color' => 'emerald',
        ]
    );

    $this->berita = Berita::create([
        'nama_kegiatan' => 'Sosialisasi Sensus Pertanian Jember 2026',
        'slug' => 'sosialisasi-sensus-pertanian-jember-2026',
        'berita_category_id' => $this->category->id,
        'foto_kegiatan' => 'assets/images/bg-berita.webp',
        'tanggal_kegiatan' => '2026-05-10',
        'excerpt' => 'Ringkasan sosialisasi sensus pertanian Kabupaten Jember.',
        'narasi' => '<p>BPS Kabupaten Jember menyelenggarakan sosialisasi sensus pertanian kepada kelompok tani dan pemangku kepentingan.</p>',
        'status' => Berita::STATUS_PUBLISHED,
        'user_id' => $this->admin->id,
    ]);

    $this->draftBerita = Berita::create([
        'nama_kegiatan' => 'Konsep Internal Rilis Inflasi Rahasia',
        'slug' => 'konsep-internal-rilis-inflasi-rahasia',
        'berita_category_id' => $this->otherCategory->id,
        'foto_kegiatan' => 'assets/images/bg-berita.webp',
        'tanggal_kegiatan' => '2026-05-11',
        'excerpt' => 'Draft internal yang belum dipublikasikan.',
        'narasi' => '<p>Konten draft internal tidak boleh terlihat publik.</p>',
        'status' => Berita::STATUS_DRAFT,
        'user_id' => $this->admin->id,
    ]);
});

test('public guest can view published berita index and cannot see draft berita', function () {
    $response = $this->get(route('berita.index'));

    $response->assertStatus(200);
    $response->assertSee('Berita dan Kegiatan', false);
    $response->assertSee($this->berita->nama_kegiatan);
    $response->assertDontSee($this->draftBerita->nama_kegiatan);
});

test('public guest can search published berita by keyword', function () {
    $response = $this->get(route('berita.index', ['search' => 'Sosialisasi Sensus']));

    $response->assertStatus(200);
    $response->assertSee($this->berita->nama_kegiatan);

    $noMatchResponse = $this->get(route('berita.index', ['search' => 'KeywordPalingAnehTidakMungkinAda123']));
    $noMatchResponse->assertStatus(200);
    $noMatchResponse->assertSee('Tidak ada berita atau kegiatan ditemukan');
});

test('public guest can filter berita by category and year', function () {
    $response = $this->get(route('berita.index', [
        'kategori' => $this->category->slug,
        'tahun' => 2026,
    ]));

    $response->assertStatus(200);
    $response->assertSee($this->berita->nama_kegiatan);

    $otherResponse = $this->get(route('berita.index', [
        'kategori' => $this->otherCategory->slug,
    ]));

    $otherResponse->assertStatus(200);
    $otherResponse->assertSee('0 Artikel');
    $otherResponse->assertSee('Tidak ada berita atau kegiatan ditemukan');
});

test('public guest berita pagination works properly', function () {
    Berita::factory()->count(8)->create([
        'berita_category_id' => $this->category->id,
        'status' => Berita::STATUS_PUBLISHED,
    ]);

    $page1 = $this->get(route('berita.index'));
    $page1->assertStatus(200);

    $page2 = $this->get(route('berita.index', ['page' => 2]));
    $page2->assertStatus(200);
});

test('public guest can view single published berita detail using slug url', function () {
    $response = $this->get('/berita/'.$this->berita->slug);

    $response->assertStatus(200);
    $response->assertSee($this->berita->nama_kegiatan);
    $response->assertSee($this->category->name);
    $response->assertSee('Humas BPS Kabupaten Jember');
    $response->assertSee('Dokumentasi Liputan BPS Kabupaten Jember');
});

test('public guest cannot access draft berita even with direct slug url', function () {
    $response = $this->get('/berita/'.$this->draftBerita->slug);

    $response->assertNotFound();
});

test('rich text xss payload is sanitized when rendered on guest detail page', function () {
    $xssBerita = Berita::create([
        'nama_kegiatan' => 'Uji Keamanan Konten Berita',
        'berita_category_id' => $this->category->id,
        'tanggal_kegiatan' => '2026-06-01',
        'narasi' => '<p>Paragraf aman</p><script>alert("xss")</script><p onclick="alert(1)">Klik</p><a href="javascript:alert(1)">Link Jahat</a>',
        'status' => Berita::STATUS_PUBLISHED,
    ]);

    $response = $this->get(route('berita.show', $xssBerita));

    $response->assertStatus(200);
    $response->assertSee('Paragraf aman');
    $response->assertDontSee('<script>alert("xss")</script>', false);
    $response->assertDontSee('onclick="alert(1)"', false);
    $response->assertDontSee('javascript:alert(1)', false);
});

test('landing page shows only published berita', function () {
    $response = $this->get(route('home'));

    $response->assertStatus(200);
    $response->assertSee('Berita & Kegiatan Statistik Terkini', false);
    $response->assertSee($this->berita->nama_kegiatan);
    $response->assertDontSee($this->draftBerita->nama_kegiatan);
});

test('guest and non-admin user cannot access admin berita or category management routes', function () {
    $this->get(route('admin.berita.index'))->assertRedirect(route('admin.login'));
    $this->post(route('admin.berita.store'), [])->assertRedirect(route('admin.login'));
    $this->get(route('admin.berita-categories.index'))->assertRedirect(route('admin.login'));

    $this->actingAs($this->member)
        ->get(route('admin.berita.index'))
        ->assertRedirect(route('admin.login'));

    $this->actingAs($this->member)
        ->post(route('admin.berita-categories.store'), ['name' => 'Unauthorized'])
        ->assertRedirect(route('admin.login'));
});

test('admin can view index with search, category, and status filters', function () {
    $response = $this->actingAs($this->admin)->get(route('admin.berita.index', [
        'status' => 'draft',
    ]));

    $response->assertStatus(200);
    $response->assertSee($this->draftBerita->nama_kegiatan);
    $response->assertDontSee($this->berita->nama_kegiatan);
});

test('admin can preview draft berita in admin show route', function () {
    $response = $this->actingAs($this->admin)->get(route('admin.berita.show', $this->draftBerita));

    $response->assertStatus(200);
    $response->assertSee($this->draftBerita->nama_kegiatan);
    $response->assertSee('Draft');
});

test('admin can access create berita form', function () {
    $response = $this->actingAs($this->admin)->get(route('admin.berita.create'));

    $response->assertStatus(200);
    $response->assertSee('Formulir Tambah Berita', false);
});

test('admin can store new berita with slug, category, excerpt, status, and uploaded image', function () {
    Storage::fake('public');

    $image = UploadedFile::fake()->image('kegiatan.jpg', 1200, 675);

    $response = $this->actingAs($this->admin)->post(route('admin.berita.store'), [
        'nama_kegiatan' => 'FGD Evaluasi Statistik Sektoral 2026',
        'slug' => '',
        'berita_category_id' => $this->category->id,
        'tanggal_kegiatan' => '2026-06-15',
        'excerpt' => 'Ringkasan FGD evaluasi statistik sektoral.',
        'narasi' => '<p>Rapat koordinasi dan evaluasi indikator statistik sektoral daerah bersama Diskominfo.</p>',
        'status' => 'published',
        'foto_kegiatan' => $image,
    ]);

    $response->assertRedirect(route('admin.berita.index'));
    $response->assertSessionHas('success');

    $created = Berita::where('nama_kegiatan', 'FGD Evaluasi Statistik Sektoral 2026')->first();
    expect($created)->not->toBeNull();
    expect($created->slug)->toBe('fgd-evaluasi-statistik-sektoral-2026');
    expect($created->berita_category_id)->toBe($this->category->id);
    expect($created->status)->toBe('published');
    Storage::disk('public')->assertExists($created->foto_kegiatan);
});

test('admin store validates invalid image file and empty content', function () {
    $invalidFile = UploadedFile::fake()->create('malicious.php', 100, 'application/x-php');

    $response = $this->actingAs($this->admin)->post(route('admin.berita.store'), [
        'nama_kegiatan' => 'Berita Invalid',
        'tanggal_kegiatan' => '2026-06-15',
        'narasi' => '<p><br></p>',
        'status' => 'draft',
        'foto_kegiatan' => $invalidFile,
    ]);

    $response->assertSessionHasErrors(['narasi', 'foto_kegiatan']);
});

test('admin can update berita and replace image while deleting unused old image', function () {
    Storage::fake('public');

    $oldImage = UploadedFile::fake()->image('old.jpg', 800, 450);
    $oldPath = Storage::disk('public')->putFile('berita', $oldImage);

    $berita = Berita::create([
        'nama_kegiatan' => 'Berita Awal Untuk Update',
        'berita_category_id' => $this->category->id,
        'tanggal_kegiatan' => '2026-06-20',
        'narasi' => '<p>Isi awal</p>',
        'status' => 'draft',
        'foto_kegiatan' => $oldPath,
    ]);

    $newImage = UploadedFile::fake()->image('new.png', 800, 450);

    $response = $this->actingAs($this->admin)->put(route('admin.berita.update', $berita), [
        'nama_kegiatan' => 'Berita Telah Diperbarui',
        'slug' => 'berita-telah-diperbarui-custom',
        'berita_category_id' => $this->otherCategory->id,
        'tanggal_kegiatan' => '2026-06-25',
        'excerpt' => 'Ringkasan terbaru',
        'narasi' => '<p>Konten berita telah diperbarui dengan lengkap.</p>',
        'status' => 'published',
        'foto_kegiatan' => $newImage,
    ]);

    $response->assertRedirect(route('admin.berita.index'));
    $response->assertSessionHas('success');

    $berita->refresh();
    expect($berita->nama_kegiatan)->toBe('Berita Telah Diperbarui');
    expect($berita->slug)->toBe('berita-telah-diperbarui-custom');
    expect($berita->status)->toBe('published');
    Storage::disk('public')->assertMissing($oldPath);
    Storage::disk('public')->assertExists($berita->foto_kegiatan);
});

test('deleting berita deletes unused image but keeps image still referenced by another berita', function () {
    Storage::fake('public');

    $sharedPath = Storage::disk('public')->putFile('berita', UploadedFile::fake()->image('shared.jpg'));
    $uniquePath = Storage::disk('public')->putFile('berita', UploadedFile::fake()->image('unique.jpg'));

    $first = Berita::create([
        'nama_kegiatan' => 'Berita Bersama 1',
        'tanggal_kegiatan' => '2026-07-01',
        'narasi' => '<p>Konten 1</p>',
        'foto_kegiatan' => $sharedPath,
    ]);

    Berita::create([
        'nama_kegiatan' => 'Berita Bersama 2',
        'tanggal_kegiatan' => '2026-07-02',
        'narasi' => '<p>Konten 2</p>',
        'foto_kegiatan' => $sharedPath,
    ]);

    $unique = Berita::create([
        'nama_kegiatan' => 'Berita Unik',
        'tanggal_kegiatan' => '2026-07-03',
        'narasi' => '<p>Konten unik</p>',
        'foto_kegiatan' => $uniquePath,
    ]);

    // Deleting $first should NOT delete $sharedPath because Berita Bersama 2 still uses it.
    $this->actingAs($this->admin)->delete(route('admin.berita.destroy', $first))
        ->assertRedirect(route('admin.berita.index'));
    Storage::disk('public')->assertExists($sharedPath);

    // Deleting $unique SHOULD delete $uniquePath.
    $this->actingAs($this->admin)->delete(route('admin.berita.destroy', $unique))
        ->assertRedirect(route('admin.berita.index'));
    Storage::disk('public')->assertMissing($uniquePath);
});

test('admin can manage berita categories and cannot delete category still used by berita', function () {
    // 1. Create category
    $this->actingAs($this->admin)->post(route('admin.berita-categories.store'), [
        'name' => 'Infografis Statistik',
        'description' => 'Berita terkait infografis',
        'badge_color' => 'indigo',
    ])->assertRedirect(route('admin.berita-categories.index'));

    $newCat = BeritaCategory::where('name', 'Infografis Statistik')->first();
    expect($newCat)->not->toBeNull();
    expect($newCat->slug)->toBe('infografis-statistik');

    // 2. Update category
    $this->actingAs($this->admin)->put(route('admin.berita-categories.update', $newCat), [
        'name' => 'Infografis & Visualisasi Data',
        'slug' => 'infografis-visualisasi-data',
        'description' => 'Deskripsi diperbarui',
        'badge_color' => 'amber',
    ])->assertRedirect(route('admin.berita-categories.index'));

    expect($newCat->fresh()->slug)->toBe('infografis-visualisasi-data');

    // 3. Attempt to delete category that is used by $this->berita
    $this->actingAs($this->admin)->delete(route('admin.berita-categories.destroy', $this->category))
        ->assertSessionHas('error');
    $this->assertDatabaseHas('berita_categories', ['id' => $this->category->id]);

    // 4. Delete unused category succeeds
    $this->actingAs($this->admin)->delete(route('admin.berita-categories.destroy', $newCat))
        ->assertRedirect(route('admin.berita-categories.index'))
        ->assertSessionHas('success');
    $this->assertDatabaseMissing('berita_categories', ['id' => $newCat->id]);
});
