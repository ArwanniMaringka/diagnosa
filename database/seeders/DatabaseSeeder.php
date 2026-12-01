<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'nama' => 'Pedro V Rapar',
            'username' => 'edoedo',
            'password' => bcrypt('edoedo'),
            'role' => 'superadmin',
        ]);

        User::create([
            'nama' => 'Admin1',
            'username' => 'admin1',
            'password' => bcrypt('admin1'),
            'role' => 'admin',
        ]);

        User::create([
            'nama' => 'Arwanni S. Maringka',
            'username' => 'waniwani',
            'password' => bcrypt('waniwani'),
            'role' => 'superadmin',
        ]);

        $this->call([
            GejalaSeeder::class,    // Seeder untuk gejala
            RuleSeeder::class,     // Seeder untuk rule
        ]);
    }
}
