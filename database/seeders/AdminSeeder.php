<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['username' => 'admin'], // Kondisi untuk mencari record yang ada
            [
                'username' => 'admin',
                'email' => 'admin@pawpal.com',
                'password' => bcrypt('admin123'),
            ]
        );
    }
}
