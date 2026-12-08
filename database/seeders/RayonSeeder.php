<?php
 
namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Rayon;
 
class RayonSeeder extends Seeder
{
    /**
 	* Run the database seeds.
 	*
 	* @return void
 	*/
    public function run()
{
    $daftarRayon = [
        'Tarkal 3',
        'Tarkal 2',
        'Tarkal 1',
        'Bales',            
        'Kadungora',
        'Garteng',
        'Al Ikrom 1',
        'Al Ikrom 2',
        'Al Ikrom 4',
        'Al Ikrom 6',
        'Al Ikrom 7',
        'Al Ikrom 10'
    ];

    foreach ($daftarRayon as $rayon) {
        Rayon::create([
            'nama_rayon' => $rayon,
        ]);
    }
}
}