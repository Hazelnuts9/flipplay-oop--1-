<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class CreatorSeeder extends Seeder
{
    // Akun creator hanya bisa dibuat lewat seeder (register selalu menghasilkan role user)
    public function run(): void
    {
        $creator = User::firstOrNew(['email' => 'creator@flipplay.test']);

        // forceFill: melewati $fillable, karena 'role' memang tidak boleh mass-assignable
        $creator->forceFill([
            'name'     => 'Creator FlipPlay',
            'password' => 'password',   // di-hash otomatis oleh cast 'hashed'
            'role'     => User::ROLE_CREATOR,
        ])->save();
    }
}