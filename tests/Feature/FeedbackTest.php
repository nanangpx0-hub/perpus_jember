<?php

use App\Models\Feedback;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

beforeEach(function () {
    $this->admin = User::firstOrCreate(
        ['email' => 'admin_feedback_test@bps.go.id'],
        [
            'name' => 'Admin Feedback Test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'active',
        ]
    );

    $this->organik = User::firstOrCreate(
        ['email' => 'organik_feedback_test@bps.go.id'],
        [
            'name' => 'Organik Feedback Test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_ORGANIK,
            'status' => 'active',
        ]
    );
});

test('guest can view public feedback page', function () {
    $response = $this->get(route('feedback.index'));

    $response->assertStatus(200);
    $response->assertSee('Kirim Feedback Website');
    $response->assertSee('Formulir Masukan Pengunjung');
});

test('guest can submit website feedback', function () {
    $response = $this->post(route('feedback.store'), [
        'name' => 'Siti Rahmawati',
        'email' => 'siti@example.com',
        'category' => 'tampilan',
        'rating' => 5,
        'message' => 'Tampilan katalog buku sangat rapi dan mudah dibaca di ponsel.',
    ]);

    $response->assertRedirect(route('feedback.index'));
    $response->assertSessionHas('success');

    $feedback = Feedback::where('name', 'Siti Rahmawati')->first();
    expect($feedback)->not->toBeNull();
    expect($feedback->email)->toBe('siti@example.com');
    expect($feedback->category)->toBe('tampilan');
    expect($feedback->rating)->toBe(5);
    expect($feedback->status)->toBe(Feedback::STATUS_UNREAD);
});

test('guest feedback submission without optional email succeeds', function () {
    $response = $this->post(route('feedback.store'), [
        'name' => 'Pengunjung Anonim',
        'email' => '',
        'category' => 'umum',
        'rating' => 4,
        'message' => 'Mohon tambahkan publikasi statistik kecamatan terbaru.',
    ]);

    $response->assertRedirect(route('feedback.index'));
    $this->assertDatabaseHas('feedback', [
        'name' => 'Pengunjung Anonim',
        'email' => null,
        'category' => 'umum',
        'rating' => 4,
    ]);
});

test('guest feedback submission validates fields properly', function () {
    $response = $this->post(route('feedback.store'), [
        'name' => '',
        'email' => 'bukan-email',
        'category' => 'tidak-valid',
        'rating' => 9,
        'message' => 'abc',
    ]);

    $response->assertSessionHasErrors(['name', 'email', 'category', 'rating', 'message']);
});

test('guest and non-admin user cannot access admin feedback routes', function () {
    $feedback = Feedback::factory()->create();

    $this->get(route('admin.feedback.index'))->assertRedirect(route('admin.login'));
    $this->patch(route('admin.feedback.update', $feedback), [
        'status' => Feedback::STATUS_READ,
    ])->assertRedirect(route('admin.login'));
    $this->delete(route('admin.feedback.destroy', $feedback))->assertRedirect(route('admin.login'));

    $this->actingAs($this->organik)->get(route('admin.feedback.index'))->assertForbidden();
});

test('admin can view, search, and filter feedback list', function () {
    Feedback::factory()->create([
        'name' => 'Andi Wijaya',
        'email' => 'andi@example.com',
        'category' => 'fitur',
        'rating' => 5,
        'status' => Feedback::STATUS_UNREAD,
        'message' => 'Fitur pencarian sangat cepat.',
    ]);

    Feedback::factory()->create([
        'name' => 'Rina Kartika',
        'email' => 'rina@example.com',
        'category' => 'koleksi',
        'rating' => 3,
        'status' => Feedback::STATUS_RESOLVED,
        'message' => 'Perlu tambahan data PDRB.',
    ]);

    $response = $this->actingAs($this->admin)->get(route('admin.feedback.index'));
    $response->assertStatus(200);
    $response->assertSee('Andi Wijaya');
    $response->assertSee('Rina Kartika');

    $filtered = $this->actingAs($this->admin)->get(route('admin.feedback.index', [
        'status' => Feedback::STATUS_RESOLVED,
        'category' => 'koleksi',
        'rating' => 3,
        'search' => 'Rina',
    ]));
    $filtered->assertStatus(200);
    $filtered->assertSee('Rina Kartika');
    $filtered->assertDontSee('Andi Wijaya');
});

test('admin can update feedback status and admin note', function () {
    $feedback = Feedback::factory()->create([
        'name' => 'Dian Permata',
        'status' => Feedback::STATUS_UNREAD,
        'reviewed_at' => null,
    ]);

    $response = $this->actingAs($this->admin)->patch(route('admin.feedback.update', $feedback), [
        'status' => Feedback::STATUS_RESOLVED,
        'admin_note' => 'Sudah diperbaiki pada update tampilan terbaru.',
    ]);

    $response->assertRedirect(route('admin.feedback.index'));
    $response->assertSessionHas('success');

    $feedback->refresh();
    expect($feedback->status)->toBe(Feedback::STATUS_RESOLVED);
    expect($feedback->admin_note)->toBe('Sudah diperbaiki pada update tampilan terbaru.');
    expect($feedback->reviewed_at)->not->toBeNull();
});

test('admin can delete feedback entry', function () {
    $feedback = Feedback::factory()->create([
        'name' => 'Feedback Dihapus',
    ]);

    $response = $this->actingAs($this->admin)->delete(route('admin.feedback.destroy', $feedback));

    $response->assertRedirect(route('admin.feedback.index'));
    $response->assertSessionHas('success');
    $this->assertDatabaseMissing('feedback', ['id' => $feedback->id]);
});
