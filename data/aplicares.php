<?php
declare(strict_types=1);

return [
    'id'          => 'aplicares',
    'section_num' => '2',
    'name'        => 'Aplicares',
    'tagline'     => 'Web Service ketersediaan tempat tidur / kamar Rumah Sakit.',
    'icon'        => 'bed',
    'accent'      => '#0EA5A4',
    'base_url'    => 'https://apijkn-dev.bpjs-kesehatan.go.id',
    'auth_type'   => 'hmac',
    'auth_label'  => 'HMAC-SHA256 (JSON)',
    'pages'       => [
        [
            'id'      => 'ketersediaan-kamar',
            'code'    => '2',
            'title'   => 'Ketersediaan Kamar',
            'type'    => 'endpoints',
            'summary' => 'Integrasi data kelas ruang rawat dan ketersediaan tempat tidur (bed availability) Rumah Sakit ke sistem Aplicares BPJS Kesehatan. Format: JSON.',
            'endpoints' => [
                [
                    'id'           => 'aplicares-ref-kelas',
                    'code'         => '2.1',
                    'title'        => 'Referensi Kamar',
                    'method'       => 'GET',
                    'url'          => '{Base URL}/aplicaresws/rest/ref/kelas',
                    'summary'      => 'Referensi Kamar (kode dan nama kelas ruang rawat sesuai mapping BPJS Kesehatan).',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'headers'      => [
                        ['name' => 'Content-Type', 'value' => 'application/json'],
                    ],
                    'response'     => <<<'JSON'
{
  "metadata": { "code": 1, "message": "OK", "totalitems": 16 },
  "response": {
    "list": [
      { "kodekelas": "NON", "namakelas": "-" },
      { "kodekelas": "VVP", "namakelas": "VVIP" }
    ]
  }
}
JSON,
                ],
                [
                    'id'           => 'aplicares-bed-update',
                    'code'         => '2.2',
                    'title'        => 'Update Ketersediaan Tempat Tidur',
                    'method'       => 'POST',
                    'url'          => '{Base URL}/aplicaresws/rest/bed/update/{kodeppk}',
                    'summary'      => 'Update Ketersediaan Tempat Tidur pada ruangan Rumah Sakit.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'headers'      => [
                        ['name' => 'Content-Type', 'value' => 'application/json'],
                    ],
                    'params'       => [
                        ['name' => 'kodeppk', 'in' => 'path', 'desc' => 'Kode PPK / Faskes Rumah Sakit (8 digit)', 'example' => '0301R001'],
                        ['name' => 'kodekelas', 'in' => 'body', 'desc' => 'Kode kelas ruang rawat sesuai dengan mapping BPJS Kesehatan'],
                        ['name' => 'koderuang', 'in' => 'body', 'desc' => 'Kode ruangan Rumah Sakit'],
                        ['name' => 'namaruang', 'in' => 'body', 'desc' => 'Nama ruang rawat Rumah Sakit'],
                        ['name' => 'kapasitas', 'in' => 'body', 'desc' => 'Kapasitas ruang Rumah Sakit'],
                        ['name' => 'tersedia', 'in' => 'body', 'desc' => 'Jumlah tempat tidur yang kosong / dapat ditempati pasien baru'],
                        ['name' => 'tersediapria *', 'in' => 'body', 'desc' => 'Jumlah tempat tidur kosong untuk pasien baru laki-laki'],
                        ['name' => 'tersediawanita *', 'in' => 'body', 'desc' => 'Jumlah tempat tidur kosong untuk pasien baru perempuan'],
                        ['name' => 'tersediapriawanita *', 'in' => 'body', 'desc' => 'Jumlah tempat tidur kosong untuk pasien baru laki-laki atau perempuan'],
                    ],
                    'request'      => <<<'JSON'
{
  "kodekelas": "VIP",
  "koderuang": "RG01",
  "namaruang": "Ruang Anggrek VIP",
  "kapasitas": "20",
  "tersedia": "10",
  "tersediapria": "0",
  "tersediawanita": "0",
  "tersediapriawanita": "0"
}
JSON,
                    'response'     => <<<'JSON'
{
  "metadata": { "code": 1, "message": "Data berhasil disimpan." }
}
JSON,
                    'notes'        => [
                        '* Untuk Rumah Sakit yang ingin mencantumkan informasi ketersediaan tempat tidur terpisah untuk pasien laki-laki, perempuan, atau laki-laki/perempuan.',
                    ],
                ],
                [
                    'id'           => 'aplicares-bed-create',
                    'code'         => '2.3',
                    'title'        => 'Ruangan Baru',
                    'method'       => 'POST',
                    'url'          => '{Base URL}/aplicaresws/rest/bed/create/{kodeppk}',
                    'summary'      => 'Insert Ruangan Baru ke sistem Aplicares BPJS Kesehatan.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'headers'      => [
                        ['name' => 'Content-Type', 'value' => 'application/json'],
                    ],
                    'params'       => [
                        ['name' => 'kodeppk', 'in' => 'path', 'desc' => 'Kode PPK / Faskes Rumah Sakit', 'example' => '0301R001'],
                        ['name' => 'body', 'in' => 'body', 'desc' => 'Parameter sama dengan Update Ketersediaan Tempat Tidur (lihat §2.2)'],
                    ],
                    'request'      => <<<'JSON'
{
  "kodekelas": "VIP",
  "koderuang": "RG01",
  "namaruang": "Ruang Anggrek VIP",
  "kapasitas": "20",
  "tersedia": "10",
  "tersediapria": "0",
  "tersediawanita": "0",
  "tersediapriawanita": "0"
}
JSON,
                    'response'     => <<<'JSON'
{
  "metadata": { "code": 1, "message": "Data berhasil disimpan." }
}
JSON,
                ],
                [
                    'id'           => 'aplicares-bed-read',
                    'code'         => '2.4',
                    'title'        => 'Ketersediaan Kamar RS',
                    'method'       => 'GET',
                    'url'          => '{Base URL}/aplicaresws/rest/bed/read/{kodeppk}/{start}/{limit}',
                    'summary'      => 'Melihat Data Ketersediaan Kamar RS dengan dukungan paging.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'headers'      => [
                        ['name' => 'Accept', 'value' => 'application/json'],
                    ],
                    'params'       => [
                        ['name' => 'kodeppk', 'in' => 'path', 'desc' => 'Nama atau kode faskes (kode PPK RS)', 'example' => '0301R001'],
                        ['name' => 'start', 'in' => 'path', 'desc' => 'Indeks awal paging (dimulai dari 1)', 'example' => '1'],
                        ['name' => 'limit', 'in' => 'path', 'desc' => 'Jumlah data per halaman / batas data', 'example' => '10'],
                    ],
                    'response'     => <<<'JSON'
{
  "metadata": { "code": 1, "message": "OK", "totalitems": 1 },
  "response": {
    "list": [
      {
        "kodekelas": "VIP",
        "koderuang": "RG01",
        "namaruang": "Ruang Anggrek VIP",
        "kapasitas": 20,
        "tersedia": 10,
        "tersediapria": 0,
        "tersediawanita": 0,
        "tersediapriawanita": 0
      }
    ]
  }
}
JSON,
                    'notes'        => [
                        'start dan limit berfungsi untuk paging. Jika Rumah Sakit ingin menampilkan data dari baris pertama sampai baris kesepuluh maka start = 1 dan limit = 1 (sesuai catatan katalog); nilai start dimulai dari 1.',
                    ],
                ],
                [
                    'id'           => 'aplicares-bed-delete',
                    'code'         => '2.5',
                    'title'        => 'Hapus Ruangan',
                    'method'       => 'POST',
                    'url'          => '{Base URL}/aplicaresws/rest/bed/delete/{kodeppk}',
                    'summary'      => 'Hapus Ruangan yang sudah terdaftar pada Aplicares.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'headers'      => [
                        ['name' => 'Content-Type', 'value' => 'application/json'],
                    ],
                    'params'       => [
                        ['name' => 'kodeppk', 'in' => 'path', 'desc' => 'Kode PPK / Faskes Rumah Sakit', 'example' => '0301R001'],
                        ['name' => 'kodekelas', 'in' => 'body', 'desc' => 'Kode kelas ruang rawat sesuai dengan mapping BPJS Kesehatan'],
                        ['name' => 'koderuang', 'in' => 'body', 'desc' => 'Kode ruangan Rumah Sakit'],
                    ],
                    'request'      => <<<'JSON'
{
  "kodekelas": "VIP",
  "koderuang": "RG01"
}
JSON,
                    'response'     => <<<'JSON'
{
  "metadata": { "code": 1, "message": "Data berhasil dihapus." }
}
JSON,
                ],
            ],
        ],
    ],
];
