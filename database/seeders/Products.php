<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class Products extends Seeder
{
    public function run()
    {
        Product::create(['name' => 'Procesador Intel i7', 'price' => 299.99, 'image' => 'https://nimavi.com/wp-content/uploads/2022/11/Intel-core-i7-13700K-02.jpg']);
        Product::create(['name' => 'Tarjeta Gráfica RTX 3060', 'price' => 399.99, 'image' => 'https://tse3.mm.bing.net/th/id/OIP.laOh_LgUKad_tdGJ0fPUwQHaHa?rs=1&pid=ImgDetMain&o=7&rm=3']);
        Product::create(['name' => 'RAM 16GB DDR4', 'price' => 89.99, 'image' => 'https://tse4.mm.bing.net/th/id/OIP.ZICIfjCG2yIR7JMPD2RA8QHaHa?rs=1&pid=ImgDetMain&o=7&rm=3']);
        Product::create(['name' => 'SSD 1TB', 'price' => 129.99, 'image' => 'https://www.flashtrend.com.au/assets/full/SDSSDH3-1T00.jpg?20190121102124']);
        Product::create(['name' => 'Placa Base ASUS', 'price' => 199.99, 'image' => 'https://tse4.mm.bing.net/th/id/OIP.eFk4KuB6o87I0_Mea4_-4wHaGU?rs=1&pid=ImgDetMain&o=7&rm=3']);
        Product::create(['name' => 'Monitor Samsung 27"', 'price' => 189.99, 'image' => 'https://images.samsung.com/is/image/samsung/p6pim/latin/ls27c310ealxzp/gallery/latin-odyssey-g3-27inch-ls27c310ealxzp-539948063?$650_519_PNG$']);

        Product::create(['name' => 'Teclado Mecánico Redragon Kumara', 'price' => 49.99, 'image' => 'https://redragon.es/content/uploads/2020/06/K552RGB-1.png']);

        Product::create(['name' => 'Mouse Logitech G502 HERO', 'price' => 59.99, 'image' => 'https://resource.logitechg.com/content/dam/gaming/en/products/g502-hero/g502-hero-gallery-1.png']);

        Product::create(['name' => 'Memoria RAM Corsair Vengeance 16GB DDR4', 'price' => 79.99, 'image' => 'https://www.corsair.com/corsairmedia/sys_master/productcontent/blog_vengeance_rgb_pro_hero.png']);

        Product::create(['name' => 'SSD Kingston NV2 1TB NVMe', 'price' => 74.99, 'image' => 'https://www.kingston.com/unitedstates/en/images/products/ssd-nv2-nvme-pcie-gen-4x4-sq.jpg']);

        Product::create(['name' => 'Audífonos HyperX Cloud II', 'price' => 99.99, 'image' => 'https://hyperx.com/cdn/shop/products/hx-product-headset-cloud-ii-red-3-lg.jpg']);

        Product::create(['name' => 'Tarjeta Gráfica NVIDIA RTX 3060', 'price' => 349.99, 'image' => 'https://m.media-amazon.com/images/I/71Fz7rBvGkL._AC_SL1500_.jpg']);

    }
}