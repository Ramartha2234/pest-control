<?php

use App\Models\TarifArea;
use App\Models\TarifLayanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admin can view list of tarif and sees delete and edit area confirmation modals', function () {
    $admin = User::factory()->create();
    $tarif = TarifLayanan::create([
        'jenis_layanan' => 'Pengendalian Tikus',
        'tarif_dasar' => 350000,
        'satuan' => 'titik',
        'status_aktif' => true,
    ]);

    $this->actingAs($admin)
        ->get('/admin/tarif')
        ->assertSuccessful()
        ->assertSee('Pengendalian Tikus')
        ->assertSee('modal-delete-tarif')
        ->assertSee('Konfirmasi Hapus Tarif Layanan')
        ->assertSee('modalConfirmEditArea')
        ->assertSee('Konfirmasi Perubahan Tarif Area');
});

test('admin can access create tarif page and sees confirmation modal', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->get('/admin/tarif/create')
        ->assertSuccessful()
        ->assertSee('Formulir Tarif Layanan Baru')
        ->assertSee('Simpan Tarif Baru')
        ->assertSee('modal-confirm-tarif')
        ->assertSee('Konfirmasi Tambah Tarif Layanan');
});

test('admin can store new tarif successfully', function () {
    $admin = User::factory()->create();

    $response = $this->actingAs($admin)
        ->post('/admin/tarif', [
            'jenis_layanan' => 'Pengendalian Nyamuk Fogging',
            'jenis_properti' => 'Rumah Tinggal',
            'nama_paket' => 'Paket Komplit',
            'tarif_dasar' => 500000,
            'satuan' => 'm2',
            'status_aktif' => 1,
        ]);

    $response->assertRedirect(route('admin.tarif.index'));
    expect(TarifLayanan::where('jenis_layanan', 'Pengendalian Nyamuk Fogging')->exists())->toBeTrue();
});

test('admin can access edit tarif page and sees confirmation modal', function () {
    $admin = User::factory()->create();
    $tarif = TarifLayanan::create([
        'jenis_layanan' => 'Pengendalian Rayap',
        'tarif_dasar' => 1500000,
        'satuan' => 'm2',
        'status_aktif' => true,
    ]);

    $this->actingAs($admin)
        ->get("/admin/tarif/{$tarif->id_tarif}/edit")
        ->assertSuccessful()
        ->assertSee('Edit Tarif Layanan')
        ->assertSee('Simpan Perubahan')
        ->assertSee('modal-confirm-edit-tarif')
        ->assertSee('Konfirmasi Simpan Perubahan');
});

test('admin can update tarif successfully', function () {
    $admin = User::factory()->create();
    $tarif = TarifLayanan::create([
        'jenis_layanan' => 'Layanan Lama',
        'tarif_dasar' => 1000000,
        'satuan' => 'm2',
        'status_aktif' => true,
    ]);

    $response = $this->actingAs($admin)
        ->put("/admin/tarif/{$tarif->id_tarif}", [
            'jenis_layanan' => 'Layanan Diperbarui',
            'tarif_dasar' => 1200000,
            'satuan' => 'm2',
            'status_aktif' => 1,
        ]);

    $response->assertRedirect(route('admin.tarif.index'));
    $tarif->refresh();
    expect($tarif->jenis_layanan)->toBe('Layanan Diperbarui');
    expect((int) $tarif->tarif_dasar)->toBe(1200000);
});

test('admin can delete or deactivate tarif successfully', function () {
    $admin = User::factory()->create();
    $tarif = TarifLayanan::create([
        'jenis_layanan' => 'Tarif Hapus',
        'tarif_dasar' => 500000,
        'satuan' => 'm2',
        'status_aktif' => true,
    ]);

    $response = $this->actingAs($admin)
        ->delete("/admin/tarif/{$tarif->id_tarif}");

    $response->assertRedirect(route('admin.tarif.index'));
    $tarif->refresh();
    expect($tarif->status_aktif)->toBeFalse();
});

test('admin can update tarif area successfully', function () {
    $admin = User::factory()->create();
    $area = TarifArea::firstOrCreate(
        ['kode_area' => 'OUTDOOR'],
        [
            'nama_area' => 'Outdoor (Luar Ruangan)',
            'biaya_tambahan' => 100000,
            'status_aktif' => true,
        ]
    );

    $response = $this->actingAs($admin)
        ->put("/admin/tarif-area/{$area->id_tarif_area}", [
            'nama_area' => 'Outdoor Area Khusus',
            'biaya_tambahan' => 150000,
            'keterangan' => 'Halaman & Kebun',
            'status_aktif' => 1,
        ]);

    $response->assertRedirect(route('admin.tarif.index'));
    $area->refresh();
    expect($area->nama_area)->toBe('Outdoor Area Khusus');
    expect((int) $area->biaya_tambahan)->toBe(150000);
});
