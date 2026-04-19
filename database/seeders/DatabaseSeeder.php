<?php

namespace Database\Seeders;

use App\Models\Marca;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@midmovil.com',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Usuario Demo',
            'email'    => 'user@midmovil.com',
            'password' => Hash::make('user123'),
            'role'     => 'user',
        ]);

        $marcas = [
            'Samsung', 'Xiaomi', 'Nothing', 'Motorola',
            'Google', 'OnePlus', 'Realme', 'Apple', 'OPPO', 'Vivo',
        ];

        foreach ($marcas as $nombre) {
            Marca::create(['nombre' => $nombre]);
        }

        $this->call(NothingPhone4aSeeder::class);
        $this->call(OPPOReno145GSeeder::class);
        $this->call(XiaomiRedmiNote155GSeeder::class);
        $this->call(SamsungGalaxyA565GSeeder::class);
        $this->call(VivoV505GSeeder::class);
        $this->call(GooglePixel10aSeeder::class);
        $this->call(AppleiPhone17eSeeder::class);
        $this->call(MotorolaEdge60Seeder::class);
        $this->call(OnePlusNord5Seeder::class);
        $this->call(Realme16ProPlusSeeder::class);
    }
}
