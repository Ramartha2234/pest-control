<?php

use App\Models\Pemesanan;
use App\Models\Teknisi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('admin can view list of technicians', function () {
    $admin = User::factory()->create();
    Teknisi::factory()->create(['nama' => 'Supriyadi']);

    $this->actingAs($admin)
        ->get('/admin/teknisi')
        ->assertSuccessful()
        ->assertSee('Supriyadi')
        ->assertSee('modal-delete-teknisi')
        ->assertSee('Konfirmasi Hapus Teknisi');
});

test('admin can access create technician page', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->get('/admin/teknisi/create')
        ->assertSuccessful()
        ->assertSee('Tambah Teknisi Baru')
        ->assertSee('Simpan Teknisi &amp; Akun', false)
        ->assertSee('Konfirmasi Tambah Teknisi Baru')
        ->assertSee('Ya, Tambahkan Teknisi');
});

test('admin can access edit technician page and see confirmation modal', function () {
    $admin = User::factory()->create();
    $teknisi = Teknisi::factory()->create(['nama' => 'Joni Setiawan']);

    $this->actingAs($admin)
        ->get("/admin/teknisi/{$teknisi->id}/edit")
        ->assertSuccessful()
        ->assertSee('Edit Data Teknisi')
        ->assertSee('Simpan Perubahan')
        ->assertSee('modal-confirm-edit-teknisi')
        ->assertSee('Konfirmasi Simpan Perubahan')
        ->assertSee('Ya, Simpan Perubahan');
});

test('admin can store new technician successfully', function () {
    $admin = User::factory()->create();

    $response = $this->actingAs($admin)
        ->post('/admin/teknisi', [
            'nama' => 'Deden Kurnia',
            'no_telp' => '08988887777',
            'is_active' => '1',
        ]);

    $response->assertRedirect(route('admin.teknisi.index'));
    expect(Teknisi::count())->toBe(1);

    $teknisi = Teknisi::first();
    expect($teknisi->nama)->toBe('Deden Kurnia');
    expect($teknisi->is_active)->toBeTrue();
});

test('admin can update technician data successfully', function () {
    $admin = User::factory()->create();
    $teknisi = Teknisi::factory()->create(['nama' => 'Lama']);

    $response = $this->actingAs($admin)
        ->put("/admin/teknisi/{$teknisi->id}", [
            'nama' => 'Baru',
            'no_telp' => '081211112222',
            'is_active' => '0',
        ]);

    $response->assertRedirect(route('admin.teknisi.index'));
    $teknisi->refresh();
    expect($teknisi->nama)->toBe('Baru');
    expect($teknisi->is_active)->toBeFalse();
});

test('admin can delete technician who has no orders', function () {
    $admin = User::factory()->create();
    $teknisi = Teknisi::factory()->create();

    $response = $this->actingAs($admin)
        ->delete("/admin/teknisi/{$teknisi->id}");

    $response->assertRedirect(route('admin.teknisi.index'));
    expect(Teknisi::count())->toBe(0);
});

test('admin cannot delete technician who has orders and status is updated to inactive', function () {
    $admin = User::factory()->create();
    $teknisi = Teknisi::factory()->create(['is_active' => true]);
    Pemesanan::factory()->create(['teknisi_id' => $teknisi->id]);

    $response = $this->actingAs($admin)
        ->delete("/admin/teknisi/{$teknisi->id}");

    $response->assertRedirect(route('admin.teknisi.index'));
    $teknisi->refresh();
    expect($teknisi->is_active)->toBeFalse();
    expect(Teknisi::count())->toBe(1);
});

test('admin can store new technician with custom email and password', function () {
    $admin = User::factory()->create();

    $response = $this->actingAs($admin)
        ->post('/admin/teknisi', [
            'nama' => 'Ahmad Teknisi',
            'email' => 'ahmad@ambius.com',
            'no_telp' => '081233445566',
            'password' => 'secret123',
            'is_active' => '1',
        ]);

    $response->assertRedirect(route('admin.teknisi.index'));

    $teknisi = Teknisi::where('email', 'ahmad@ambius.com')->first();
    expect($teknisi)->not->toBeNull();
    expect($teknisi->nama)->toBe('Ahmad Teknisi');
    expect(Hash::check('secret123', $teknisi->password))->toBeTrue();

    // Verify technician can login with custom credentials
    $loginResponse = $this->post('/login', [
        'email' => 'ahmad@ambius.com',
        'password' => 'secret123',
    ]);
    $loginResponse->assertRedirect(route('teknisi.dashboard'));
    expect(auth()->id())->toBe($teknisi->id_pengguna);
});

test('technician created without password defaults to password', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->post('/admin/teknisi', [
            'nama' => 'Bambang',
            'email' => 'bambang@ambius.com',
            'no_telp' => '081299881122',
            'password' => '',
            'is_active' => '1',
        ]);

    $teknisi = Teknisi::where('email', 'bambang@ambius.com')->first();
    expect($teknisi)->not->toBeNull();
    expect(Hash::check('password', $teknisi->password))->toBeTrue();
});

test('admin can see technician email in list table', function () {
    $admin = User::factory()->create();
    $teknisi = Teknisi::factory()->create([
        'nama' => 'Rahmat Hidayat',
        'email' => 'rahmat.hidayat@ambius.com',
    ]);

    $this->actingAs($admin)
        ->get('/admin/teknisi')
        ->assertSuccessful()
        ->assertSee('Email (Akun Login)')
        ->assertSee('rahmat.hidayat@ambius.com');
});

test('admin can update technician email and password', function () {
    $admin = User::factory()->create();
    $teknisi = Teknisi::factory()->create([
        'nama' => 'Asep',
        'email' => 'asep.lama@ambius.com',
    ]);

    $response = $this->actingAs($admin)
        ->put("/admin/teknisi/{$teknisi->id}", [
            'nama' => 'Asep Permana',
            'email' => 'asep.baru@ambius.com',
            'no_telp' => '081277665544',
            'password' => 'newpassword123',
            'is_active' => '1',
        ]);

    $response->assertRedirect(route('admin.teknisi.index'));

    $teknisi->refresh();
    expect($teknisi->nama)->toBe('Asep Permana');
    expect($teknisi->email)->toBe('asep.baru@ambius.com');
    expect(Hash::check('newpassword123', $teknisi->password))->toBeTrue();
});
