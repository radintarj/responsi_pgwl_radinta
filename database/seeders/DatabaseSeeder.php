<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed Lokasi Titik (Point) - Posko, Pengungsian, Puskesmas di Cilacap
        DB::table('lokasi_titik')->insert([
            ['nama' => 'Posko Bencana Cilacap Kota', 'jenis' => 'posko', 'deskripsi' => 'Posko utama penanggulangan bencana Kota Cilacap', 'latitude' => -7.7246, 'longitude' => 109.0133, 'kecamatan' => 'Cilacap Tengah', 'foto' => null, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Tempat Pengungsian Stadion Wijayakusuma', 'jenis' => 'pengungsian', 'deskripsi' => 'Stadion sebagai titik kumpul pengungsian kapasitas 5000 jiwa', 'latitude' => -7.7289, 'longitude' => 109.0178, 'kecamatan' => 'Cilacap Tengah', 'foto' => null, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Puskesmas Cilacap Tengah', 'jenis' => 'puskesmas', 'deskripsi' => 'Puskesmas siaga bencana 24 jam', 'latitude' => -7.7302, 'longitude' => 109.0201, 'kecamatan' => 'Cilacap Tengah', 'foto' => null, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Pos Pemadam Kebakaran Cilacap', 'jenis' => 'damkar', 'deskripsi' => 'Pos damkar siap siaga penanggulangan bencana', 'latitude' => -7.7215, 'longitude' => 109.0098, 'kecamatan' => 'Cilacap Utara', 'foto' => null, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Posko Bencana Kesugihan', 'jenis' => 'posko', 'deskripsi' => 'Posko penanggulangan bencana wilayah Kesugihan', 'latitude' => -7.6845, 'longitude' => 109.0534, 'kecamatan' => 'Kesugihan', 'foto' => null, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Tempat Pengungsian Sidareja', 'jenis' => 'pengungsian', 'deskripsi' => 'Titik evakuasi warga rawan banjir Sidareja', 'latitude' => -7.6234, 'longitude' => 108.8765, 'kecamatan' => 'Sidareja', 'foto' => null, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'RSUD Cilacap', 'jenis' => 'puskesmas', 'deskripsi' => 'Rumah sakit rujukan utama bencana Kabupaten Cilacap', 'latitude' => -7.7198, 'longitude' => 109.0156, 'kecamatan' => 'Cilacap Tengah', 'foto' => null, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Posko Bencana Jeruklegi', 'jenis' => 'posko', 'deskripsi' => 'Posko siaga bencana wilayah Jeruklegi', 'latitude' => -7.6512, 'longitude' => 109.0321, 'kecamatan' => 'Jeruklegi', 'foto' => null, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Seed Jalur Evakuasi (Line)
        DB::table('jalur_evakuasi')->insert([
            [
                'nama' => 'Jalur Evakuasi Primer Cilacap - Banjarsari',
                'jenis' => 'primer',
                'deskripsi' => 'Jalur utama evakuasi dari pesisir menuju dataran tinggi',
                'koordinat' => json_encode([[-7.7246, 109.0133], [-7.7189, 109.0089], [-7.7102, 108.9987], [-7.6987, 108.9876]]),
                'kecamatan' => 'Cilacap Tengah',
                'panjang_km' => 12,
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nama' => 'Jalur Evakuasi Sekunder Kawunganten',
                'jenis' => 'sekunder',
                'deskripsi' => 'Jalur alternatif evakuasi wilayah Kawunganten menuju Majenang',
                'koordinat' => json_encode([[-7.6678, 108.9234], [-7.6512, 108.9056], [-7.6345, 108.8912], [-7.6234, 108.8765]]),
                'kecamatan' => 'Kawunganten',
                'panjang_km' => 8,
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nama' => 'Jalur Evakuasi Darurat Pesisir Adipala',
                'jenis' => 'darurat',
                'deskripsi' => 'Jalur darurat evakuasi tsunami dari pesisir Adipala',
                'koordinat' => json_encode([[-7.6823, 109.1056], [-7.6712, 109.0934], [-7.6601, 109.0812], [-7.6490, 109.0690]]),
                'kecamatan' => 'Adipala',
                'panjang_km' => 6,
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nama' => 'Jalur Evakuasi Primer Nusawungu',
                'jenis' => 'primer',
                'deskripsi' => 'Jalur evakuasi utama wilayah Nusawungu menghindari banjir rob',
                'koordinat' => json_encode([[-7.6234, 109.1823], [-7.6156, 109.1701], [-7.6078, 109.1579], [-7.6000, 109.1457]]),
                'kecamatan' => 'Nusawungu',
                'panjang_km' => 5,
                'created_at' => now(), 'updated_at' => now()
            ],
        ]);

        // Seed Kawasan Rawan Bencana (Polygon)
        DB::table('kawasan_rawan')->insert([
            [
                'nama' => 'Kawasan Rawan Banjir DAS Serayu',
                'jenis_bencana' => 'banjir',
                'tingkat_risiko' => 'tinggi',
                'deskripsi' => 'Kawasan di sepanjang DAS Serayu rawan banjir tahunan saat musim hujan',
                'koordinat' => json_encode([[-7.6845, 109.0534], [-7.6901, 109.0678], [-7.7012, 109.0756], [-7.7089, 109.0623], [-7.6978, 109.0456], [-7.6845, 109.0534]]),
                'kecamatan' => 'Kesugihan',
                'luas_ha' => 2340.50,
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nama' => 'Kawasan Rawan Tsunami Pesisir Cilacap',
                'jenis_bencana' => 'tsunami',
                'tingkat_risiko' => 'tinggi',
                'deskripsi' => 'Kawasan pesisir selatan Cilacap sangat rawan terdampak tsunami Samudra Hindia',
                'koordinat' => json_encode([[-7.7456, 109.0023], [-7.7523, 109.0234], [-7.7601, 109.0412], [-7.7534, 109.0567], [-7.7389, 109.0389], [-7.7312, 109.0178], [-7.7456, 109.0023]]),
                'kecamatan' => 'Cilacap Selatan',
                'luas_ha' => 1560.75,
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nama' => 'Kawasan Rawan Longsor Majenang',
                'jenis_bencana' => 'longsor',
                'tingkat_risiko' => 'sedang',
                'deskripsi' => 'Perbukitan Majenang rawan longsor terutama saat curah hujan tinggi',
                'koordinat' => json_encode([[-7.5234, 108.7812], [-7.5156, 108.7956], [-7.5023, 108.8089], [-7.4945, 108.7934], [-7.5078, 108.7723], [-7.5234, 108.7812]]),
                'kecamatan' => 'Majenang',
                'luas_ha' => 890.25,
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nama' => 'Kawasan Rawan Banjir Sidareja',
                'jenis_bencana' => 'banjir',
                'tingkat_risiko' => 'sedang',
                'deskripsi' => 'Dataran rendah Sidareja rawan genangan banjir musim hujan',
                'koordinat' => json_encode([[-7.6234, 108.8765], [-7.6312, 108.8923], [-7.6412, 108.9012], [-7.6367, 108.9156], [-7.6245, 108.9023], [-7.6134, 108.8867], [-7.6234, 108.8765]]),
                'kecamatan' => 'Sidareja',
                'luas_ha' => 1120.00,
                'created_at' => now(), 'updated_at' => now()
            ],
        ]);
    }
}
