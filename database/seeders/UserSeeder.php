<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun uji untuk login API. Password otomatis di-hash karena cast 'hashed' di model User.
        // Hanya untuk latihan di komputer sendiri: jangan pakai password ini di server sungguhan.
        User::create([
            'name'     => 'Aris Rismayana',
            'email'    => 'aris@akademik.test',
            'password' => 'rahasia123',
        ]);
    }
}
