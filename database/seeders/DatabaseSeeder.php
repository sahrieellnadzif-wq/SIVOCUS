<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\EventDivision;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Event Dies Natalis Informatika Ke-1
        $event = Event::updateOrCreate(
            ['slug' => 'dies-natalis-informatika-1'],
            [
                'title' => 'Dies Natalis Informatika Ke-1',
                'description' => 'Peringatan hari jadi Program Studi Informatika yang ke-1 tahun. Terbuka bagi seluruh mahasiswa aktif yang ingin berkontribusi, mengasah softskill, dan berkolaborasi dalam kepanitiaan besar kampus.',
                'registration_start' => now()->subDays(2),
                'registration_end' => now()->addDays(14),
                'announcement_date' => now()->addDays(20),
                'target_quota' => 40,
                'is_active' => true,
            ],
        );

        // 2. Divisi Kepanitiaan
        $divisions = [
            [
                'name' => 'Divisi Acara & Workshop',
                'target_quota' => 12,
                'job_description' => 'Menyusun rundown, mengonsep tema acara, berkoordinasi dengan pemateri workshop, dan memandu jalannya acara hari-H.',
                'special_requirements' => 'Kreatif, komunikatif, mampu menyusun timeline acara.',
            ],
            [
                'name' => 'Divisi Desain, Media & Dokumentasi',
                'target_quota' => 10,
                'job_description' => 'Membuat visual feeds/story Instagram, banner, id card, video teaser, dan dokumentasi foto/video hari-H.',
                'special_requirements' => 'Menguasai Canva, Photoshop, Figma, Premiere Pro, atau CapCut.',
            ],
            [
                'name' => 'Divisi Humas & Sponsorship',
                'target_quota' => 8,
                'job_description' => 'Menghubungi instansi mitra, media partner, serta menjalin komunikasi dengan sponsor dan peserta.',
                'special_requirements' => 'Kemampuan negosiasi dan komunikasi formal yang baik.',
            ],
            [
                'name' => 'Divisi Perlengkapan & Logistik',
                'target_quota' => 6,
                'job_description' => 'Menyiapkan ruangan, soundsystem, proyektor, dekorasi panggung, dan kelengkapan teknis.',
                'special_requirements' => 'Sigap, bertanggung jawab, dan siap bekerja secara tim.',
            ],
            [
                'name' => 'Divisi Konsumsi',
                'target_quota' => 4,
                'job_description' => 'Mengatur menu makanan, snack pemateri, dan distribusi konsumsi peserta serta panitia.',
                'special_requirements' => 'Teliti dan disiplin waktu.',
            ],
        ];

        foreach ($divisions as $div) {
            EventDivision::updateOrCreate(
                [
                    'event_id' => $event->id,
                    'name' => $div['name'],
                ],
                [
                    'target_quota' => $div['target_quota'],
                    'job_description' => $div['job_description'],
                    'special_requirements' => $div['special_requirements'],
                ],
            );
        }

        $this->call(VolunteerEventsSeeder::class);
    }
}
