<?php

/**
 * Seeder data contoh. Membuat akun admin, kategori, organisasi, dan kegiatan contoh; satu kegiatan juga diberi pamflet contoh.
 */

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Category;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun admin otomatis (dengan status is_admin = true)
        User::updateOrCreate(
            ['email' => 'admin@ruangkampus.com'],
            [
                'name' => 'Admin',
                'password' => 'admin12345678',
                'is_admin' => true,
            ]
        );

        $entries = [
            ['Organisasi Mahasiswa', 'BEM Universitas', 'Wadah aspirasi dan kolaborasi mahasiswa di tingkat universitas.', 'Dialog Kampus: Suara Mahasiswa', 5, 'Aula Rektorat', 'Ruang dialog terbuka untuk membahas ide, aspirasi, dan masa depan kampus.'],
            ['Seni & Budaya', 'UKM Seni Ruang Kreasi', 'Komunitas untuk berkarya dan berekspresi melalui seni pertunjukan dan visual.', 'Pentas Seni: Ekspresi Nusantara', 9, 'Gedung Kesenian', 'Panggung untuk menikmati musik, tari, dan karya seni dari berbagai daerah di Indonesia.'],
            ['Olahraga', 'UKM Olahraga Kampus', 'Komunitas olahraga rekreatif dan kompetitif bagi mahasiswa.', 'Turnamen Futsal Antar Fakultas', 14, 'GOR Kampus', 'Pertandingan persahabatan antarfakultas untuk merayakan sportivitas dan kebersamaan.'],
            ['Akademik & Riset', 'Himpunan Mahasiswa Informatika', 'Ruang belajar dan berjejaring bagi mahasiswa informatika.', 'Workshop Desain UI/UX', 3, 'Lab Komputer 2', 'Kenali dasar desain antarmuka dan praktikkan cara menyusun prototipe dari ide sederhana.'],
            ['Sosial & Lingkungan', 'Komunitas Kampus Hijau', 'Inisiatif mahasiswa untuk membangun kebiasaan ramah lingkungan.', 'Aksi Bersih Kampus', 18, 'Taman Tengah Kampus', 'Kegiatan bersama untuk merawat ruang publik dan mengenal pemilahan sampah.'],
            ['Minat & Bakat', 'UKM Fotografi Lensa', 'Ruang belajar komposisi, pencahayaan, dan cerita visual.', 'Kelas Dasar Fotografi', 24, 'Ruang Kreatif', 'Kelas eksplorasi komposisi visual dan pemanfaatan cahaya alami.'],
        ];

        foreach ($entries as [$category, $name, $profile, $event, $offset, $location, $description]) {
            $group = Category::firstOrCreate(['name' => $category]);
            $org = Organization::firstOrCreate(['name' => $name], ['category_id' => $group->id, 'description' => $profile]);
            $activity = Activity::firstOrNew(['name' => $event, 'organization_id' => $org->id], [
                'description' => $description, 'starts_on' => today()->addDays($offset), 'starts_at' => '09:00', 'location' => $location, 'status' => 'terjadwal',
            ]);
            if ($activity->exists) {
                continue;
            }
            if ($event === 'Workshop Desain UI/UX') {
                $path = 'pamflet/'.Str::uuid().'.png';
                $image = file_get_contents(__DIR__.'/assets/workshop-ui-ux.png');
                if ($image === false || !Storage::disk('public')->put($path, $image)) {
                    throw new RuntimeException('Pamflet contoh gagal disimpan ke Laravel Storage.');
                }
                $activity->poster = $path;
            }
            $activity->save();
        }
    }
}
