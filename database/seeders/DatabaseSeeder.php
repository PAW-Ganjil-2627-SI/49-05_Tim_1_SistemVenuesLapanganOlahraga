<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::where('username', 'admin')->update([
    'role' => 'admin',
    ]);
        User::where('username', 'fairuz')->update([
    'role' => 'petugas',
    ]);
    }
}
