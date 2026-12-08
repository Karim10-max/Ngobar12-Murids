<?php
 
namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Rombel;
 
class RombelSeeder extends Seeder
{
    /**
 	* Run the database seeds.
 	*
 	* @return void
 	*/
    public function run()
{
    $daftarRombel = [
        'X PPLG',
        'X TKJ',
        'X PMN',
        'x HTL',
        'XI PPLG',
        'XI TKJ',
        'XI PMN',
        'XI HTL',
        'XII PPLG',
        'XII TKJ',
        'XII PMN',
        'XII HTL'
    ];

    foreach ($daftarRombel as $rombel) {
        Rombel::create([
            'nama_rombel' => $rombel,
        ]);
    }
}
}