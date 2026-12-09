<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CustomOrder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Usuarios
        $admin = User::firstOrCreate(
            ['email' => 'admin@forge3d.com'],
            [
                'name' => 'Admin Forge3D',
                'password' => Hash::make('password123'),
                'is_admin' => true,
                'phone' => '+34 600 123 456',
                'address' => 'Polígono Tecnológico Nave 12',
                'city' => 'Madrid',
                'postal_code' => '28034',
                'rgpd_accepted_at' => now(),
            ]
        );

        $client = User::firstOrCreate(
            ['email' => 'carlos@ejemplo.com'],
            [
                'name' => 'Carlos Martínez',
                'password' => Hash::make('password123'),
                'is_admin' => false,
                'phone' => '+34 611 987 654',
                'address' => 'Avinguda Diagonal 405, 2º 1ª',
                'city' => 'Barcelona',
                'postal_code' => '08008',
                'rgpd_accepted_at' => now(),
            ]
        );

        // 2. Categorías
        $catGaming = Category::firstOrCreate(['slug' => 'gaming-setup'], [
            'name' => 'Gaming & Setup',
            'description' => 'Soportes de auriculares, guiado de cables, docks para mandos y accesorios ergonómicos.',
            'icon' => 'gamepad',
        ]);

        $catDeco = Category::firstOrCreate(['slug' => 'decoracion-arte'], [
            'name' => 'Decoración & Arte',
            'description' => 'Esculturas paramétricas, lámparas litofánicas, jarrones geométricos y maceteros autorriego.',
            'icon' => 'sparkles',
        ]);

        $catRepuestos = Category::firstOrCreate(['slug' => 'repuestos-mecanica'], [
            'name' => 'Repuestos & Mecánica',
            'description' => 'Engranajes reforzados, poleas, clips automotrices y piezas técnicas para electrodomésticos.',
            'icon' => 'wrench',
        ]);

        $catOrganizadores = Category::firstOrCreate(['slug' => 'organizadores-oficina'], [
            'name' => 'Organizadores & Oficina',
            'description' => 'Sistemas modulares Gridfinity, bandejas de escritorio y soportes articulados para móvil y tablet.',
            'icon' => 'archive-box',
        ]);

        $catMiniaturas = Category::firstOrCreate(['slug' => 'miniaturas-cosplay'], [
            'name' => 'Miniaturas & Cosplay',
            'description' => 'Figuras en resina 8K con ultra detalle para coleccionistas, juegos de rol y réplicas cosplay.',
            'icon' => 'shield-check',
        ]);

        // 3. Productos del Catálogo
        $products = [
            [
                'category_id' => $catGaming->id,
                'name' => 'Soporte Suspendido para Auriculares RGB Pro',
                'slug' => 'soporte-auriculares-rgb-pro',
                'description' => 'Soporte ergonómico con fijación clamp bajo mesa o sobremesa. Incluye clip pasacables posterior y ranura antideslizante protegida con base de goma.',
                'price' => 18.50,
                'stock' => 25,
                'material' => 'PETG',
                'colors' => ['Negro Mate', 'Gris Grafito', 'Blanco Ártico', 'Azul Cyan Neón'],
                'dimensions' => '110 x 85 x 220 mm',
                'weight_grams' => 140,
                'infill_percentage' => 30,
                'layer_height' => '0.16 mm',
                'image_url' => 'https://images.unsplash.com/photo-1546435770-a3e426bf472b?auto=format&fit=crop&w=800&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1546435770-a3e426bf472b?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=800&q=80',
                ],
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $catGaming->id,
                'name' => 'Dock Doble para Mandos PS5 / Xbox',
                'slug' => 'dock-doble-mandos-ps5-xbox',
                'description' => 'Base geométrica con ángulo optimizado de 45º para visualización y carga rápida de mandos. Centro de gravedad bajo para evitar vuelcos.',
                'price' => 22.00,
                'stock' => 14,
                'material' => 'PLA',
                'colors' => ['Negro Carbón', 'Blanco Puro', 'Naranja Vulcan'],
                'dimensions' => '180 x 120 x 95 mm',
                'weight_grams' => 195,
                'infill_percentage' => 25,
                'layer_height' => '0.20 mm',
                'image_url' => 'https://images.unsplash.com/photo-1600080972464-8e5f35f63d08?auto=format&fit=crop&w=800&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1600080972464-8e5f35f63d08?auto=format&fit=crop&w=800&q=80',
                ],
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $catDeco->id,
                'name' => 'Jarrón Paramétrico Origami Voronoi',
                'slug' => 'jarron-parametrico-origami-voronoi',
                'description' => 'Pieza decorativa de diseño generativo inspirada en los patrones celulares de Voronoi. Impresa en una sola pared continua en modo vaso reforzado con filamento translúcido o mate seda.',
                'price' => 27.90,
                'stock' => 18,
                'material' => 'PLA',
                'colors' => ['Bronce Seda', 'Cobre Metalizado', 'Blanco Mármol', 'Negro Satinado'],
                'dimensions' => '140 x 140 x 240 mm',
                'weight_grams' => 220,
                'infill_percentage' => 100,
                'layer_height' => '0.12 mm',
                'image_url' => 'https://images.unsplash.com/photo-1578749556568-bc2c40e68b61?auto=format&fit=crop&w=800&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1578749556568-bc2c40e68b61?auto=format&fit=crop&w=800&q=80',
                ],
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $catDeco->id,
                'name' => 'Lámpara Lunar Litofanía LED',
                'slug' => 'lampara-lunar-litofania-led',
                'description' => 'Globo lunar impreso con relieve topográfico exacto basado en mapas altimétricos de la NASA. Incluye trípode de madera y base para bombilla LED cálida.',
                'price' => 34.50,
                'stock' => 8,
                'material' => 'PLA',
                'colors' => ['Blanco Luna'],
                'dimensions' => '160 x 160 x 180 mm',
                'weight_grams' => 260,
                'infill_percentage' => 100,
                'layer_height' => '0.12 mm',
                'image_url' => 'https://images.unsplash.com/photo-1532767153582-b1a0e5145009?auto=format&fit=crop&w=800&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1532767153582-b1a0e5145009?auto=format&fit=crop&w=800&q=80',
                ],
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $catOrganizadores->id,
                'name' => 'Torre Modular Gridfinity para Escritorio',
                'slug' => 'torre-modular-gridfinity-escritorio',
                'description' => 'Sistema modular apilable con 6 cajones magnéticos para tarjetas SD, pendrives, llaves Allen, tornillería y material de papelería.',
                'price' => 29.00,
                'stock' => 12,
                'material' => 'PETG',
                'colors' => ['Gris Industrial', 'Negro Grafito', 'Naranja Táctico'],
                'dimensions' => '175 x 175 x 150 mm',
                'weight_grams' => 340,
                'infill_percentage' => 20,
                'layer_height' => '0.20 mm',
                'image_url' => 'https://images.unsplash.com/photo-1584905066893-7d5c142ba4e1?auto=format&fit=crop&w=800&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1584905066893-7d5c142ba4e1?auto=format&fit=crop&w=800&q=80',
                ],
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $catOrganizadores->id,
                'name' => 'Soporte Ergonómico Ajustable para Portátil',
                'slug' => 'soporte-ergonomico-ajustable-portatil',
                'description' => 'Elevador portátil plegable con 5 niveles de inclinación y almohadillas antideslizantes. Favorece la ventilación pasiva del portátil.',
                'price' => 19.90,
                'stock' => 30,
                'material' => 'PETG',
                'colors' => ['Negro Carbón', 'Gris Espacial', 'Blanco Nieve'],
                'dimensions' => '240 x 50 x 30 mm (plegado)',
                'weight_grams' => 180,
                'infill_percentage' => 45,
                'layer_height' => '0.20 mm',
                'image_url' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?auto=format&fit=crop&w=800&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?auto=format&fit=crop&w=800&q=80',
                ],
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $catRepuestos->id,
                'name' => 'Juego de Ruedas Dentadas de Alta Resistencia (Kit 3 uds)',
                'slug' => 'juego-ruedas-dentadas-alta-resistencia',
                'description' => 'Engranajes técnicos helicoidales impresos en nylon y PETG reforzado para máxima absorción de par y bajo coeficiente de fricción.',
                'price' => 14.50,
                'stock' => 40,
                'material' => 'PETG',
                'colors' => ['Negro Técnico', 'Blanco Natural'],
                'dimensions' => 'Ø 65 mm x 18 mm',
                'weight_grams' => 90,
                'infill_percentage' => 70,
                'layer_height' => '0.12 mm',
                'image_url' => 'https://images.unsplash.com/photo-1581092335397-9583fe92d232?auto=format&fit=crop&w=800&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1581092335397-9583fe92d232?auto=format&fit=crop&w=800&q=80',
                ],
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $catRepuestos->id,
                'name' => 'Amortiguadores Flexibles Antivibración TPU (Pack 4)',
                'slug' => 'amortiguadores-flexibles-antivibracion-tpu',
                'description' => 'Patas de elastómero TPU 95A para impresoras 3D, lavadoras, torres de PC y compresores. Reduce ruidos y transferencias de vibración hasta un 80%.',
                'price' => 12.00,
                'stock' => 50,
                'material' => 'TPU',
                'colors' => ['Negro Caucho', 'Rojo Ferrari'],
                'dimensions' => 'Ø 40 mm x 25 mm',
                'weight_grams' => 110,
                'infill_percentage' => 25,
                'layer_height' => '0.20 mm',
                'image_url' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=800&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=800&q=80',
                ],
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $catMiniaturas->id,
                'name' => 'Dragón Wyvern Sombrío en Resina 8K',
                'slug' => 'dragon-wyvern-sombrio-resina-8k',
                'description' => 'Miniatura hiperdetallada de 18 cm con envergadura de 25 cm para wargames y coleccionismo. Curada con luz UV y libre de líneas de capa visibles.',
                'price' => 45.00,
                'stock' => 6,
                'material' => 'Resina',
                'colors' => ['Gris Imprimación Pro', 'Resina Translúcida'],
                'dimensions' => '180 x 250 x 140 mm',
                'weight_grams' => 210,
                'infill_percentage' => 100,
                'layer_height' => '0.05 mm (Ultra)',
                'image_url' => 'https://images.unsplash.com/photo-1563089145-599997674d42?auto=format&fit=crop&w=800&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1563089145-599997674d42?auto=format&fit=crop&w=800&q=80',
                ],
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $catMiniaturas->id,
                'name' => 'Casco Réplica Cyberpunk LED Ready (Cosplay 1:1)',
                'slug' => 'casco-replica-cyberpunk-cosplay',
                'description' => 'Carcasa a escala real 1:1 con visor desmontable y canalizaciones internas para montaje de tiras LED NeoPixel. Acabado listo para lijar y pintar o en bruto pulido.',
                'price' => 89.00,
                'stock' => 3,
                'material' => 'PETG',
                'colors' => ['Negro Mate', 'Gris Titanio'],
                'dimensions' => '280 x 260 x 300 mm',
                'weight_grams' => 780,
                'infill_percentage' => 25,
                'layer_height' => '0.16 mm',
                'image_url' => 'https://images.unsplash.com/photo-1578632767115-351597cf2477?auto=format&fit=crop&w=800&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1578632767115-351597cf2477?auto=format&fit=crop&w=800&q=80',
                ],
                'is_featured' => true,
                'is_active' => true,
            ],
        ];

        foreach ($products as $prodData) {
            Product::updateOrCreate(['slug' => $prodData['slug']], $prodData);
        }

        // 4. Pedido estándar de ejemplo
        $auriculares = Product::where('slug', 'soporte-auriculares-rgb-pro')->first();
        $dock = Product::where('slug', 'dock-doble-mandos-ps5-xbox')->first();

        $order = Order::firstOrCreate(
            ['order_number' => 'ORD-2026-0001'],
            [
                'user_id' => $client->id,
                'customer_name' => $client->name,
                'customer_email' => $client->email,
                'customer_phone' => $client->phone,
                'shipping_address' => $client->address,
                'shipping_city' => $client->city,
                'shipping_postal_code' => $client->postal_code,
                'subtotal' => 40.50,
                'shipping_cost' => 0.00,
                'total' => 40.50,
                'payment_method' => 'tarjeta_simulada',
                'payment_status' => 'paid',
                'status' => 'en_impresion',
                'tracking_number' => 'GLS-ES-98472911',
                'notes' => 'Por favor avisar al conserje si no estoy en casa.',
            ]
        );

        if ($order->items()->count() === 0 && $auriculares && $dock) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $auriculares->id,
                'product_name' => $auriculares->name,
                'selected_color' => 'Negro Mate',
                'unit_price' => $auriculares->price,
                'quantity' => 1,
                'subtotal' => $auriculares->price,
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $dock->id,
                'product_name' => $dock->name,
                'selected_color' => 'Blanco Puro',
                'unit_price' => $dock->price,
                'quantity' => 1,
                'subtotal' => $dock->price,
            ]);
        }

        // 5. Encargos a Medida de ejemplo en distintos estados
        // Encargo 1: En estado "presupuestado" (Listo para que el usuario Carlos lo pague desde su perfil)
        CustomOrder::firstOrCreate(
            ['reference_code' => 'ENC-2026-0001'],
            [
                'user_id' => $client->id,
                'title' => 'Soporte articulado VESA para monitor triple con paso de cables',
                'description' => 'Necesito una pieza reforzada con rosca M4 incrustable que soporte un monitor de 24 pulgadas y permita giro de 15º. Adjunto archivo STL de referencia.',
                'material' => 'PETG',
                'color' => 'Negro Carbón',
                'approx_dimensions' => '150 x 120 x 80 mm',
                'infill_percentage' => 60,
                'layer_height' => '0.16 mm',
                'file_path' => null,
                'file_original_name' => 'soporte_vesa_v2_mod.stl',
                'estimated_price' => 38.00,
                'shipping_cost' => 4.95,
                'total_price' => 42.95,
                'status' => 'presupuestado',
                'payment_status' => 'pendiente',
                'admin_notes' => 'Modelo revisado por nuestro ingeniero 3D. El diseño es viable en PETG con 6 perímetros y 60% de relleno gyroid para resistir esfuerzos de fatiga. Presupuesto listo para confirmación y abono.',
                'shipping_address' => $client->address,
                'shipping_city' => $client->city,
                'shipping_postal_code' => $client->postal_code,
                'shipping_phone' => $client->phone,
            ]
        );

        // Encargo 2: En estado "en_impresion" (Ya pagado)
        CustomOrder::firstOrCreate(
            ['reference_code' => 'ENC-2026-0002'],
            [
                'user_id' => $client->id,
                'title' => 'Carcasa a medida para mini PC Raspberry Pi 5 con ventilador Noctua 40mm',
                'description' => 'Caja transparente/gris para servidor doméstico con ranuras de ventilación hexagonal y soporte para SSD NVMe.',
                'material' => 'Resina',
                'color' => 'Gris Imprimación Pro',
                'approx_dimensions' => '95 x 65 x 45 mm',
                'infill_percentage' => 100,
                'layer_height' => '0.05 mm',
                'file_path' => null,
                'file_original_name' => 'rpi5_noctua_case.obj',
                'estimated_price' => 26.50,
                'shipping_cost' => 4.95,
                'total_price' => 31.45,
                'status' => 'en_impresion',
                'payment_status' => 'pagado',
                'payment_method' => 'tarjeta_simulada',
                'paid_at' => now()->subDay(),
                'admin_notes' => 'Impresión iniciada en máquina de resina Anycubic Photon Mono M5s a 50 micras.',
                'tracking_number' => null,
                'shipping_address' => $client->address,
                'shipping_city' => $client->city,
                'shipping_postal_code' => $client->postal_code,
                'shipping_phone' => $client->phone,
            ]
        );

        // Encargo 3: En estado "solicitud_recibida" (Pendiente de que el admin le asigne precio en el panel admin)
        CustomOrder::firstOrCreate(
            ['reference_code' => 'ENC-2026-0003'],
            [
                'user_id' => $client->id,
                'title' => 'Engranaje de batidora industrial descatalogada Braun',
                'description' => 'El engranaje original se desgastó por calor. Tengo las medidas: 32 dientes, diámetro exterior 42mm, eje hexagonal de 8mm. ¿Se puede hacer en TPU duro o Nylon/PETG?',
                'material' => 'PETG',
                'color' => 'Negro Técnico',
                'approx_dimensions' => '42 x 42 x 15 mm',
                'infill_percentage' => 100,
                'layer_height' => '0.12 mm',
                'file_path' => null,
                'file_original_name' => 'foto_engranaje_roto_con_calibre.jpg',
                'estimated_price' => null,
                'shipping_cost' => 4.95,
                'total_price' => null,
                'status' => 'solicitud_recibida',
                'payment_status' => 'pendiente',
                'admin_notes' => null,
                'shipping_address' => $client->address,
                'shipping_city' => $client->city,
                'shipping_postal_code' => $client->postal_code,
                'shipping_phone' => $client->phone,
            ]
        );
    }
}
