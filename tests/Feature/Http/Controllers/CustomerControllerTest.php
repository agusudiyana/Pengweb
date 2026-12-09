<?php

use App\Models\Customer;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

test('renders the customer list page', function () {
    Customer::create([
        'nama_customer' => 'Budi Santoso',
        'no_hp' => '081234567890',
        'KTP' => '5171012345678901',
    ]);

    $response = $this->get('/customers');

    $response->assertOk();
    $response->assertSee('Data Customer');
    $response->assertSee('Budi Santoso');
    $response->assertSee('081234567890');
});

test('can create a new customer', function () {
    $response = $this->post('/customers', [
        'nama_customer' => 'Andi Wijaya',
        'no_hp' => '089876543210',
        'KTP' => '5171099988877766',
    ]);

    $response->assertRedirect('/customers');
    $this->assertDatabaseHas('tb_customer', [
        'nama_customer' => 'Andi Wijaya',
        'no_hp' => '089876543210',
        'KTP' => '5171099988877766',
    ]);
});

test('validates required customer fields', function () {
    $response = $this->from('/customers')->post('/customers', [
        'nama_customer' => '',
        'no_hp' => '',
    ]);

    $response->assertRedirect('/customers');
    $response->assertSessionHasErrors(['nama_customer', 'no_hp']);
});

test('can edit and update an existing customer', function () {
    $customer = Customer::create([
        'nama_customer' => 'Nama Lama',
        'no_hp' => '0811111111',
        'KTP' => '111122223333',
    ]);

    $editResponse = $this->get("/customers/{$customer->id_customer}/edit");
    $editResponse->assertOk();
    $editResponse->assertSee('Edit Customer #'.$customer->id_customer);
    $editResponse->assertSee('Nama Lama');

    $updateResponse = $this->put("/customers/{$customer->id_customer}", [
        'nama_customer' => 'Nama Baru',
        'no_hp' => '0822222222',
        'KTP' => '444455556666',
    ]);

    $updateResponse->assertRedirect('/customers');
    $this->assertDatabaseHas('tb_customer', [
        'id_customer' => $customer->id_customer,
        'nama_customer' => 'Nama Baru',
        'no_hp' => '0822222222',
        'KTP' => '444455556666',
    ]);
});

test('can delete a customer', function () {
    $customer = Customer::create([
        'nama_customer' => 'Hapus Saya',
        'no_hp' => '0833333333',
        'KTP' => null,
    ]);

    $response = $this->delete("/customers/{$customer->id_customer}");

    $response->assertRedirect('/customers');
    $this->assertDatabaseMissing('tb_customer', [
        'id_customer' => $customer->id_customer,
    ]);
});

test('can search customers by keyword', function () {
    Customer::create([
        'nama_customer' => 'Rina Permata',
        'no_hp' => '081200001111',
        'KTP' => 'KTP-RINA',
    ]);

    Customer::create([
        'nama_customer' => 'Joko Susilo',
        'no_hp' => '081299998888',
        'KTP' => 'KTP-JOKO',
    ]);

    $response = $this->get('/customers?q=Rina');

    $response->assertOk();
    $response->assertSee('Rina Permata');
    $response->assertDontSee('Joko Susilo');
});

test('can view customer detail page without edit button or list', function () {
    $customer = Customer::create([
        'nama_customer' => 'Dewi Lestari',
        'no_hp' => '081355566677',
        'KTP' => '5171088877766655',
    ]);

    $response = $this->get("/customers/{$customer->id_customer}");

    $response->assertOk();
    $response->assertSee('Detail Customer #'.$customer->id_customer);
    $response->assertSee('Dewi Lestari');
    $response->assertSee('081355566677');
    $response->assertSee('5171088877766655');
    $response->assertDontSee('Tambah Customer');
    $response->assertDontSee('Daftar Customer');
    $response->assertDontSee("/customers/{$customer->id_customer}/edit");
});

test('returns 404 when customer does not exist', function () {
    $this->get('/customers/999999')->assertNotFound();
    $this->get('/customers/999999/edit')->assertNotFound();
    $this->put('/customers/999999', [
        'nama_customer' => 'Test',
        'no_hp' => '08123',
    ])->assertNotFound();
    $this->delete('/customers/999999')->assertNotFound();
});

