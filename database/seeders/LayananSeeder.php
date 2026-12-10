<?php

namespace Database\Seeders;

use App\Models\Layanan;
use Illuminate\Database\Seeder;

class LayananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'nama_layanan' => 'Cuci Kering setrika',
                'kategori' => 'Kiloan',
                'harga' => 7000,
                'satuan' => 'Kg',
                'estimasi_waktu' => '2 Hari',
                'deskripsi' => 'Cuci bersih, kering sempurna, dan setrika uap wangi tahan lama.',
                'gambar' => 'images/cuci kering setrika.jpg'
            ],
            [
                'nama_layanan' => 'Cuci kering ',
                'kategori' => 'Kiloan',
                'harga' => 8000,
                'satuan' => 'Kg',
                'estimasi_waktu' => '2 hari',
                'deskripsi' => 'Layanan pencucian pakaian hingga kering total dan wangi tahan lama
                 (tidak termasuk jasa setrika dan lipat)..',
                'gambar' => 'images/cuci keringjpg.jpg'
            ],
            [
                'nama_layanan' => 'Cuci Kering Lipat',
                'kategori' => 'Kiloan',
                'harga' => 5000,
                'satuan' => 'Kg',
                'estimasi_waktu' => '1 Hari',
                'deskripsi' => 'Pakaian dicuci higienis, dikeringkan mesin, dan dilipat rapi tanpa setrika.',
                'gambar' => 'images/cuci kering lipat.jpg'
            ],
            [
                'nama_layanan' => 'Setrika Saja',
                'kategori' => 'Kiloan',
                'harga' => 4500,
                'satuan' => 'Kg',
                'estimasi_waktu' => '1 Hari',
                'deskripsi' => 'Setrika uap  anti-gosong membuat pakaian licin dan bebas kusut.',
                'gambar' => 'images/setrikajpg.jpg'
            ],
            [
                'nama_layanan' => 'Dry Clean Jas & Blazer',
                'kategori' => 'Satuan',
                'harga' => 35000,
                'satuan' => 'Pcs',
                'estimasi_waktu' => '3 Hari',
                'deskripsi' => 'Perawatan khusus bahan sensitif agar bentuk dan warna jas tetap terjaga.',
                'gambar' => 'images/jas.jpg'
            ],
            [
                'nama_layanan' => 'Cuci Bedcover Besar/Kecil',
                'kategori' => 'Satuan',
                'harga' => 30000,
                'satuan' => 'Pcs',
                'estimasi_waktu' => '2 Hari',
                'deskripsi' => 'Pencucian mendalam bebas tungau dan bau apek dengan pengeringan maksimal.',
                'gambar' => 'images/bcv.jpg'
            ],
            [
                'nama_layanan' => 'Sepatu',
                'kategori' => 'Treatment',
                'harga' => 40000,
                'satuan' => 'Pasang',
                'estimasi_waktu' => '3 Hari',
                'deskripsi' => 'Membersih kan seluruh area sepatu,hingga tali sepatu.',
                'gambar' => 'images/sepatu.jpg'
            ],
            [
                'nama_layanan' => 'Cuci Karpet',
                'kategori' => 'Meteran',
                'harga' => 15000,
                'satuan' => 'Meter',
                'estimasi_waktu' => '4 Hari',
                'deskripsi' => 'Pencucian karpet menggunakan sikat khusus dan antibakteri.',
                'gambar' => 'images/karpet.jpg'
            ],
            [
                'nama_layanan' => 'Cuci Boneka',
                'kategori' => 'Satuan',
                'harga' => 25000,
                'satuan' => 'Pcs',
                'estimasi_waktu' => '2 Hari',
                'deskripsi' => 'Mengembalikan kelembutan bulu boneka dan menghilangkan debu menempel.',
                'gambar' => 'images/boneka.jpg'
            ],
            [
                'nama_layanan' => 'Cuci Gorden',
                'kategori' => 'Meteran',
                'harga' => 12000,
                'satuan' => 'Meter',
                'estimasi_waktu' => '3 Hari',
                'deskripsi' => 'Pembersihan noda dan debu pada gorden tanpa merusak serat kain.',
                'gambar' => 'images/gorden.jpg'
            ],
        ];

        foreach ($data as $item) {
            Layanan::create($item);
        }
    }
}
