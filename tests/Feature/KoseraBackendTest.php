<?php

namespace Tests\Feature;

use App\Models\Kos;
use App\Models\PemilikKos;
use App\Models\Penghuni;
use Database\Seeders\KosSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KoseraBackendTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_with_eloquent_data(): void
    {
        $this->seed(KosSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('Kos Melati Putih')
            ->assertSee('Kos Grand Permata');

        $this->get('/cari?lokasi=Melati&tipe=putra&harga=500000-1000000&fasilitas[]=wifi')
            ->assertOk()
            ->assertSee('Kos Melati Putih')
            ->assertDontSee('Kos Grand Permata');

        $this->get('/cari?harga=1000000-up')
            ->assertOk()
            ->assertSee('Kos Grand Permata')
            ->assertSee('Kos Premium Harmoni');

        $kos = Kos::where('slug', 'kos-melati-putih')->firstOrFail();

        $this->get(route('kos.detail', $kos->id))
            ->assertOk()
            ->assertSee('Kos Melati Putih')
            ->assertSee('Pak Haji Suroso')
            ->assertSee('WiFi')
            ->assertSee('Andi P.');
    }

    public function test_favorit_and_bandingkan_work_with_eloquent(): void
    {
        $this->seed(KosSeeder::class);

        $kosList = Kos::orderBy('id')->take(2)->get();
        $kosA = $kosList[0];
        $kosB = $kosList[1];

        $this->post(route('kos.favorit.toggle', $kosA->id))
            ->assertRedirect();

        $this->get(route('kos.favorit'))
            ->assertOk()
            ->assertSee($kosA->nama);

        $this->post(route('kos.bandingkan.toggle', $kosA->id))->assertRedirect();
        $this->post(route('kos.bandingkan.toggle', $kosB->id))->assertRedirect();

        $this->get(route('kos.bandingkan'))
            ->assertOk()
            ->assertSee($kosA->nama)
            ->assertSee($kosB->nama);
    }

    public function test_guest_is_redirected_to_login_on_pemilik_routes(): void
    {
        $this->get('/pemilik/dashboard')->assertRedirect(route('login'));
        $this->get('/pemilik/penghuni/tambah')->assertRedirect(route('login'));
    }

    public function test_register_login_and_crud_penghuni_end_to_end(): void
    {
        // 1. Register pemilik baru
        $this->post(route('register.post'), [
            'nama'                  => 'Budi Pemilik',
            'email'                 => 'budi.pemilik@example.com',
            'no_wa'                 => '081234567890',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect(route('pemilik.dashboard'));

        $this->assertAuthenticated('pemilik');
        $pemilik = PemilikKos::where('email', 'budi.pemilik@example.com')->firstOrFail();

        // Guest middleware redirects authenticated pemilik to dashboard
        $this->get(route('login'))->assertRedirect(route('pemilik.dashboard'));

        // Dashboard renders logged-in pemilik name
        $this->get(route('pemilik.dashboard'))
            ->assertOk()
            ->assertSee('Budi Pemilik');

        // 2. Tambah penghuni
        $jatuhTempo = now()->addDays(10)->toDateString();
        $this->post(route('pemilik.penghuni.store'), [
            'kamar'       => 'A-01',
            'nama'        => 'Raka Pratama',
            'whatsapp'    => '081299988877',
            'harga'       => 850000,
            'jatuh_tempo' => $jatuhTempo,
        ])->assertRedirect(route('pemilik.dashboard'));

        $penghuni = Penghuni::where('pemilik_id', $pemilik->id)->firstOrFail();
        $this->assertEquals('Raka Pratama', $penghuni->nama);
        $this->assertEquals('lunas', $penghuni->status_bayar);

        // 3. Kamar detail renders with Eloquent
        $this->get(route('pemilik.kamar.detail', $penghuni->id))
            ->assertOk()
            ->assertSee('Raka Pratama')
            ->assertSee('A-01');

        // 4. Edit form & update
        $this->get(route('pemilik.penghuni.edit', $penghuni->id))
            ->assertOk()
            ->assertSee('Raka Pratama');

        $this->put(route('pemilik.penghuni.update', $penghuni->id), [
            'kamar'       => 'A-02',
            'nama'        => 'Raka Wijaya',
            'whatsapp'    => '081299988877',
            'harga'       => 900000,
            'jatuh_tempo' => now()->subDays(3)->toDateString(),
        ])->assertRedirect(route('pemilik.dashboard'));

        $penghuni->refresh();
        $this->assertEquals('Raka Wijaya', $penghuni->nama);
        $this->assertEquals('A-02', $penghuni->nomor_kamar);

        // 5. Simulate nunggak -> dashboard & tandai lunas
        $penghuni->update(['status_bayar' => 'nunggak']);
        $this->get(route('pemilik.dashboard'))
            ->assertOk()
            ->assertSee('NUNGGAK 3 HARI!');

        $this->patch(route('pemilik.penghuni.lunas', $penghuni->id))
            ->assertRedirect(route('pemilik.dashboard'));

        $this->assertEquals('lunas', $penghuni->fresh()->status_bayar);

        // 6. Konfirmasi hapus & destroy
        $this->get(route('pemilik.penghuni.confirm-delete', $penghuni->id))
            ->assertOk()
            ->assertSee('Raka Wijaya');

        $this->delete(route('pemilik.penghuni.destroy', $penghuni->id))
            ->assertRedirect(route('pemilik.dashboard'));

        $this->assertDatabaseMissing('penghuni', ['id' => $penghuni->id]);

        // 7. Logout & login ulang
        $this->post(route('logout'))->assertRedirect(route('beranda'));
        $this->assertGuest('pemilik');

        $this->post(route('login.post'), [
            'email'    => 'budi.pemilik@example.com',
            'password' => 'secret123',
        ])->assertRedirect(route('pemilik.dashboard'));

        $this->assertAuthenticated('pemilik');
    }
}
