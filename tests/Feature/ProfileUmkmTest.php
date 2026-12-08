<?php

use App\Models\ProfileUmkm;
use App\Models\User;

it('shows existing sectors as suggestions when adding a profile', function (): void {
    $pesertaMagang = User::factory()->create(['role' => 'peserta_magang']);
    ProfileUmkm::query()->create([
        'nama_umkm' => 'Warung Nusantara',
        'sektor' => 'Kuliner',
        'nama_pemilik' => 'Siti',
        'lokasi' => 'Jakarta',
        'no_hp' => '08123456789',
        'jumlah_karyawan' => 3,
    ]);

    $response = $this->actingAs($pesertaMagang)->get(route('profile-umkm.create'));

    $response->assertSee('<datalist id="sektor-options">', false);
    $response->assertSee('<option value="Kuliner">', false);
    $response->assertSee('Pilih sektor yang sudah ada atau ketik sektor baru.');
});

it('saves a profile with a sector that is not already in use', function (): void {
    $pesertaMagang = User::factory()->create(['role' => 'peserta_magang']);

    $response = $this->actingAs($pesertaMagang)->post(route('profile-umkm.store'), [
        'nama_umkm' => 'Studio Anyam',
        'sektor' => 'Kerajinan Bambu',
        'nama_pemilik' => 'Budi',
        'lokasi' => 'Bandung',
        'no_hp' => '08123456780',
        'jumlah_karyawan' => 2,
    ]);

    $response->assertRedirect(route('profile-umkm.create'));
    $this->assertDatabaseHas('profile_umkm', [
        'nama_umkm' => 'Studio Anyam',
        'sektor' => 'Kerajinan Bambu',
    ]);
});
