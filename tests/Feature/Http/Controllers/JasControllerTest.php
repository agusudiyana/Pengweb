<?php

use App\Models\Jas;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;

function jasAttributes(array $overrides = []): array
{
    return array_merge([
        'Nama_jas' => 'Jas Formal',
        'foto' => 'gbr.jas1.jpeg',
        'kategori' => 'Formal',
        'Ukuran_jas' => 'S, M, L',
        'Warna_jas' => 'Hitam',
        'Harga_sewa' => 150000,
        'Stok' => 4,
    ], $overrides);
}

test('renders the jas page with records from tb_jas', function () {
    Jas::create(jasAttributes());

    $response = $this->get('/jas');

    $response->assertOk();
    $response->assertSee('Kelola data jas pada tabel');
    $response->assertSee('Jas Formal');
    $response->assertSee('Foto belum tersedia');
});

test('can create, update, and delete a jas record', function () {
    $createResponse = $this->post('/jas', array_merge(
        jasAttributes(['Nama_jas' => 'Jas Baru']),
        ['foto' => UploadedFile::fake()->image('jas-baru.png')]
    ));

    $createResponse->assertRedirect('/jas');
    $this->assertDatabaseHas('tb_jas', ['Nama_jas' => 'Jas Baru']);

    $jas = Jas::query()->where('Nama_jas', 'Jas Baru')->firstOrFail();
    expect($jas->foto)->toStartWith('uploads/jas/');
    expect(is_file(public_path($jas->foto)))->toBeTrue();
    $this->get("/jas/{$jas->id_jas}/edit")->assertOk()->assertSee('Edit Jas #'.$jas->id_jas);
    $this->get('/jas')->assertOk()->assertSee(asset($jas->foto), false);

    $this->put("/jas/{$jas->id_jas}", jasAttributes([
        'Nama_jas' => 'Jas Diperbarui',
        'Stok' => 8,
        'foto' => null,
    ]))->assertRedirect('/jas');
    $this->assertDatabaseHas('tb_jas', [
        'id_jas' => $jas->id_jas,
        'Nama_jas' => 'Jas Diperbarui',
        'Stok' => 8,
    ]);

    $this->delete("/jas/{$jas->id_jas}")->assertRedirect('/jas');
    $this->assertDatabaseMissing('tb_jas', ['id_jas' => $jas->id_jas]);

    $uploadedPath = public_path($jas->foto);

    if (is_file($uploadedPath)) {
        unlink($uploadedPath);
    }
});

test('validates jas fields and searches records', function () {
    $this->from('/jas')->post('/jas', jasAttributes(['Harga_sewa' => -1, 'Stok' => 1.5]))
        ->assertRedirect('/jas')
        ->assertSessionHasErrors(['Harga_sewa', 'Stok']);

    $this->from('/jas')->post('/jas', array_merge(
        jasAttributes([
            'Nama_jas' => 'Jas 2026',
            'Ukuran_jas' => 'XL 2',
        ]),
        ['foto' => UploadedFile::fake()->create('jas.pdf', 10, 'application/pdf')]
    ))
        ->assertRedirect('/jas')
        ->assertSessionHasErrors(['Nama_jas', 'Ukuran_jas', 'foto']);

    Jas::create(jasAttributes(['Nama_jas' => 'Jas Pernikahan', 'kategori' => 'Pernikahan']));
    Jas::create(jasAttributes(['Nama_jas' => 'Jas Wisuda', 'kategori' => 'Wisuda']));

    $this->get('/jas?q=Pernikahan')
        ->assertOk()
        ->assertSee('Jas Pernikahan')
        ->assertDontSee('Jas Wisuda');
});

test('paginates jas records ten per page', function () {
    for ($i = 1; $i <= 12; $i++) {
        Jas::create(jasAttributes(['Nama_jas' => 'Model '.str_pad((string) $i, 2, '0', STR_PAD_LEFT)]));
    }

    $this->get('/jas')
        ->assertOk()
        ->assertSee('Daftar Jas (12)')
        ->assertSee('Halaman 1 dari 2')
        ->assertSee('Model 12')
        ->assertSee('Model 03')
        ->assertDontSee('Model 02');

    $this->get('/jas?page=2')
        ->assertOk()
        ->assertSee('Halaman 2 dari 2')
        ->assertSee('Model 02')
        ->assertSee('Model 01')
        ->assertDontSee('Model 03');
});

test('deletes a jas referenced by an order and preserves the order', function () {
    Schema::create('tb_order', function (Blueprint $table): void {
        $table->increments('id_order');
        $table->integer('id_jas')->nullable();
    });

    $jas = Jas::create(jasAttributes());
    $orderId = \Illuminate\Support\Facades\DB::table('tb_order')->insertGetId(['id_jas' => $jas->id_jas]);

    $this->delete("/jas/{$jas->id_jas}")
        ->assertRedirect('/jas')
        ->assertSessionHas('success');
    $this->assertDatabaseMissing('tb_jas', ['id_jas' => $jas->id_jas]);
    $this->assertDatabaseHas('tb_order', ['id_order' => $orderId, 'id_jas' => null]);
});
