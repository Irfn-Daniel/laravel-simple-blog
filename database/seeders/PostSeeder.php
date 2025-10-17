<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('posts')->insert([
            [
            'title' => 'Apakah itu Sungai Besar?',
            'description' => "Sungai Besar merupakan pusat bandar di daerah Sabak Bernam. Sungai Besar terletak di sebelah barat daya pusat bandar daerah Sabak Bernam. Kedudukannya ialah kira-kira 7 kilometer dari Sekolah Agama Menengah Tinggi Sultan Salahuddin Abdul Aziz Shah, Batu 38, Sabak Bernam. Manakala, Sekolah Agama Menengah Tengku Ampuan Jemaah, terletak kira-kira 3 kilometer dari pekan Sungai Besar yang hanya mengambil masa selama 5 minit dengan menaiki kereta. Kawasan ini terletak lebih kurang 120 kilometer dari utara Kuala Lumpur. Perjalanan dengan menaiki kereta dari Sekolah Agama Menengah Tinggi Sultan Salahuddin Abdul Aziz Shah, Batu 38, Sabak Bernam ke Sungai Besar mengambil masa kira-kira 15 minit.\n\nPenduduk Sungai Besar dianggarkan berjumlah 22,673 dan 43% adalah dalam lingkungan umur antara 20 tahun ke 55 tahun. Daripada jumlah keseluruhan penduduknya, 73% terdiri dari Melayu (kebanyakannya berketurunan Banjar, Jawa, dan Kampar), Cina (23%) dan India (3.5%).\n\nMajoriti penduduk Sungai Besar terdiri daripada kaum tani pengusaha industri kecil dan sederhana dan nelayan. Bersawah padi adalah pekerjaan utama, selain berkebun kelapa , kelapa sawit serta menangkap ikan dan perusahaan kerepek. Sungai Besar menjadi pusat pentadbiran Majlis Daerah Sabak Bernam di mana pejabat-pejabat kerajaaan dan Majlis Daerah terletak di pekan Sungai Besar.\n\nKini Sungai Besar semakin pesat membangun dari segi fizikal. Pekan Sungai Besar semakin berkembang menunjukkan kepesatan ekonomi para penduduknya. Sungai Besar merupakan salah satu dari 9 kawasan yang dikenal pasti untuk dibangunkan oleh Kerajaan Negeri Selangor bagi tujuan perumahan, industri kecil dan sederhana, institusi-institusi pendidikan dan pertanian serta akuakultur.\n\nPandang darat dari ciri budaya ialah kedai-kedai, pasar awam, rumah-rumah, stadium, sekolah-sekolah, stesen bas dan banyak lagi manakala pandang darat dari ciri fizikal ialah laut, pokok-pokok dan kawasan guna tanah.",
            'image' => '1760707063.png',
            'image_description' => "Lihatlah pemandangan Sungai Besar yang indah dan cantik.\n\nLihatlah, inilah NGB.",
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
            ],
            [
            'title' => 'Bagaimana mahu ke Sungai Besar?',
            'description' => "Naiklah bas. Bas ke Sungai Besar sentiasa ada pada setiap hari, bila-bila masa, di stesen-stesen bas yang terdekat.\n\nMarikah ke Sungai Besar untuk melihat NGB dan makan burger bakar di Cendol Atok Sungai Besar.",
            'image' => '1760715074.jpg',
            'image_description' => "Terminal Bas Sentral Sungai Besar, dimana NGBas beroperasi.",
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
            ],
            
        ]);
    }
}
