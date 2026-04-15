<?php

namespace Database\Seeders;

use App\Models\Labor;
use Illuminate\Database\Seeder;

class LaborSeeder extends Seeder
{
    public function run(): void
    {
        $brand = 'HISENSE';
        $labors = [
            // --- TELEVISION (LED) ---
            ['cat' => 'TV', 'type' => '32', 'prod' => 'Televisen (LED)', 'level' => 'MINOR', 'buyer' => 110000, 'boss' => 110000],
            ['cat' => 'TV', 'type' => '32', 'prod' => 'Televisen (LED)', 'level' => 'MAJOR', 'buyer' => 155000, 'boss' => 155000],
            
            ['cat' => 'TV', 'type' => '32 - 42', 'prod' => 'Televisen (LED)', 'level' => 'MINOR', 'buyer' => 120000, 'boss' => 120000],
            ['cat' => 'TV', 'type' => '32 - 42', 'prod' => 'Televisen (LED)', 'level' => 'MAJOR', 'buyer' => 190000, 'boss' => 190000],
            
            ['cat' => 'TV', 'type' => '43 - 50', 'prod' => 'Televisen (LED)', 'level' => 'MINOR', 'buyer' => 150000, 'boss' => 150000],
            ['cat' => 'TV', 'type' => '43 - 50', 'prod' => 'Televisen (LED)', 'level' => 'MAJOR', 'buyer' => 235000, 'boss' => 235000],
            
            ['cat' => 'TV', 'type' => '50>', 'prod' => 'Televisen (LED)', 'level' => 'MINOR', 'buyer' => 180000, 'boss' => 180000],
            ['cat' => 'TV', 'type' => '50>', 'prod' => 'Televisen (LED)', 'level' => 'MAJOR', 'buyer' => 250000, 'boss' => 250000],
            
            ['cat' => 'TV', 'type' => '75 (Merah Putih)', 'prod' => 'Televisen (LED)', 'level' => 'MINOR', 'buyer' => 240000, 'boss' => 240000],
            ['cat' => 'TV', 'type' => '75 (Merah Putih)', 'prod' => 'Televisen (LED)', 'level' => 'MAJOR', 'buyer' => 350000, 'boss' => 350000],

            // --- WASHING MACHINE ---
            ['cat' => 'MESIN CUCI', 'type' => 'Twin Tub (WSAK)', 'prod' => 'Washing Machine', 'level' => 'MINOR', 'buyer' => 90000, 'boss' => 90000],
            ['cat' => 'MESIN CUCI', 'type' => 'Twin Tub (WSAK)', 'prod' => 'Washing Machine', 'level' => 'MAJOR', 'buyer' => 125000, 'boss' => 125000],
            
            ['cat' => 'MESIN CUCI', 'type' => 'Top Load (WTAG/WTJA)', 'prod' => 'Washing Machine', 'level' => 'MINOR', 'buyer' => 100000, 'boss' => 100000],
            ['cat' => 'MESIN CUCI', 'type' => 'Top Load (WTAG/WTJA)', 'prod' => 'Washing Machine', 'level' => 'MAJOR', 'buyer' => 140000, 'boss' => 140000],
            
            ['cat' => 'MESIN CUCI', 'type' => 'Front Load (WFQ)', 'prod' => 'Washing Machine', 'level' => 'MINOR', 'buyer' => 115000, 'boss' => 115000],
            ['cat' => 'MESIN CUCI', 'type' => 'Front Load (WFQ)', 'prod' => 'Washing Machine', 'level' => 'MAJOR', 'buyer' => 160000, 'boss' => 160000],
            ['cat' => 'MESIN CUCI', 'type' => 'Front Load (WFQ)', 'prod' => 'Washing Machine', 'level' => 'SPESIAL', 'buyer' => 80000, 'boss' => 80000], // Instalasi

            // --- REFRIGERATOR ---
            ['cat' => 'KULKAS', 'type' => 'Single Door (RR198)', 'prod' => 'Refrigator', 'level' => 'MINOR', 'buyer' => 85000, 'boss' => 85000],
            ['cat' => 'KULKAS', 'type' => 'Single Door (RR198)', 'prod' => 'Refrigator', 'level' => 'MAJOR', 'buyer' => 175000, 'boss' => 175000],
            
            ['cat' => 'KULKAS', 'type' => 'Two Door (RT266)', 'prod' => 'Refrigator', 'level' => 'MINOR', 'buyer' => 110000, 'boss' => 110000],
            ['cat' => 'KULKAS', 'type' => 'Two Door (RT266)', 'prod' => 'Refrigator', 'level' => 'MAJOR', 'buyer' => 190000, 'boss' => 190000],
            
            ['cat' => 'KULKAS', 'type' => 'Side By Side (RS66/RQ75/RQ788)', 'prod' => 'Refrigator', 'level' => 'MINOR', 'buyer' => 120000, 'boss' => 120000],
            ['cat' => 'KULKAS', 'type' => 'Side By Side (RS66/RQ75/RQ788)', 'prod' => 'Refrigator', 'level' => 'MAJOR', 'buyer' => 210000, 'boss' => 210000],

            // --- AC (AN) ---
            ['cat' => 'AC', 'type' => '0,5 - 1,5 PK (05-09-0,12)', 'prod' => 'AC(AN)', 'level' => 'MINOR', 'buyer' => 95000, 'boss' => 95000],
            ['cat' => 'AC', 'type' => '0,5 - 1,5 PK (05-09-0,12)', 'prod' => 'AC(AN)', 'level' => 'MAJOR', 'buyer' => 180000, 'boss' => 180000],
            ['cat' => 'AC', 'type' => '0,5 - 1,5 PK (05-09-0,12)', 'prod' => 'AC(AN)', 'level' => 'SPESIAL', 'buyer' => 200000, 'boss' => 200000],
            
            ['cat' => 'AC', 'type' => '2PK 18', 'prod' => 'AC(AN)', 'level' => 'MINOR', 'buyer' => 100000, 'boss' => 100000],
            ['cat' => 'AC', 'type' => '2PK 18', 'prod' => 'AC(AN)', 'level' => 'MAJOR', 'buyer' => 200000, 'boss' => 200000],
            ['cat' => 'AC', 'type' => '2PK 18', 'prod' => 'AC(AN)', 'level' => 'SPESIAL', 'buyer' => 240000, 'boss' => 240000],
            
            ['cat' => 'AC', 'type' => 'DUCT(AUF)', 'prod' => 'AC(AN)', 'level' => 'MINOR', 'buyer' => 250000, 'boss' => 250000],
            ['cat' => 'AC', 'type' => 'DUCT(AUF)', 'prod' => 'AC(AN)', 'level' => 'MAJOR', 'buyer' => 800000, 'boss' => 800000],
        ];

        foreach ($labors as $l) {
            Labor::create([
                'brand'         => $brand,
                'unit_category' => $l['cat'],
                'unit_type'     => $l['type'],
                'product_type'  => $l['prod'],
                'warranty_type' => 'Internal',
                'job_level'     => $l['level'],
                'price_buyer'   => $l['buyer'],
                'price_boss'    => $l['boss'],
            ]);
        }
    }
}