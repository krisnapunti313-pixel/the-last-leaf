<?php

namespace Database\Seeders;

use App\Models\Tanaman;
use Illuminate\Database\Seeder;

class TanamanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama' => 'Sunflower',
                'nama_latin' => 'Helianthus annuus',
                'deskripsi' => 'Bunga matahari merupakan tanaman berbunga besar dengan kelopak berwarna kuning cerah dan bagian tengah berwarna cokelat. Tanaman ini dikenal karena bunganya yang menghadap ke arah cahaya matahari saat masih muda.',
                'manfaat' => 'Bijinya dapat dikonsumsi, diolah menjadi minyak, serta bunganya dapat digunakan sebagai tanaman hias.',
                'halaman' => null,
            ],
            [
                'nama' => 'Tulip',
                'nama_latin' => 'Tulipa',
                'deskripsi' => 'Tulip merupakan tanaman hias yang memiliki bunga dengan bentuk menyerupai cangkir. Bunganya mempunyai beragam warna seperti merah, kuning, putih, ungu, dan merah muda.',
                'manfaat' => 'Sebagai tanaman hias, dekorasi taman, dan bunga potong untuk rangkaian bunga.',
                'halaman' => 12,
            ],
            [
                'nama' => 'Monstera',
                'nama_latin' => 'Monstera deliciosa',
                'deskripsi' => 'Tanaman hias berdaun besar dengan lubang alami.',
                'manfaat' => 'Penghias dan pelembap ruangan.',
                'halaman' => 13,
            ],
            [
                'nama' => 'Bambu',
                'nama_latin' => 'Bambusoideae',
                'deskripsi' => 'Bambu merupakan kelompok tanaman rumput-rumputan yang memiliki batang beruas, kuat, dan tumbuh tegak. Tanaman ini banyak ditemukan di wilayah tropis.',
                'manfaat' => 'Digunakan sebagai bahan bangunan, kerajinan, furnitur, serta membantu menjaga kestabilan tanah.',
                'halaman' => 21,
            ],
            [
                'nama' => 'Marigold',
                'nama_latin' => 'Tagetes erecta',
                'deskripsi' => 'Marigold adalah tanaman berbunga dengan warna cerah seperti kuning dan oranye. Bunganya memiliki banyak lapisan kelopak yang indah.',
                'manfaat' => 'Sebagai tanaman hias, menarik serangga penyerbuk, dan dapat dimanfaatkan sebagai tanaman pendamping di kebun.',
                'halaman' => 24,
            ],
            [
                'nama' => 'Strawberry',
                'nama_latin' => 'Fragaria × ananassa',
                'deskripsi' => 'Strawberry merupakan tanaman buah berukuran kecil dengan warna merah cerah, rasa manis sedikit asam, dan bintik-bintik kecil di permukaan buahnya.',
                'manfaat' => 'Dapat dikonsumsi langsung, diolah menjadi jus, selai, makanan penutup, serta mengandung vitamin C dan antioksidan.',
                'halaman' => 26,
            ],
        ];

        foreach ($data as $item) {
            Tanaman::updateOrCreate(['nama' => $item['nama']], $item);
        }
    }
}