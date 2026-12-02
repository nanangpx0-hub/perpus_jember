<?php

test('footer highlights only the active page link in yellow', function (string $routeName, string $expectedActiveLabel) {
    $links = [
        'Beranda' => route('home'),
        'Daftar Katalog' => route('katalog.index'),
        'Berita & Kegiatan' => route('berita.index'),
        'Feedback Website' => route('feedback.index'),
    ];

    $response = $this->get(route($routeName));

    $response->assertStatus(200);

    foreach ($links as $label => $url) {
        if ($label === $expectedActiveLabel) {
            $response->assertSee(
                '<a href="'.$url.'" class="hover:text-white transition font-semibold text-yellow-300">'.$label.'</a>',
                false
            );
        } else {
            $response->assertSee(
                '<a href="'.$url.'" class="hover:text-white transition">'.$label.'</a>',
                false
            );
        }
    }
})->with([
    'beranda (home)' => ['home', 'Beranda'],
    'beranda (landing)' => ['landing', 'Beranda'],
    'daftar katalog' => ['katalog.index', 'Daftar Katalog'],
    'berita dan kegiatan' => ['berita.index', 'Berita & Kegiatan'],
    'feedback website' => ['feedback.index', 'Feedback Website'],
]);

test('footer displays static bps information without relying on database settings', function () {
    $response = $this->get(route('home'));

    $response->assertStatus(200);
    $response->assertSee('Jl. Cendrawasih No. 20 Jember, East Java');
    $response->assertSee('(62-331) 487642');
    $response->assertSee('bps3509@bps.go.id');
    $response->assertSee('08.00 – 16.00 WIB');
    $response->assertSee('08.00 – 16.30 WIB');
});
