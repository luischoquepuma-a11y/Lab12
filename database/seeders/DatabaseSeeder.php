<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Marca;
use App\Models\Vehiculo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@agenvia.com',
            'password' => Hash::make('admin123'),
            'role' => 'administrador',
        ]);

        User::create([
            'name' => 'Juan Pérez',
            'email' => 'juan@usuario.com',
            'password' => Hash::make('usuario123'),
            'role' => 'usuario',
        ]);

        $marcas = Marca::insert([
            ['nombre' => 'Toyota', 'pais_origen' => 'Japón', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Ford', 'pais_origen' => 'Estados Unidos', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Volkswagen', 'pais_origen' => 'Alemania', 'created_at' => now(), 'updated_at' => now()],
        ]);

        Storage::disk('public')->makeDirectory('vehiculos');

        $placeholder1 = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAABAAAAAQCAYAAAAf8/9hAAAABHNCSVQICAgIfAhkiAAAAAlwSFlzAAAAbwAAAG8B8aLcQwAAABl0RVh0U29mdHdhcmUAd3d3Lmlua3NjYXBlLm9yZ5vuPBoAAAEoSURBVDiNpZMxTsNAEEX/rNeOAwUlHVdA4gJcAokLUNDRcAQkLkCBaOgouQIVHZyAgoKSK0QiJI5jr3cohuxarJOU/NJo5s+b2dEuqcpJUZQ3AL4BzNXsAgCqegPgbqfT2QdKz/Nuk8nkGcCDiNwDgIhciMgdgFsAqap675zzSZIkF957730UBAEAYBhj3sIwfLHWPgOAMeYVACJybYx5TJIEInIjhBAhIiCEiNI0vYmi6BnGmGdE5BURb875KEmSawCQqqp7AKCqewBQVfXOeZ7nYWmad977oKqqG+dca62FEIIQYhhCiBdF0Q0AdM77PM8PAKCIJAAghLhX1cOqqnbDMLwBgKqqHk6n0zcAOee8iNwB+DHGPDjnPgC0c+5TVT8BICIUVZ0bY8I0TZ8BIM/z01prLe0XAQBIsiyrrbW0X/gH/yx/ASzLkrzmfMqtAAAAAElFTkSuQmCC'
        );

        $placeholder2 = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAABAAAAAQCAYAAAAf8/9hAAAABHNCSVQICAgIfAhkiAAAAAlwSFlzAAAAbwAAAG8B8aLcQwAAABl0RVh0U29mdHdhcmUAd3d3Lmlua3NjYXBlLm9yZ5vuPBoAAAEOSURBVDiNpZMxTsNAEEX/rNeOAwUlV6DkAlwCiQtQ0NFwBCQuQIFo6Ci5AhUdnICCgpIrRCIkjmOvdyiG7FqsE5T80mjmz5vZ0ZqIHCmlLgBcAjgBYKIigIi0AKCUuq2q6g7AewjhoSzLJwBTANG9d+8ichdCoIh0AXwAeAfwKiL3InLX7/dfVPUwDEP3+/0XAH2YphmAPYCHGONLURQ3RVEYY8wDADPG3IQQnmKMV977JxG5ISITETmOMV6bUgYAAqBbVdUQQjiq69qHEH6Hw+ENSikUEWOMiTF+5nle5nl+mWXZpxDic5qmTwDAGGMQEVhrY4zxK8uyTwBgjDkF0CqKghiDUsoBQJZlZ601zjlCiKMoerfeewB4B/AN4B3AJ4B3AFpr/QdrMn8BtyhL8s1f+Af/LH8BidJL8l+FH7MAAAAASUVORK5CYII='
        );

        Storage::disk('public')->put('vehiculos/toyota-corolla.png', $placeholder1);
        Storage::disk('public')->put('vehiculos/ford-mustang.png', $placeholder2);

        Vehiculo::create([
            'modelo' => 'Corolla',
            'anio' => 2022,
            'precio' => 25000.00,
            'kilometraje' => 15000,
            'foto' => 'vehiculos/toyota-corolla.png',
            'marca_id' => 1,
        ]);

        Vehiculo::create([
            'modelo' => 'Mustang',
            'anio' => 2023,
            'precio' => 45000.00,
            'kilometraje' => 5000,
            'foto' => 'vehiculos/ford-mustang.png',
            'marca_id' => 2,
        ]);

        Vehiculo::create([
            'modelo' => 'Golf',
            'anio' => 2021,
            'precio' => 22000.00,
            'kilometraje' => 25000,
            'foto' => null,
            'marca_id' => 3,
        ]);

        Vehiculo::create([
            'modelo' => 'Camry',
            'anio' => 2024,
            'precio' => 32000.00,
            'kilometraje' => 1000,
            'foto' => null,
            'marca_id' => 1,
        ]);

        Vehiculo::create([
            'modelo' => 'Explorer',
            'anio' => 2022,
            'precio' => 38000.00,
            'kilometraje' => 12000,
            'foto' => null,
            'marca_id' => 2,
        ]);
    }
}
