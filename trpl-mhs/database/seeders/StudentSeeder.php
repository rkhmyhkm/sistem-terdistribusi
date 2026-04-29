<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');

        for ($i = 0; $i < 10; $i++) {
            Student::create([
                'nim' => $faker->randomNumber(9, true),
                'nama' => $faker->name,
                'prodi' => $faker->randomElement(['TRPL','TRM','TL']),
                'tanggal_lahir' => $faker->date,
                'email' => $faker->safeEmail(),
                'alamat' => $faker->address(),
            ]);
        }
    }
}