<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
Use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'rusdibarber@gmail.com'],
            [
                'name' => 'Rusdi Wigunawan',
                'password' => 'AMSSRBLRGSHARKM',
            ]
        );
        User::updateOrCreate(
            ['email' => 'imoetrizz@gmail.com'],
            [
                'name' => 'Imoet Rizman',
                'password' => 'sasimok6767',
            ]
        );
        User::updateOrCreate(
            ['email' => 'amba2kam@gmail.com'],
            [
                'name' => 'Bathu Khan Mangkubojolimotanpobusono',
                'password' => 'keretaargongawijesgejes',
            ]
        );
        User::updateOrCreate(
            ['email' => 'ray.amu@gmail.com'],
            [
                'name' => 'Amuro Ray',
                'password' => '03010079',
            ]
        );
    }
}
