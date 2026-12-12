<?php
namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
 
use Faker\Factory as Faker;
 
 
class MuridSeeder extends Seeder
{
    /**
 	* Run the database seeds.
 	*
 	* @`ret`urn void
 	*/
    public function run()
    {
 
    	$faker = Faker::create('id_ID');
 
    	for($i = 1; $i <= 50; $i++){
 
    	      // insert data ke table pegawai menggunakan Faker
    		DB::table('murids')->insert([
    			'nis' => $faker->unique()->numberBetween(100000, 999999),
    			'nama' => $faker->name,
    			'rombel' => $faker->randomElement(['X PMN', 'X HTL', 'X PPLG', 'X TKJ', 'XI PPLG', 'XI TKJ', 'XII PPLG', 'XII PMN', 'XII HTL', 'XII TKJ']),
    			'rayon' => $faker->randomElement(['Tarkal 3', 'Tarkal 2', 'Tarkal 1', 'Bales', 'Kadungora', 'Garteng', 'Al Ikrom 1', 'Al Ikrom 2', 'Al Ikrom 4', 'Al Ikrom 6', 'Al Ikrom 10']),
    			'alamat' => $faker->address,
    			'no_tlp' => $faker->phoneNumber,
    			'jk' => $faker->randomElement(['Laki-laki', 'Perempuan']),
    		]);
 
    	}
 
    }
}

