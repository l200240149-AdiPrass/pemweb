<?php

/**
 * Pengujian fitur inti RuangKampus menggunakan database pengujian terisolasi.
 */


namespace Tests;

use App\Models\Activity;
use App\Models\Category;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class CampusTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create([
            'name' => 'Admin Uji', 'email' => 'admin@example.test', 'password' => 'sandi-uji-bukan-produksi', 'is_admin' => true,
        ]);
    }

    private function eventData(Organization $org): array
    {
        return [
            'name' => 'Pentas Teater', 'organization_id' => $org->id,
            'description' => 'Kegiatan uji', 'starts_on' => today()->addDay()->toDateString(),
            'starts_at' => '09:30', 'location' => 'Aula', 'status' => 'terjadwal',
        ];
    }

    public function test_public_catalog_search_and_details(): void
    {
        $group = Category::create(['name' => 'Seni']);
        $org = Organization::create(['category_id' => $group->id, 'name' => 'UKM Teater', 'description' => 'Profil uji']);
        $event = Activity::create($this->eventData($org));
        $this->get('/')->assertOk()->assertSee('Temukan Ruang')->assertSee('Pentas Teater');
        $this->get('/kategori')->assertOk()->assertSee('Seni');
        $this->get('/organisasi?kategori='.$group->id)->assertOk()->assertSee('UKM Teater');
        $this->get('/organisasi/'.$org->id)->assertOk()->assertSee('Profil uji');
        $this->get('/kegiatan?q=teater&status=terjadwal')->assertOk()->assertSee('Pentas Teater');
        $this->get('/kegiatan?status=selesai')->assertOk()->assertDontSee('Pentas Teater');
        $this->get('/kegiatan/'.$event->id)->assertOk()->assertSee('09:30')->assertSee('Aula')->assertSee('Pamflet belum tersedia');
    }

    public function test_admin_login_and_middleware(): void
    {
        $admin = $this->admin();
        $this->get('/admin')->assertRedirect(route('login'));
        $this->get('/admin/login')->assertOk();
        $this->post('/admin/login', ['email' => $admin->email, 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->post('/admin/login', ['email' => $admin->email, 'password' => 'sandi-uji-bukan-produksi'])->assertRedirect(route('admin.dashboard'));
        $this->get('/admin')->assertOk()->assertSee('Admin Uji');
        $this->post('/admin/logout')->assertRedirect(route('home'));
        $this->assertGuest();
        $admin->update(['is_admin' => false]);
        $this->actingAs($admin)->get('/admin')->assertForbidden();
    }

    public function test_demo_seeder_adds_a_viewable_poster_without_overwriting_records(): void
    {
        Storage::fake('public');
        $this->seed();
        $workshop = Activity::where('name', 'Workshop Desain UI/UX')->firstOrFail();
        $path = $workshop->poster;
        Storage::disk('public')->assertExists($path);
        $this->get('/kegiatan/'.$workshop->id)->assertOk()->assertSee('Perbesar pamflet')->assertSee($path);

        $workshop->update(['location' => 'Lokasi yang sudah diubah']);
        $this->seed();
        $this->assertDatabaseCount('activities', 6);
        $this->assertDatabaseHas('activities', ['id' => $workshop->id, 'location' => 'Lokasi yang sudah diubah', 'poster' => $path]);
    }

    public function test_crud_validates_relations_and_manages_poster_lifecycle(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());
        $this->get('/admin/kategori/tambah')->assertOk();
        $this->post('/admin/kategori', ['name' => 'Seni'])->assertRedirect('/admin/kategori');
        $group = Category::firstOrFail();
        $this->put('/admin/kategori/'.$group->id, ['name' => 'Seni & Budaya'])->assertRedirect();
        $this->post('/admin/organisasi', ['name' => 'Teater'])->assertSessionHasErrors(['category_id', 'description']);
        $profile = ['category_id' => $group->id, 'name' => 'UKM Teater', 'description' => 'Profil uji'];
        $this->post('/admin/organisasi', $profile)->assertRedirect('/admin/organisasi');
        $org = Organization::firstOrFail();
        $this->put('/admin/organisasi/'.$org->id, array_replace($profile, ['name' => 'Teater Kampus']))->assertRedirect();
        $this->delete('/admin/kategori/'.$group->id)->assertSessionHas('warning');
        $data = $this->eventData($org);
        $this->post('/admin/kegiatan', $data + ['poster' => UploadedFile::fake()->create('no.txt')])->assertSessionHasErrors('poster');
        $this->post('/admin/kegiatan', $data + ['poster' => $this->poster()])->assertRedirect('/admin/kegiatan');
        $event = Activity::firstOrFail();
        $firstPath = $event->poster;
        Storage::disk('public')->assertExists($firstPath);
        $this->get('/kegiatan/'.$event->id)->assertOk()->assertSee('Perbesar pamflet');
        $this->get('/admin/kegiatan/'.$event->id.'/edit')->assertOk()->assertSee('Hapus pamflet');
        $this->put('/admin/kegiatan/'.$event->id, $data + ['poster' => $this->poster()])->assertRedirect();
        $secondPath = $event->refresh()->poster;
        Storage::disk('public')->assertMissing($firstPath)->assertExists($secondPath);
        $this->put('/admin/kegiatan/'.$event->id, $data + ['remove_poster' => 1])->assertRedirect();
        $this->assertNull($event->refresh()->poster);
        Storage::disk('public')->assertMissing($secondPath);
        $this->put('/admin/kegiatan/'.$event->id, $data + ['poster' => $this->poster()])->assertRedirect();
        $thirdPath = $event->refresh()->poster;
        $this->get('/admin/kegiatan/'.$event->id.'/hapus')->assertOk()->assertSee('Ya, hapus data');
        $this->assertDatabaseHas('activities', ['id' => $event->id]);
        $this->delete('/admin/kegiatan/'.$event->id)->assertRedirect();
        Storage::disk('public')->assertMissing($thirdPath);
        $this->delete('/admin/organisasi/'.$org->id)->assertRedirect();
        $this->delete('/admin/kategori/'.$group->id)->assertRedirect();
        $this->assertDatabaseCount('activities', 0);
        $this->assertDatabaseCount('organizations', 0);
        $this->assertDatabaseCount('categories', 0);
    }

    private function poster(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('poster.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/J54AAAAASUVORK5CYII='));
    }
}