test('paginates customers with 10 records per page', function () {
    for ($i = 1; $i <= 15; $i++) {
        Customer::create([
            'nama_customer' => sprintf('Pelanggan %02d', $i),
            'no_hp' => '08120000'.str_pad((string) $i, 2, '0', STR_PAD_LEFT),
            'KTP' => null,
        ]);
    }

    $pageOne = $this->get('/customers');
    $pageOne->assertOk();
    $pageOne->assertSee('Pelanggan 15');
    $pageOne->assertSee('Pelanggan 06');
    $pageOne->assertDontSee('Pelanggan 05');
    $pageOne->assertSee('Halaman 1 dari 2 (Total 15 data)');

    $pageTwo = $this->get('/customers?page=2');
    $pageTwo->assertOk();
    $pageTwo->assertSee('Pelanggan 05');
    $pageTwo->assertSee('Pelanggan 01');
    $pageTwo->assertDontSee('Pelanggan 06');
    $pageTwo->assertSee('Halaman 2 dari 2 (Total 15 data)');
});

test('can upload ktp image when creating customer', function () {
    $file = UploadedFile::fake()->image('ktp-test.png');

    $response = $this->post('/customers', [
        'nama_customer' => 'Pelanggan Foto',
        'no_hp' => '081234500000',
        'ktp_file' => $file,
    ]);

    $response->assertRedirect('/customers');

    $customer = Customer::where('nama_customer', 'Pelanggan Foto')->first();
    expect($customer)->not->toBeNull();
    expect($customer->KTP)->toStartWith('uploads/identitas/');

    $uploadedPath = public_path((string) $customer->KTP);
    expect(is_file($uploadedPath))->toBeTrue();

    if (is_file($uploadedPath)) {
        unlink($uploadedPath);
    }
});

test('can delete customer along with linked orders and returns', function () {
    Schema::create('tb_order', function (Blueprint $table): void {
        $table->integer('id_order', true);
        $table->integer('id_customer');
    });
    Schema::create('tb_detail_transaksi', function (Blueprint $table): void {
        $table->integer('id_detail', true);
        $table->integer('id_order');
    });
    Schema::create('tb_pengembalian', function (Blueprint $table): void {
        $table->integer('id_pengembalian', true);
        $table->integer('id_order');
    });

    $customer = Customer::create([
        'nama_customer' => 'Customer Order',
        'no_hp' => '08123456789',
        'KTP' => null,
    ]);

    $orderId = DB::table('tb_order')->insertGetId([
        'id_customer' => $customer->id_customer,
    ]);
    DB::table('tb_detail_transaksi')->insert(['id_order' => $orderId]);
    DB::table('tb_pengembalian')->insert(['id_order' => $orderId]);

    $response = $this->delete("/customers/{$customer->id_customer}");

    $response->assertRedirect('/customers');
    $response->assertSessionHas('success');
    $this->assertDatabaseMissing('tb_customer', ['id_customer' => $customer->id_customer]);
    $this->assertDatabaseMissing('tb_order', ['id_order' => $orderId]);
    $this->assertDatabaseMissing('tb_detail_transaksi', ['id_order' => $orderId]);
    $this->assertDatabaseMissing('tb_pengembalian', ['id_order' => $orderId]);
});

test('rejects numbers or symbols in customer name', function () {
    $response = $this->from('/customers')->post('/customers', [
        'nama_customer' => 'Budi 123',
        'no_hp' => '081234567890',
    ]);

    $response->assertRedirect('/customers');
    $response->assertSessionHasErrors('nama_customer');
});

test('rejects letters in phone number and ktp number', function () {
    $response = $this->from('/customers')->post('/customers', [
        'nama_customer' => 'Budi Santoso',
        'no_hp' => '0812abc',
        'KTP' => 'KTP123abc',
    ]);

    $response->assertRedirect('/customers');
    $response->assertSessionHasErrors(['no_hp', 'KTP']);
});

test('rejects non-image files such as pdf for ktp photo upload', function () {
    $pdf = UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf');

    $response = $this->from('/customers')->post('/customers', [
        'nama_customer' => 'Budi Santoso',
        'no_hp' => '081234567890',
        'ktp_file' => $pdf,
    ]);

    $response->assertRedirect('/customers');
    $response->assertSessionHasErrors('ktp_file');
});
