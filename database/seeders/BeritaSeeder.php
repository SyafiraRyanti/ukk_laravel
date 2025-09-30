<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BeritaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $beritalist = [
            [
                'judul' => 'Beasiswa',
                'gambar' => 'https://ruangatas.com/wp-content/uploads/2023/10/Picsart_23-10-12_16-15-19-734-scaled.jpg',
                'isi' => 'Kampanye Keselamatan Berkendara,Astra Honda Motor Resmikan Sapety Riding SMKN 4 Tasikmalaya',
            ],
            [
                'judul' => 'Beasiswa',
                'gambar' => 'https://ruangatas.com/wp-content/uploads/2023/10/Picsart_23-10-12_16-15-19-734-scaled.jpg',
                'isi' => 'Kampanye Keselamatan Berkendara,Astra Honda Motor Resmikan Sapety Riding SMKN 4 Tasikmalaya',
            ],
            [
                'judul' => 'Beasiswa',
                'gambar' => 'https://ruangatas.com/wp-content/uploads/2023/10/Picsart_23-10-12_16-15-19-734-scaled.jpg',
                'isi' => 'Kampanye Keselamatan Berkendara,Astra Honda Motor Resmikan Sapety Riding SMKN 4 Tasikmalaya',
            ]
        ];

        DB::table('beritas')->insert($beritalist);
    }
}
