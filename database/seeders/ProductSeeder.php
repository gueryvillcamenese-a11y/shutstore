<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Balón de Fútbol Wilson Pro',
                'description' => 'Balón de fútbol profesional de cuero sintético con excelente aerodinámica y durabilidad.',
                'price' => 29.99,
                'stock' => 50,
                'barcode' => '7501025408901',
                'image_path' => 'products/soccer_ball.jpg',
            ],
            [
                'name' => 'Zapatillas de Running Nike Zoom',
                'description' => 'Zapatillas deportivas con amortiguación premium ideales para largas distancias y máxima comodidad.',
                'price' => 119.99,
                'stock' => 30,
                'barcode' => '7501025408902',
                'image_path' => 'products/running_shoes.jpg',
            ],
            [
                'name' => 'Camiseta Oficial Antigravity',
                'description' => 'Camiseta de poliéster transpirable con tecnología dry-fit con los colores oficiales de la tienda.',
                'price' => 39.99,
                'stock' => 100,
                'barcode' => '7501025408903',
                'image_path' => 'products/jersey.jpg',
            ],
            [
                'name' => 'Raqueta de Tenis Wilson Blade',
                'description' => 'Raqueta de tenis de fibra de carbono para jugadores intermedios y avanzados. Proporciona gran control.',
                'price' => 189.99,
                'stock' => 15,
                'barcode' => '7501025408904',
                'image_path' => 'products/tennis_racket.jpg',
            ],
            [
                'name' => 'Guantes de Boxeo Everlast',
                'description' => 'Guantes de boxeo de cuero premium con protección de espuma de triple capa.',
                'price' => 49.99,
                'stock' => 25,
                'barcode' => '7501025408905',
                'image_path' => 'products/boxing_gloves.jpg',
            ],
            [
                'name' => 'Mochila Deportiva Under Armour',
                'description' => 'Mochila resistente al agua con compartimento para portátil y espacio para calzado.',
                'price' => 54.99,
                'stock' => 40,
                'barcode' => '7501025408906',
                'image_path' => 'products/sports_backpack.jpg',
            ],
            [
                'name' => 'Botella de Agua Térmica Stanley',
                'description' => 'Botella de acero inoxidable con aislamiento al vacío para mantener tus bebidas frías durante 24 horas.',
                'price' => 34.99,
                'stock' => 60,
                'barcode' => '7501025408907',
                'image_path' => 'products/water_bottle.jpg',
            ],
            [
                'name' => 'Balón de Baloncesto Spalding TF-1000',
                'description' => 'Balón oficial de baloncesto para interiores con cubierta de cuero compuesto de microfibra.',
                'price' => 79.99,
                'stock' => 20,
                'barcode' => '7501025408908',
                'image_path' => 'products/basketball.jpg',
            ],
            [
                'name' => 'Smartwatch Deportivo Garmin Venu',
                'description' => 'Reloj inteligente con GPS, monitoreo de frecuencia cardíaca y perfiles de entrenamiento precargados.',
                'price' => 249.99,
                'stock' => 10,
                'barcode' => '7501025408909',
                'image_path' => 'products/smartwatch.jpg',
            ],
            [
                'name' => 'Set de Bandas de Resistencia Elásticas',
                'description' => 'Juego de 5 bandas elásticas de látex natural con diferentes niveles de resistencia para entrenamiento en casa.',
                'price' => 19.99,
                'stock' => 80,
                'barcode' => '7501025408910',
                'image_path' => 'products/resistance_bands.jpg',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['barcode' => $product['barcode']],
                $product
            );
        }
    }
}
