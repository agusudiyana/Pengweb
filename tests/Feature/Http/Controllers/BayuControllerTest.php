<?php

test('renders the Bayu Laravel page', function () {
    $response = $this->get('/bayu');

    $response->assertOk();
    $response->assertSee('Selamat Datang');
    $response->assertSee('Ini adalah halaman Laravel Bayu');
    $response->assertSee('/customers');
});
