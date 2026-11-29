<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $nim = env('SEED_ADMIN_NIM');
        $password = env('SEED_ADMIN_PASSWORD');

        // No shared default credentials and no random production users.
        if (blank($nim) && blank($password)) {
            return;
        }

        $credentials = Validator::make([
            'nim' => $nim,
            'nama' => env('SEED_ADMIN_NAME') ?: 'Administrator',
            'password' => $password,
        ], [
            'nim' => 'required|string|max:20',
            'nama' => 'required|string|max:100',
            'password' => 'required|string|min:12',
        ])->validate();

        $existing = User::where('nim', $credentials['nim'])->first();
        if ($existing) {
            if ($existing->role?->nama_role !== 'Admin') {
                throw new RuntimeException('NIM bootstrap Admin sudah dimiliki pengguna non-Admin. Pilih NIM lain; akun lama tidak diubah.');
            }

            // Re-seeding must never reset an existing password or overwrite its profile.
            return;
        }

        User::create([
            'nim' => $credentials['nim'],
            'nama' => $credentials['nama'],
            'password' => Hash::make($credentials['password']),
            'role_id' => Role::where('nama_role', 'Admin')->firstOrFail()->getKey(),
            'id_jabatan' => null,
        ]);
    }
}
