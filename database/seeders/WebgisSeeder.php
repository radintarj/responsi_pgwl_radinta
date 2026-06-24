<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lokasi;
use App\Models\Jalur;
use App\Models\Wilayah;

class WebgisSeeder extends Seeder
{
    public function run(): void
    {
        // ===== SEED TITIK BENCANA (POINT) =====
        $lokasi = [
            [
                'nama_lokasi'      => 'Desa Kesugihan - Banjir Bandang',
                'jenis_bencana'    => 'Banjir',
                'latitude'         => -7.6892,
                'longitude'        => 109.0547,
                'tanggal_kejadian' => '2024-02-15',
                'keterangan'       => 'Banjir bandang akibat luapan Sungai Serayu, merendam 200 rumah warga.',
            ],
            [
                'nama_lokasi'      => 'Gunung Slamet - Jalur Lava',
                'jenis_bencana'    => 'Erupsi Gunung',
                'latitude'         => -7.2417,
                'longitude'        => 109.2083,
                'tanggal_kejadian' => '2023-08-22',
                'keterangan'       => 'Potensi aliran lava dan abu vulkanik dari Gunung Slamet.',
            ],
            [
                'nama_lokasi'      => 'Pantai Teluk Penyu - Ancaman Tsunami',
                'jenis_bencana'    => 'Tsunami',
                'latitude'         => -7.7389,
                'longitude'        => 109.0167,
                'tanggal_kejadian' => null,
                'keterangan'       => 'Zona rawan tsunami berdasarkan peta BMKG, ketinggian gelombang estimasi 5-10 meter.',
            ],
            [
                'nama_lokasi'      => 'Bukit Pring - Tanah Longsor',
                'jenis_bencana'    => 'Longsor',
                'latitude'         => -7.4550,
                'longitude'        => 108.9800,
                'tanggal_kejadian' => '2024-01-10',
                'keterangan'       => 'Longsor material tanah liat saat musim hujan, mengancam 3 dusun.',
            ],
            [
                'nama_lokasi'      => 'Kecamatan Jeruklegi - Kekeringan',
                'jenis_bencana'    => 'Kekeringan',
                'latitude'         => -7.6200,
                'longitude'        => 108.9300,
                'tanggal_kejadian' => '2023-09-01',
                'keterangan'       => 'Kekeringan parah, 1.500 warga kekurangan air bersih selama 3 bulan.',
            ],
        ];

        foreach ($lokasi as $item) {
            Lokasi::create($item);
        }

        // ===== SEED JALUR EVAKUASI (LINESTRING) =====
        $jalur = [
            [
                'nama_jalur'  => 'Jalur Evakuasi Pantai Utara - Kota Cilacap',
                'jenis_jalur' => 'Jalur Evakuasi Primer',
                'koordinat'   => json_encode([
                    [109.0050, -7.7400],
                    [109.0120, -7.7350],
                    [109.0200, -7.7280],
                    [109.0300, -7.7200],
                    [109.0400, -7.7100],
                ]),
                'keterangan'  => 'Jalur utama evakuasi dari zona pantai menuju titik kumpul di Lap. Karangklesem.',
            ],
            [
                'nama_jalur'  => 'Jalur Evakuasi Banjir Sungai Serayu',
                'jenis_jalur' => 'Jalur Evakuasi Sekunder',
                'koordinat'   => json_encode([
                    [109.0600, -7.6900],
                    [109.0500, -7.6800],
                    [109.0400, -7.6700],
                    [109.0350, -7.6600],
                ]),
                'keterangan'  => 'Jalur evakuasi banjir menuju Balai Desa Kesugihan sebagai titik pengungsian.',
            ],
            [
                'nama_jalur'  => 'Jalur Evakuasi Longsor Pegunungan Barat',
                'jenis_jalur' => 'Jalur Darurat',
                'koordinat'   => json_encode([
                    [108.9700, -7.4600],
                    [108.9850, -7.4700],
                    [109.0000, -7.4800],
                    [109.0200, -7.4900],
                ]),
                'keterangan'  => 'Jalur darurat menghindari zona longsor di wilayah pegunungan barat Cilacap.',
            ],
        ];

        foreach ($jalur as $item) {
            Jalur::create($item);
        }

        // ===== SEED WILAYAH RISIKO (POLYGON) =====
        $wilayah = [
            [
                'nama_wilayah'   => 'Zona Risiko Tsunami - Kecamatan Cilacap Selatan',
                'tingkat_risiko' => 'tinggi',
                'jenis_bencana'  => 'Tsunami',
                'koordinat'      => json_encode([
                    [108.9900, -7.7500],
                    [109.0400, -7.7500],
                    [109.0400, -7.7100],
                    [108.9900, -7.7100],
                    [108.9900, -7.7500],
                ]),
                'keterangan'     => 'Zona merah tsunami berdasarkan model inundasi BMKG, jarak < 500m dari garis pantai.',
            ],
            [
                'nama_wilayah'   => 'Zona Rawan Banjir - DAS Serayu Hilir',
                'tingkat_risiko' => 'sedang',
                'jenis_bencana'  => 'Banjir',
                'koordinat'      => json_encode([
                    [109.0300, -7.7000],
                    [109.0800, -7.7000],
                    [109.0800, -7.6500],
                    [109.0300, -7.6500],
                    [109.0300, -7.7000],
                ]),
                'keterangan'     => 'Dataran banjir Sungai Serayu, berpotensi tergenang saat curah hujan >100mm/hari.',
            ],
            [
                'nama_wilayah'   => 'Zona Rawan Longsor - Pegunungan Barat',
                'tingkat_risiko' => 'tinggi',
                'jenis_bencana'  => 'Longsor',
                'koordinat'      => json_encode([
                    [108.9400, -7.4000],
                    [109.0000, -7.4000],
                    [109.0000, -7.5000],
                    [108.9400, -7.5000],
                    [108.9400, -7.4000],
                ]),
                'keterangan'     => 'Lereng curam dengan tanah lempung, rawan longsor saat intensitas hujan tinggi.',
            ],
            [
                'nama_wilayah'   => 'Zona Buffer Gunung Slamet - Radius 10km',
                'tingkat_risiko' => 'sedang',
                'jenis_bencana'  => 'Erupsi Gunung',
                'koordinat'      => json_encode([
                    [109.1200, -7.1800],
                    [109.3000, -7.1800],
                    [109.3000, -7.3000],
                    [109.1200, -7.3000],
                    [109.1200, -7.1800],
                ]),
                'keterangan'     => 'Kawasan buffer 10km Gunung Slamet, potensi hujan abu dan aliran piroklastik.',
            ],
            [
                'nama_wilayah'   => 'Zona Kekeringan Meteorologis - Cilacap Timur',
                'tingkat_risiko' => 'rendah',
                'jenis_bencana'  => 'Kekeringan',
                'koordinat'      => json_encode([
                    [109.1000, -7.5500],
                    [109.2500, -7.5500],
                    [109.2500, -7.6800],
                    [109.1000, -7.6800],
                    [109.1000, -7.5500],
                ]),
                'keterangan'     => 'Wilayah dengan curah hujan rendah, rawan kekeringan pada musim kemarau panjang.',
            ],
        ];

        foreach ($wilayah as $item) {
            Wilayah::create($item);
        }

        $this->command->info('✅ Data WebGIS Kebencanaan Cilacap berhasil di-seed!');
    }
}
