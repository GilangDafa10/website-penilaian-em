<?php

namespace Database\Factories;

use App\Models\Jabatan;
use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'nim' => fake()->unique()->numerify('V###########'),
            'nama' => fake()->name(),
            'password' => static::$password ??= Hash::make(Str::random(32)),
            'remember_token' => Str::random(10),
            'role_id' => fn () => Role::firstOrCreate(
                ['nama_role' => 'Staff'],
                ['id' => ((int) Role::max('id')) + 1]
            )->getKey(),
            'id_jabatan' => fn () => Jabatan::firstOrCreate([
                'nama_jabatan' => 'Staff',
                'bidang' => 'Contoh Bidang',
                'divisi' => 'Contoh Divisi',
            ])->getKey(),
        ];
    }
}
