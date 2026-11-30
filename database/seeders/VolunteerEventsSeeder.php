<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\EventDivision;
use Illuminate\Database\Seeder;

class VolunteerEventsSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'title' => 'Informatics Fair',
                'slug' => 'informatics-fair',
                'description' => 'Pameran karya, teknologi, dan inovasi mahasiswa Informatika. Bergabunglah untuk membantu menghadirkan pengalaman fair yang seru dan inspiratif.',
                'target_quota' => 30,
                'divisions' => [
                    ['name' => 'Acara & Kompetisi', 'target_quota' => 10, 'job_description' => 'Menyiapkan rangkaian acara, kompetisi, dan alur kegiatan.', 'special_requirements' => 'Komunikatif dan terorganisir.'],
                    ['name' => 'Publikasi & Dokumentasi', 'target_quota' => 10, 'job_description' => 'Mempromosikan acara dan mendokumentasikan kegiatan.', 'special_requirements' => 'Tertarik pada desain atau fotografi.'],
                    ['name' => 'Perlengkapan & Registrasi', 'target_quota' => 10, 'job_description' => 'Menyiapkan area pameran dan membantu registrasi pengunjung.', 'special_requirements' => 'Teliti dan siap bekerja dalam tim.'],
                ],
            ],
            [
                'title' => 'Seminar Teknologi dan Artificial Intelligence',
                'slug' => 'seminar-teknologi-ai',
                'description' => 'Seminar kampus untuk mengenal perkembangan teknologi dan kecerdasan buatan bersama praktisi dan komunitas.',
                'target_quota' => 24,
                'divisions' => [
                    ['name' => 'Acara & Pembicara', 'target_quota' => 8, 'job_description' => 'Mengatur susunan acara dan koordinasi narasumber.', 'special_requirements' => 'Komunikatif dan disiplin.'],
                    ['name' => 'Humas & Registrasi', 'target_quota' => 8, 'job_description' => 'Mengelola informasi peserta dan meja registrasi.', 'special_requirements' => 'Ramah dan teliti.'],
                    ['name' => 'Media & Dokumentasi', 'target_quota' => 8, 'job_description' => 'Menyiapkan publikasi dan dokumentasi seminar.', 'special_requirements' => 'Tertarik pada konten digital.'],
                ],
            ],
            [
                'title' => 'Kompetisi Coding Kampus',
                'slug' => 'kompetisi-coding-kampus',
                'description' => 'Kompetisi pemrograman untuk mengasah pemecahan masalah, kolaborasi, dan kreativitas mahasiswa.',
                'target_quota' => 20,
                'divisions' => [
                    ['name' => 'Teknis & Soal', 'target_quota' => 7, 'job_description' => 'Mendukung kebutuhan teknis dan alur perlombaan.', 'special_requirements' => 'Memahami dasar pemrograman.'],
                    ['name' => 'Acara & Peserta', 'target_quota' => 7, 'job_description' => 'Membantu koordinasi peserta dan jalannya kompetisi.', 'special_requirements' => 'Komunikatif dan cekatan.'],
                    ['name' => 'Publikasi & Dokumentasi', 'target_quota' => 6, 'job_description' => 'Membuat informasi lomba dan dokumentasi kegiatan.', 'special_requirements' => 'Tertarik pada media kreatif.'],
                ],
            ],
            [
                'title' => 'Workshop UI/UX dan Pengembangan Web',
                'slug' => 'workshop-ui-ux-web',
                'description' => 'Workshop praktik untuk mengenal desain antarmuka, pengalaman pengguna, dan dasar pengembangan web.',
                'target_quota' => 24,
                'divisions' => [
                    ['name' => 'Acara & Mentor', 'target_quota' => 8, 'job_description' => 'Mendukung mentor dan menyusun alur workshop.', 'special_requirements' => 'Teliti dan komunikatif.'],
                    ['name' => 'Perlengkapan & Laboratorium', 'target_quota' => 8, 'job_description' => 'Menyiapkan ruang dan kebutuhan praktik peserta.', 'special_requirements' => 'Sigap dan tertib.'],
                    ['name' => 'Humas & Dokumentasi', 'target_quota' => 8, 'job_description' => 'Membantu peserta dan mendokumentasikan sesi.', 'special_requirements' => 'Ramah dan bertanggung jawab.'],
                ],
            ],
        ];

        foreach ($events as $eventData) {
            $event = Event::updateOrCreate(
                ['slug' => $eventData['slug']],
                [
                    'title' => $eventData['title'],
                    'description' => $eventData['description'],
                    'registration_start' => now()->subDay(),
                    'registration_end' => now()->addDays(30),
                    'announcement_date' => now()->addDays(37),
                    'target_quota' => $eventData['target_quota'],
                    'is_active' => true,
                ],
            );

            foreach ($eventData['divisions'] as $divisionData) {
                EventDivision::updateOrCreate(
                    [
                        'event_id' => $event->id,
                        'name' => $divisionData['name'],
                    ],
                    [
                        'target_quota' => $divisionData['target_quota'],
                        'job_description' => $divisionData['job_description'],
                        'special_requirements' => $divisionData['special_requirements'],
                    ],
                );
            }
        }
    }
}
