<?php
namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
 
use Faker\Factory as Faker;
 
 
class RayonSeeder extends Seeder
{
    /**
 	* Run the database seeds.
 	*
 	* @return void
 	*/
    public function run()
    {
 
    	$faker = Faker::create('id_ID');
 
    	for($i = 1; $i <=12; $i++){
 
    	      // insert data ke table rayons menggunakan Faker
    		DB::table('rayons')->insert([
    			'nama_rayon' => $faker->randomElement(['Tarkal 3', 'Tarkal 2', 'Tarkal 1', 'Bales', 'Kadungora', 'Garteng', 'Al Ikrom 1', 'Al Ikrom 2', 'Al Ikrom 4', 'Al Ikrom 6', 'Al Ikrom 10'])
    		]);
 
    	}
 
    }
}

