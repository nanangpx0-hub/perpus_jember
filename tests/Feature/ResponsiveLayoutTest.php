<?php

test('compiled css defines mobile-first site-width without invalid min arithmetic', function () {
    $manifestPath = public_path('build/manifest.json');
    expect(file_exists($manifestPath))->toBeTrue();

    $manifest = json_decode(file_get_contents($manifestPath), true);
    $cssRelativePath = $manifest['resources/css/app.css']['file'] ?? null;
    expect($cssRelativePath)->not->toBeNull();

    $cssPath = public_path('build/'.$cssRelativePath);
    expect(file_exists($cssPath))->toBeTrue();

    $compiledCss = file_get_contents($cssPath);

    expect($compiledCss)
        ->toContain('.site-width{width:calc(100% - 28px);margin-inline:auto}')
        ->toContain('@media(min-width:640px){.site-width{width:calc(100% - 48px)}}')
        ->toContain('@media(min-width:1024px){.site-width{width:calc(100% - 64px);max-width:1280px}}')
        ->toContain('@media(min-width:1280px){.site-width{width:calc(100% - 80px);max-width:1440px}}')
        ->toContain('@media(min-width:1536px){.site-width{width:calc(100% - 112px);max-width:1720px}}')
        ->toContain('@media(min-width:1920px){.site-width{width:calc(100% - 160px);max-width:1760px}}')
        ->toContain('@media(min-width:2560px){.site-width{width:calc(100% - 240px);max-width:2000px}}')
        ->not->toContain('min(1720px,100% - 112px)');
});

test('source stylesheets define site-width only once inside app css components layer', function () {
    $appCss = file_get_contents(resource_path('css/app.css'));
    $styleCss = file_get_contents(resource_path('css/style.css'));

    expect($appCss)
        ->toContain('@layer components')
        ->toContain('.site-width')
        ->toContain('margin-inline: auto;');

    expect($styleCss)->not->toContain('.site-width');
});

test('public pages render site-width and 2xl responsive container adjustments', function () {
    $home = $this->get(route('home'));
    $home->assertOk()
        ->assertSee('site-width')
        ->assertSee('inset-x-0 top-0 -z-10 h-[560px] w-full', false)
        ->assertSee('2xl:max-w-3xl', false)
        ->assertSee('2xl:max-w-2xl', false)
        ->assertSee('2xl:max-w-sm', false);

    $this->get(route('katalog.index'))
        ->assertOk()
        ->assertSee('site-width')
        ->assertSee('2xl:max-w-5xl', false);

    $this->get(route('berita.index'))
        ->assertOk()
        ->assertSee('site-width')
        ->assertSee('2xl:max-w-4xl', false);

    $this->get(route('feedback.index'))
        ->assertOk()
        ->assertSee('site-width')
        ->assertSee('2xl:max-w-4xl', false);
});
