<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;                 
use App\Models\Store;                
use App\Models\Category;             
use App\Models\Product;              
use Illuminate\Support\Facades\File;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Iniciando restauración en banco de datos del Demo...');
        // 1. Crear o actualizar al Usuario Vendedor de Demo
        $user = User::updateOrCreate(
            ['email' => 'jtest@test.com'],
            ['name' => 'Demo User', 'password' => Hash::make('12345678')]
        );
        // 2. Restaurar la Tienda a su estado original
        $storageDir = storage_path('app/public/stores');
        if (!File::exists($storageDir)) {
            File::makeDirectory($storageDir, 0755, true);
        }
        
        $store_data = [
                'name' => 'Runners Pace Shop',
                'slug' => 'runners-pace-shop',
                'description' => 'Tienda demostrativa de SaaS especializada en zapatillas.',
                'address' => 'Av. Demo 123, Ciudad Test',
                'whatsapp_number' => '999999999',
                'contact_email' => 'jtest@test.com',
                'notify_new_order' => true,
                //'is_active' => true,
                // imagenes
                'demo_logo_file' => 'logo_runners.png',
                'demo_banner_file' => 'banner_runners.jpg',
                'demo_yape_file' => 'pli-yape.jpeg',
                'demo_plin_file' => 'pli-yape.jpeg',
                'logo_path' => null,
                'banner_path' => null,
                'yape_qr_path' => null,
                'plin_qr_path' => null,
                // Reseteo datos bancarios y de pago dejados por testers
                'bank_name' => 'BBVA',
                'bank_account' => '0011-0057-0230072109',
                'bank_cci' => '011-057-000230072109-75',
                'bank_holder' => 'Joseph Laguna',
                'yape_phone' => null,
                'plin_phone' => null,
                'payment_instructions' => 'Luego de realizar el pedido y generar el numero de orden de compra se debe efectual el pago por los medios de pago indicados y enviar el comprobante mediante whatsapp o correo electronico.',
                // Reseteo redes sociales
                'facebook_url' => 'https://www.facebook.com/profile.php?id=100055371829004',
                'instagram_url' => 'https://www.instagram.com/good_shop_peru/'
            ];

        // logica para copiar imagenes de prueba
        if(isset($store_data['demo_logo_file']) && isset($store_data['demo_banner_file']) &&  isset($store_data['demo_yape_file']) && isset($store_data['demo_plin_file']) ){
            $filesToCopy = [
                            'logo' => [
                                'source'      => database_path('seeders/demo_images/store/' . ($store_data['demo_logo_file'] ?? '')),
                                'destination' => storage_path('app/public/stores/logos/' . ($store_data['demo_logo_file'] ?? '')),
                                'db_column'   => 'logo_path',
                                'public_path' => 'stores/logos/' . ($store_data['demo_logo_file'] ?? ''),
                                'demo_key'    => 'demo_logo_file',
                            ],
                            'banner' => [
                                'source'      => database_path('seeders/demo_images/store/' . ($store_data['demo_banner_file'] ?? '')),
                                'destination' => storage_path('app/public/stores/banners/' . ($store_data['demo_banner_file'] ?? '')),
                                'db_column'   => 'banner_path',
                                'public_path' => 'stores/banners/' . ($store_data['demo_banner_file'] ?? ''),
                                'demo_key'    => 'demo_banner_file',
                            ],
                            'yape' => [
                                'source'      => database_path('seeders/demo_images/store/' . ($store_data['demo_yape_file'] ?? '')),
                                'destination' => storage_path('app/public/stores/yape/' . ($store_data['demo_yape_file'] ?? '')),
                                'db_column'   => 'yape_qr_path',
                                'public_path' => 'stores/yape/' . ($store_data['demo_yape_file'] ?? ''),
                                'demo_key'    => 'demo_yape_file',
                            ],
                            'plin' => [
                                'source'      => database_path('seeders/demo_images/store/' . ($store_data['demo_plin_file'] ?? '')),
                                'destination' => storage_path('app/public/stores/plin/' . ($store_data['demo_plin_file'] ?? '')),
                                'db_column'   => 'plin_qr_path',
                                'public_path' => 'stores/plin/' . ($store_data['demo_plin_file'] ?? ''),
                                'demo_key'    => 'demo_plin_file',
                            ],
                        ];
            // iteramos el array de imagenes
            foreach($filesToCopy as $fileConfig){
                $source = $fileConfig['source'];
                $destination = $fileConfig['destination'];
                $destination_dir = dirname($destination);
                if (file_exists($destination_dir)){
                    // COPIAMOS LA IMAGEN DE LA CARPETA "Seeders" AL STORAGE
                    File::copy($source, $destination);
                    // Guardamos en la BD
                    $store_data[$fileConfig['db_column']] = $fileConfig['public_path'];
                }else{
                    $store_data[$fileConfig['db_column']] = null;
                }
                //eliminamos la variable temporal
                unset($store_data[$fileConfig['demo_key']]);
            }
        }

        $store = Store::updateOrCreate(
            ['user_id' => $user->id],$store_data
        );
        
        // 3. Borrar el catálogo "sucio" que dejaron los testers
        $store->products()->delete();
        $store->categories()->delete();
        $store->customers()->delete();
        $store->orders()->delete();
        $store->contactMessages()->delete();
        

        $categories = [
            ['name' => 'Zapatillas', 'slug' => 'zapatillas', 'store_id' => $store->id],
            ['name' => 'Ropa Deportiva', 'slug' => 'ropa-deportiva', 'store_id' => $store->id],
            ['name' => 'Accesorios', 'slug' => 'accesorios', 'store_id' => $store->id],
            ['name' => 'Calcetines', 'slug' => 'calcetines', 'store_id' => $store->id],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['store_id' => $store->id, 'slug' => $category['slug']],
                $category
            );
        }

        // Gestion de imagenes Demo
        // aseguramos la existencia del storage
        $storageDir = storage_path('app/public/products');
        if (!File::exists($storageDir)) {
            File::makeDirectory($storageDir, 0755, true);
        }

        $products = [
            [
                'name' => 'Zapatilla Runner Pro', 
                'slug' => 'zapatilla-runner-pro',
                'price' => 249.90, 
                'stock' => 15, 
                'description' => 'Zapatilla de alto rendimiento para corredores expertos.',
                //'is_active' => true,
                'discount_percentage' => 0,
                'demo_file' => 'Zapatillas_Puma_Flyer_Lite_3_Evo.jpg',
                'category_id' => Category::where('slug', 'zapatillas')->first()->id
            ],
            [
                'name' => 'Zapatilla Casual Urbano', 
                'slug' => 'zapatilla-casual-urbano',
                'price' => 179.90, 
                'stock' => 25, 
                'description' => 'Comodidad y estilo para tu día a día en la ciudad.',
                //'is_active' => true,
                'discount_percentage' => 10,
                'demo_file' => 'Zapatillas_Running_Adidas_Treadmove.jpg',
                'category_id' => Category::where('slug', 'zapatillas')->first()->id
            ],
            [
                'name' => 'Chaqueta Impermeable', 
                'slug' => 'chaqueta-impermeable',
                'price' => 219.90, 
                'stock' => 10, 
                'description' => 'Protección total contra el viento y la lluvia.',
                //'is_active' => true,
                'discount_percentage' => 5,
                'demo_file' => 'chaleco.jpg',
                'category_id' => Category::where('slug', 'ropa-deportiva')->first()->id
            ],
            [
                'name' => 'Cinturon reflectante para correr',   
                'slug' => 'cinturon-reflectante-para-correr',
                'price' => 25.90,   
                'stock' => 10, 
                'description' => 'Cinturón reflectante de seguridad para correr de noche.',
                //'is_active' => true,
                'discount_percentage' => 0,
                'demo_file' => 'cinturon.jpg',
                'category_id' => Category::where('slug', 'accesorios')->first()->id
            ],
            [
                'name' => 'Medias adidas Entrenamiento Climacool Unisex',   
                'slug' => 'medias-adidas-entrenamiento-climacool-unisex',
                'price' => 35.00,   
                'stock' => 10, 
                'description' => 'Detalles:
                                . Largo a media pantorrilla
                                . 56% poliéster (reciclado), 40% algodón, 3% elastano, 1% poliamida (reciclada)
                                . Tres pares por paquete
                                . CLIMACOOL
                                . Diseño acolchado
                                . Zona flexible por encima del empeine para mayor fluidez
                                . Con amortiguación
                                . Refuerzo en el arco plantar',
                //'is_active' => true,
                'discount_percentage' => 0,
                'demo_file' => 'Calcetines.jpg',
                'category_id' => Category::where('slug', 'calcetines')->first()->id
            ]
        ];

        foreach ($products as $productData) {
            // logica para copiar imagenes de prueba
            if(isset($productData['demo_file']) && $productData['demo_file']){
                $source = database_path('seeders/demo_images/products/' . $productData['demo_file']);
                $destination = storage_path('app/public/products/' . $productData['demo_file']);
                
                if (file_exists($source)){
                    File::copy($source, $destination);
                    $productData['image_path'] = 'products/' . $productData['demo_file'];
                }else{
                    $productData['image_path']=null;
                }
                unset($productData['demo_file']);
            }
            Product::updateOrCreate(
                ['store_id' => $store->id, 
                'name' => $productData['name']],
                $productData
            );
        }
        $this->command->info('BD Demo restaurada con éxito!');
    }
}
