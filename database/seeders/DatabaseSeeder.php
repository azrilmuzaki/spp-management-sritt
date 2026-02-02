<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kelas;
use App\Models\ProgramStudi;
use App\Models\Siswa;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@spp.com',
            'password' => Hash::make('password'),
        ]);

        // Create kelas
        $kelas = [
            ['nama_kelas' => 'X'],
            ['nama_kelas' => 'XI'],
            ['nama_kelas' => 'XII'],
        ];
        Kelas::insert($kelas);

        // Create program studi
        $prodi = [
            ['nama_prodi' => 'IPA'],
            ['nama_prodi' => 'IPS'],
            ['nama_prodi' => 'Bahasa'],
        ];
        ProgramStudi::insert($prodi);

        // Create sample siswa
        $siswa = [
            [
                'nis' => '2023001',
                'nama' => 'Andi Wijaya',
                'kelas_id' => 1,
                'program_studi_id' => 1,
            ],
            [
                'nis' => '2023002',
                'nama' => 'Budi Santoso',
                'kelas_id' => 2,
                'program_studi_id' => 2,
            ],
            [
                'nis' => '2023003',
                'nama' => 'Citra Dewi',
                'kelas_id' => 3,
                'program_studi_id' => 3,
            ],
        ];
        Siswa::insert($siswa);

        // Create sample pembayaran
        $pembayaran = [
            [
                'siswa_id' => 1,
                'bulan' => 1,
                'tahun' => 2024,
                'nominal' => 500000,
                'status' => 'lunas',
                'tanggal_bayar' => '2024-01-15',
            ],
            [
                'siswa_id' => 2,
                'bulan' => 1,
                'tahun' => 2024,
                'nominal' => 500000,
                'status' => 'belum_lunas',
                'tanggal_bayar' => '2024-01-20',
            ],
        ];
        Pembayaran::insert($pembayaran);

        echo "Seeder berhasil dijalankan!\n";
        echo "Login dengan:\n";
        echo "Username: admin\n";
        echo "Password: password\n";
        echo "Email: admin@spp.com\n";
    }
}