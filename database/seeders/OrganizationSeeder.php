<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Organization;

class OrganizationSeeder extends Seeder
{
    public function run(): void
    {
        $organizations = [
            // UKM
            [
                'name' => 'Central Computer Improvement (CCI)',
                'category' => 'UKM',
                'description' => 'Unit kegiatan mahasiswa yang menjadi wadah pengembangan minat dan kemampuan di bidang komputer dan teknologi.',
                'logo_url' => null,
            ],
            [
                'name' => 'SEARCH',
                'category' => 'UKM',
                'description' => 'Student Activities for Research and Competition Handling, organisasi mahasiswa yang berfokus pada penelitian, karya tulis, inovasi, dan kompetisi.',
                'logo_url' => null,
            ],
            [
                'name' => 'Korps Protokoler Mahasiswa (KPM)',
                'category' => 'UKM',
                'description' => 'Unit kegiatan mahasiswa yang mengembangkan keterampilan protokoler, kepemimpinan, dan kemampuan mahasiswa melalui berbagai kegiatan.',
                'logo_url' => null,
            ],
            [
                'name' => 'Telkom University Education Movement (TEAM)',
                'category' => 'UKM',
                'description' => 'Unit kegiatan mahasiswa bidang sosial yang berfokus pada kegiatan mengajar dan pengabdian kepada masyarakat.',
                'logo_url' => null,
            ],
            [
                'name' => 'UKM Basket',
                'category' => 'UKM',
                'description' => 'Unit kegiatan mahasiswa yang menjadi wadah pengembangan minat, bakat, dan kemampuan mahasiswa dalam olahraga bola basket.',
                'logo_url' => null,
            ],

            // HIMPUNAN
            [
                'name' => 'HIMA IF',
                'category' => 'Himpunan',
                'description' => 'Himpunan Mahasiswa S1 Informatika Telkom University yang menjadi wadah pengembangan potensi, minat, dan bakat mahasiswa Informatika.',
                'logo_url' => null,
            ],
            [
                'name' => 'HMIT',
                'category' => 'Himpunan',
                'description' => 'Himpunan Mahasiswa Teknologi Informasi Telkom University yang menjadi wadah pengembangan mahasiswa S1 Teknologi Informasi.',
                'logo_url' => null,
            ],
            [
                'name' => 'HMTI',
                'category' => 'Himpunan',
                'description' => 'Himpunan Mahasiswa Teknik Industri Telkom University yang mewadahi mahasiswa Teknik Industri dan Teknik Logistik.',
                'logo_url' => null,
            ],
        ];

        foreach ($organizations as $organization) {
            Organization::updateOrCreate(
                ['name' => $organization['name']],
                $organization
            );
        }
    }
}