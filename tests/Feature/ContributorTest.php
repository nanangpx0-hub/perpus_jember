<?php

use App\Models\Contributor;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->admin = User::firstOrCreate(
        ['email' => 'admin_contributor_test@bps.go.id'],
        [
            'name' => 'Admin Contributor Test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'active',
        ]
    );
});

test('guest cannot access contributor management routes', function () {
    $contributor = Contributor::create([
        'foto_url' => 'uploads/contributors/sample.webp',
        'name' => 'Kontributor Awal',
        'contact_person' => 'awal@bps.go.id',
    ]);

    $this->get(route('admin.contributor.index'))->assertRedirect(route('admin.login'));
    $this->post(route('admin.contributor.store'), [])->assertRedirect(route('admin.login'));
    $this->put(route('admin.contributor.update', $contributor), [])->assertRedirect(route('admin.login'));
    $this->delete(route('admin.contributor.destroy', $contributor))->assertRedirect(route('admin.login'));
});

test('admin can view contributors list and search by name or email', function () {
    Contributor::create([
        'foto_url' => 'uploads/contributors/alpha.webp',
        'name' => 'Putri Delta',
        'contact_person' => 'putri@bps.go.id',
    ]);

    Contributor::create([
        'foto_url' => 'uploads/contributors/beta.webp',
        'name' => 'Budi Santoso',
        'contact_person' => 'budi@bps.go.id',
    ]);

    $response = $this->actingAs($this->admin)->get(route('admin.contributor.index'));
    $response->assertStatus(200);
    $response->assertSee('Daftar Contributor');
    $response->assertSee('Putri Delta');
    $response->assertSee('Budi Santoso');
    $response->assertSee('Aksi');
    $response->assertSee('edit_con_name');
    $response->assertSee('edit_con_contact');

    $searchByName = $this->actingAs($this->admin)->get(route('admin.contributor.index', ['search' => 'Putri']));
    $searchByName->assertStatus(200);
    $searchByName->assertSee('Putri Delta');
    $searchByName->assertDontSee('Budi Santoso');

    $searchByEmail = $this->actingAs($this->admin)->get(route('admin.contributor.index', ['search' => 'budi@bps.go.id']));
    $searchByEmail->assertStatus(200);
    $searchByEmail->assertSee('Budi Santoso');
    $searchByEmail->assertDontSee('Putri Delta');
});

test('admin can create a contributor with image upload', function () {
    Storage::fake('public');

    $file = UploadedFile::fake()->image('avatar.jpg', 1000, 1000);

    $response = $this->actingAs($this->admin)->post(route('admin.contributor.store'), [
        'foto_url' => $file,
        'name' => 'Ahmad Fauzi',
        'contact_person' => 'ahmad.fauzi@bps.go.id',
    ]);

    $response->assertRedirect(route('admin.contributor.index'));
    $response->assertSessionHas('success');

    $contributor = Contributor::where('name', 'Ahmad Fauzi')->first();
    expect($contributor)->not->toBeNull();
    expect($contributor->contact_person)->toBe('ahmad.fauzi@bps.go.id');
    expect($contributor->foto_url)->toStartWith('uploads/contributors/');
    expect($contributor->foto_url)->toEndWith('.webp');

    Storage::disk('public')->assertExists($contributor->foto_url);
});

test('store contributor validates required fields and email format', function () {
    Storage::fake('public');

    $response = $this->actingAs($this->admin)->post(route('admin.contributor.store'), [
        'name' => '',
        'contact_person' => 'bukan-email',
    ]);

    $response->assertSessionHasErrors(['foto_url', 'name', 'contact_person']);
});

test('admin can update contributor without replacing photo', function () {
    Storage::fake('public');
    Storage::disk('public')->put('uploads/contributors/existing.webp', 'fake-image');

    $contributor = Contributor::create([
        'foto_url' => 'uploads/contributors/existing.webp',
        'name' => 'Nama Lama',
        'contact_person' => 'lama@bps.go.id',
    ]);

    $response = $this->actingAs($this->admin)->put(route('admin.contributor.update', $contributor), [
        'name' => 'Nama Baru',
        'contact_person' => 'baru@bps.go.id',
    ]);

    $response->assertRedirect(route('admin.contributor.index'));
    $response->assertSessionHas('success');

    $contributor->refresh();
    expect($contributor->name)->toBe('Nama Baru');
    expect($contributor->contact_person)->toBe('baru@bps.go.id');
    expect($contributor->foto_url)->toBe('uploads/contributors/existing.webp');
    Storage::disk('public')->assertExists('uploads/contributors/existing.webp');
});

test('admin can update contributor and replace existing photo', function () {
    Storage::fake('public');
    Storage::disk('public')->put('uploads/contributors/old-photo.webp', 'old-content');

    $contributor = Contributor::create([
        'foto_url' => 'uploads/contributors/old-photo.webp',
        'name' => 'Dewi Lestari',
        'contact_person' => 'dewi@bps.go.id',
    ]);

    $newFile = UploadedFile::fake()->image('new-avatar.jpg', 600, 600);

    $response = $this->actingAs($this->admin)->put(route('admin.contributor.update', $contributor), [
        'foto_url' => $newFile,
        'name' => 'Dewi Lestari Updated',
        'contact_person' => 'dewi.updated@bps.go.id',
    ]);

    $response->assertRedirect(route('admin.contributor.index'));
    $response->assertSessionHas('success');

    $contributor->refresh();
    expect($contributor->name)->toBe('Dewi Lestari Updated');
    expect($contributor->contact_person)->toBe('dewi.updated@bps.go.id');
    expect($contributor->foto_url)->not->toBe('uploads/contributors/old-photo.webp');

    Storage::disk('public')->assertMissing('uploads/contributors/old-photo.webp');
    Storage::disk('public')->assertExists($contributor->foto_url);
});

test('admin can delete contributor and its stored photo', function () {
    Storage::fake('public');
    Storage::disk('public')->put('uploads/contributors/to-delete.webp', 'delete-content');

    $contributor = Contributor::create([
        'foto_url' => 'uploads/contributors/to-delete.webp',
        'name' => 'Rizky Pratama',
        'contact_person' => 'rizky@bps.go.id',
    ]);

    $response = $this->actingAs($this->admin)->delete(route('admin.contributor.destroy', $contributor));

    $response->assertRedirect(route('admin.contributor.index'));
    $response->assertSessionHas('success');

    $this->assertDatabaseMissing('contributors', ['id' => $contributor->id]);
    Storage::disk('public')->assertMissing('uploads/contributors/to-delete.webp');
});

test('landing page displays contributors from database', function () {
    $this->get(route('home'))->assertDontSee('TIM PENGEMBANG &amp; KONTRIBUTOR');

    Contributor::create([
        'foto_url' => 'uploads/contributors/landing.webp',
        'name' => 'Tim Developer BPS Jember',
        'contact_person' => 'dev@bpsjember.go.id',
    ]);

    $response = $this->get(route('home'));
    $response->assertStatus(200);
    $response->assertSee('Contributor');
    $response->assertSee('grid grid-cols-3 lg:flex lg:flex-wrap lg:justify-center items-stretch gap-2.5 sm:gap-5 lg:gap-6', false);
    $response->assertSee('Tim Developer BPS Jember');
    $response->assertSee('dev@bpsjember.go.id');
});
