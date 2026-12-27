<?php

namespace Database\Seeders;

use App\Models\Division;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;

class SpdPortalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminEmail = strtolower(trim((string) env('SPD_ADMIN_EMAIL', '')));
        $adminPassword = (string) env('SPD_ADMIN_PASSWORD', '');

        if (($adminEmail === '') !== ($adminPassword === '')) {
            throw new InvalidArgumentException('Set both SPD_ADMIN_EMAIL and SPD_ADMIN_PASSWORD to seed an admin account.');
        }

        if ($adminEmail !== '' && (! filter_var($adminEmail, FILTER_VALIDATE_EMAIL) || ! str_ends_with($adminEmail, '@stis.ac.id'))) {
            throw new InvalidArgumentException('SPD_ADMIN_EMAIL must use the @stis.ac.id domain.');
        }

        if ($adminEmail !== '') {
            User::query()->updateOrCreate(
                ['email' => $adminEmail],
                [
                    'name' => 'SPD Administrator',
                    'password' => Hash::make($adminPassword),
                    'role' => 'admin',
                ],
            );
        }

        if (app()->environment(['local', 'testing'])) {
            $testApplicantEmail = strtolower(trim((string) env('SPD_TEST_APPLICANT_EMAIL', '')));
            $testApplicantPassword = (string) env('SPD_TEST_APPLICANT_PASSWORD', '');

            if (($testApplicantEmail === '') !== ($testApplicantPassword === '')) {
                throw new InvalidArgumentException('Set both SPD_TEST_APPLICANT_EMAIL and SPD_TEST_APPLICANT_PASSWORD to seed a test applicant.');
            }

            if ($testApplicantEmail !== '') {
                if (! filter_var($testApplicantEmail, FILTER_VALIDATE_EMAIL) || ! str_ends_with($testApplicantEmail, '@stis.ac.id')) {
                    throw new InvalidArgumentException('SPD_TEST_APPLICANT_EMAIL must use the @stis.ac.id domain.');
                }

                User::query()->updateOrCreate(
                    ['email' => $testApplicantEmail],
                    [
                        'name' => 'Akun Uji Calon Anggota',
                        'password' => Hash::make($testApplicantPassword),
                        'role' => 'applicant',
                    ],
                );
            }
        }

        $divisions = [
            'dikper' => ['name' => 'DIKPER', 'description' => 'Pendidikan, Pelatihan, dan Personalia.'],
            'aopp' => ['name' => 'AOPP', 'description' => 'Absensi, Operasi, Pengamanan, dan Pelaporan.'],
            'prok' => ['name' => 'PROK', 'description' => 'Keprotokolan.'],
            'aklh' => ['name' => 'AKLH', 'description' => 'Administrasi, Keuangan, Logistik, dan Hubungan Masyarakat.'],
            'dke' => ['name' => 'DKE', 'description' => 'Dewan Kode Etik.'],
            'komando' => ['name' => 'KOMANDO', 'description' => 'Mengoordinasikan tugas lapangan dan pelaksanaan arahan organisasi.'],
        ];

        foreach ($divisions as $slug => $division) {
            Division::query()->updateOrCreate(
                ['slug' => $slug],
                [...$division, 'is_active' => true],
            );
        }

        Division::query()
            ->whereNotIn('slug', array_keys($divisions))
            ->update(['is_active' => false]);
    }
}
