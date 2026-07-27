<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Artisan;
use App\Models\User;

class ResetDemo extends Command
{
    protected $signature = 'demo:reset';
    protected $description = 'Resetea SOLO la tienda de demostración sin afectar otras tiendas.';
    public function handle()
    {
        $this->info('Iniciando reseteo quirúrgico de la tienda Demo...');
        $demoUser = User::where('email', 'jtest@test.com')->first();

        if ($demoUser) {
            foreach ($demoUser->stores as $store) {
                // 1. Borrar imágenes de los productos de ESTA tienda
                foreach ($store->products as $product) {
                    if ($product->image_path && Storage::disk('public')->exists($product->image_path)) {
                        Storage::disk('public')->delete($product->image_path);
                    }
                }
                
                // 2. Borrar imágenes de configuración de ESTA tienda (logo, banner, QR)
                $imageFields = ['logo_path', 'banner_path', 'yape_qr_path', 'plin_qr_path'];
                foreach ($imageFields as $field) {
                    if ($store->$field && Storage::disk('public')->exists($store->$field)) {
                        Storage::disk('public')->delete($store->$field);
                    }
                }
            }
            $this->info('Imágenes de prueba eliminadas del servidor.');
        }
        
        // 3. Restaurar los textos y productos usando el Seeder
        $this->info('Restaurando datos de la tienda...');
        Artisan::call('db:seed', ['--force' => true]);
        // Muestra en consola todo lo que imprimió el Seeder
        $this->info(Artisan::output()); 
        $this->info('¡Entorno Demo reseteado con éxito!');
    }
}
