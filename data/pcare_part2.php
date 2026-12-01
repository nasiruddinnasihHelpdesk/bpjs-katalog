<?php
declare(strict_types=1);

$faskesRujukResponse = <<<'JSON'
{
  "response": {
    "count": 36,
    "list": [
      {
        "kdppk": "0114R049", "nmppk": "RSUD CEMPAKA PUTIH",
        "alamatPpk": "JALAN RAWASARI SELATAN NO. 1", "telpPpk": "021-4224243",
        "kelas": "D", "nmkc": "JAKARTA PUSAT", "distance": 951.0729,
        "jadwal": "Senin : 07:30 - 14:00, 08:00 - 17:00;14:00 - 19:00",
        "jmlRujuk": 0, "kapasitas": 0, "persentase": 0
      },
      {
        "kdppk": "0114R052", "nmppk": "RSUD KEMAYORAN",
        "alamatPpk": "Jl. Serdang Baru I", "telpPpk": "(021) 4251005",
        "kelas": "D", "nmkc": "JAKARTA PUSAT", "distance": 2505.416,
        "jadwal": "Senin : 07:30 - 14:00, 08:00 - 17:00;14:00 - 19:00",
        "jmlRujuk": 0, "kapasitas": 0, "persentase": 0
      }
    ]
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON;

return [
    [
        'id'        => 'diagnosa',
        'code'      => '6.9',
        'title'     => 'Diagnosa',
        'type'      => 'endpoints',
        'summary'   => 'Pencarian master data diagnosa ICD-10 pada PCare FKTP.',
        'endpoints' => [
            [
                'id'           => 'pcare-diagnosa-get',
                'code'         => '6.9.1',
                'title'        => 'Get Diagnosa',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/diagnosa/{Parameter 1}/{Parameter 2}/{Parameter 3}',
                'summary'      => 'Get Data Diagnosa beserta flag nonSpesialis.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Kode atau nama diagnosa', 'example' => 'A001'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Row data awal', 'example' => '0'],
                    ['name' => 'Parameter 3', 'in' => 'path', 'desc' => 'Limit jumlah data', 'example' => '10'],
                ],
                'response'     => <<<'JSON'
{
  "response": {
    "count": 33,
    "list": [
      { "kdDiag": "A001", "nmDiag": "Cholera due to vibrio cholerae 01, biovar eltor", "nonSpesialis": false },
      { "kdDiag": "B001", "nmDiag": "Herpesviral vesicular dermatitis", "nonSpesialis": true }
    ]
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
        ],
    ],
    [
        'id'        => 'dokter',
        'code'      => '6.10',
        'title'     => 'Dokter',
        'type'      => 'endpoints',
        'summary'   => 'Daftar tenaga medis/dokter terdaftar pada FKTP.',
        'endpoints' => [
            [
                'id'           => 'pcare-dokter-get',
                'code'         => '6.10.1',
                'title'        => 'Get Dokter',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/dokter/{Parameter 1}/{Parameter 2}',
                'summary'      => 'Get Data Dokter pada provider FKTP.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Row data awal', 'example' => '0'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Limit jumlah data', 'example' => '10'],
                ],
                'response'     => <<<'JSON'
{
  "response": {
    "count": 19,
    "list": [
      { "kdDokter": "001", "nmDokter": "dr..." },
      { "kdDokter": "002", "nmDokter": "dr. Muna Hasnita Harahap" },
      { "kdDokter": "003", "nmDokter": "dr. fauzi" }
    ]
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
        ],
    ],
    [
        'id'        => 'kelompok',
        'code'      => '6.11',
        'title'     => 'Kelompok (Prolanis)',
        'type'      => 'endpoints',
        'summary'   => 'Manajemen Club Prolanis, Kegiatan Kelompok (Senam/Penyuluhan), dan Peserta Kegiatan Kelompok.',
        'tables'    => [
            [
                'title'   => 'Referensi Kode Kelompok & Kegiatan Prolanis',
                'columns' => ['Parameter', 'Kode & Keterangan'],
                'rows'    => [
                    ['kdKelompok', '01 = Diabetes Melitus · 02 = Hipertensi'],
                    ['kdKegiatan', '01 = Senam · 10 = Penyuluhan · 11 = Penyuluhan dan Senam'],
                ],
            ],
        ],
        'endpoints' => [
            [
                'id'           => 'pcare-kelompok-club',
                'code'         => '6.11.1',
                'title'        => 'Get Club Prolanis',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/kelompok/club/{Parameter 1}',
                'summary'      => 'Get Data Club Prolanis berdasarkan jenis kelompok.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'params'       => [['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Kode Jenis Kelompok (01: DM, 02: Hipertensi)', 'example' => '01']],
                'response'     => <<<'JSON'
{
  "response": {
    "count": 2,
    "list": [
      {
        "clubId": 33,
        "jnsKelompok": { "kdProgram": "01", "nmProgram": "Diabetes Melitus" },
        "tglMulai": "23-08-2015", "tglAkhir": null,
        "alamat": "alamat club 1", "nama": "Club DM satu",
        "ketua_noHP": "085720127801", "ketua_nama": "Bambang"
      },
      {
        "clubId": 34,
        "jnsKelompok": { "kdProgram": "01", "nmProgram": "Diabetes Melitus" },
        "tglMulai": "23-08-2015", "tglAkhir": null,
        "alamat": "alamat club dm 2", "nama": "club DM dua",
        "ketua_noHP": "085720293132", "ketua_nama": "Susi"
      }
    ]
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
            [
                'id'           => 'pcare-kelompok-kegiatan-get',
                'code'         => '6.11.2',
                'title'        => 'Get Kegiatan Kelompok',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/kelompok/kegiatan/{Parameter 1}',
                'summary'      => 'Get Data Kegiatan Kelompok berdasarkan bulan (dd-mm-yyyy).',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'params'       => [['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Bulan, format dd-mm-yyyy', 'example' => '01-01-2016']],
                'response'     => <<<'JSON'
{
  "response": {
    "count": 2,
    "list": [
      {
        "eduId": "16010000003",
        "clubProl": { "clubId": 36, "jnsKelompok": { "kdProgram": "03", "nmProgram": "Asthma" }, "nama": "Asthma satu" },
        "tglPelayanan": "30-01-2016",
        "kegiatan": { "nama": "Senam", "kode": "01" },
        "kelompok": { "nama": "Asthma", "kode": "03" },
        "materi": "senam asthma satu", "pembicara": "pembicara asthma satu",
        "lokasi": "lokasi", "keterangan": "ket asma", "biaya": 30000
      }
    ]
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
            [
                'id'           => 'pcare-kelompok-peserta-get',
                'code'         => '6.11.3',
                'title'        => 'Get Peserta Kegiatan Kelompok',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/kelompok/peserta/{Parameter 1}',
                'summary'      => 'Get daftar peserta yang mengikuti kegiatan kelompok (by eduId).',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'params'       => [['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'eduId kegiatan', 'example' => '16020000001']],
                'response'     => <<<'JSON'
{
  "response": {
    "count": 2,
    "list": [
      {
        "eduId": "16020000001",
        "peserta": {
          "noKartu": "0001101521158", "nama": "MULIANA", "hubunganKeluarga": "Peserta",
          "sex": "L", "tglLahir": "10-05-1975",
          "kdProviderPst": { "kdProvider": "0114U163", "nmProvider": "cemput jst" },
          "jnsKelas": { "nama": "KELAS II", "kode": "2" },
          "jnsPeserta": { "nama": "TNI ANGKATAN DARAT", "kode": "5" },
          "aktif": true, "ketAktif": "AKTIF", "tunggakan": 0
        }
      }
    ]
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
            [
                'id'           => 'pcare-kelompok-kegiatan-add',
                'code'         => '6.11.4',
                'title'        => 'Add Kegiatan Kelompok',
                'method'       => 'POST',
                'url'          => '{Base URL}/{Service Name}/kelompok/kegiatan',
                'summary'      => 'Menambahkan kegiatan kelompok Prolanis baru.',
                'content_type' => 'text/plain',
                'format'       => 'JSON',
                'request'      => <<<'JSON'
{
  "eduId": null,
  "clubId": 36,
  "tglPelayanan": "27-03-2016",
  "kdKegiatan": "01",
  "kdKelompok": "03",
  "materi": "materi",
  "pembicara": "pembicara",
  "lokasi": "lokasi",
  "keterangan": "keterangan",
  "biaya": 20000
}
JSON,
                'response'     => <<<'JSON'
{
  "response": { "field": "eduId", "message": "16030000009" },
  "metaData": { "message": "CREATED", "code": 201 }
}
JSON,
            ],
            [
                'id'           => 'pcare-kelompok-peserta-add',
                'code'         => '6.11.5',
                'title'        => 'Add Peserta Kegiatan Kelompok',
                'method'       => 'POST',
                'url'          => '{Base URL}/{Service Name}/kelompok/peserta',
                'summary'      => 'Menambahkan peserta ke dalam kegiatan kelompok Prolanis.',
                'content_type' => 'text/plain',
                'format'       => 'JSON',
                'request'      => <<<'JSON'
{ "eduId": "16030000009", "noKartu": "0001101615759" }
JSON,
                'response'     => <<<'JSON'
{ "response": null, "metaData": { "message": "CREATED", "code": 201 } }
JSON,
            ],
            [
                'id'           => 'pcare-kelompok-kegiatan-delete',
                'code'         => '6.11.6',
                'title'        => 'Delete Kegiatan Kelompok',
                'method'       => 'DELETE',
                'url'          => '{Base URL}/{Service Name}/kelompok/kegiatan/{Parameter 1}',
                'summary'      => 'Menghapus kegiatan kelompok berdasarkan eduId.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'params'       => [['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'eduId', 'example' => '16030000009']],
                'response'     => <<<'JSON'
{ "response": null, "metaData": { "message": "OK", "code": 200 } }
JSON,
            ],
            [
                'id'           => 'pcare-kelompok-peserta-delete',
                'code'         => '6.11.7',
                'title'        => 'Delete Peserta Kegiatan Kelompok',
                'method'       => 'DELETE',
                'url'          => '{Base URL}/{Service Name}/kelompok/peserta/{Parameter 1}/{Parameter 2}',
                'summary'      => 'Menghapus peserta dari kegiatan kelompok.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'eduId', 'example' => '16030000009'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Nomor Kartu Peserta', 'example' => '0001101615759'],
                ],
                'response'     => <<<'JSON'
{ "response": null, "metaData": { "message": "OK", "code": 200 } }
JSON,
            ],
        ],
    ],
    [
        'id'        => 'kesadaran',
        'code'      => '6.12',
        'title'     => 'Kesadaran',
        'type'      => 'endpoints',
        'summary'   => 'Referensi tingkat kesadaran pasien (Compos mentis, Somnolence, Sopor, Coma).',
        'endpoints' => [
            [
                'id'           => 'pcare-kesadaran-get',
                'code'         => '6.12.1',
                'title'        => 'Get Kesadaran',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/kesadaran',
                'summary'      => 'Get Data Kesadaran.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'tables'       => [
                    [
                        'title'   => 'Kode Kesadaran',
                        'columns' => ['kdSadar', 'nmSadar'],
                        'rows'    => [['01', 'Compos mentis'], ['02', 'Somnolence'], ['03', 'Sopor'], ['04', 'Coma']],
                    ],
                ],
                'response'     => <<<'JSON'
{
  "response": {
    "count": 4,
    "list": [
      { "kdSadar": "01", "nmSadar": "Compos mentis" },
      { "kdSadar": "02", "nmSadar": "Somnolence" },
      { "kdSadar": "03", "nmSadar": "Sopor" },
      { "kdSadar": "04", "nmSadar": "Coma" }
    ]
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
        ],
    ],
    [
        'id'        => 'poli',
        'code'      => '6.13',
        'title'     => 'Poli',
        'type'      => 'endpoints',
        'summary'   => 'Daftar Poli FKTP.',
        'endpoints' => [
            [
                'id'           => 'pcare-poli-fktp',
                'code'         => '6.13.1',
                'title'        => 'Get Poli FKTP',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/poli/fktp/{Parameter 1}/{Parameter 2}',
                'summary'      => 'Get Data Poli FKTP dengan paging.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Row data awal', 'example' => '0'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Limit jumlah data', 'example' => '10'],
                ],
                'response'     => <<<'JSON'
{
  "response": {
    "count": 2,
    "list": [
      { "kdPoli": "001", "nmPoli": "Umum", "poliSakit": true },
      { "kdPoli": "003", "nmPoli": "K I A", "poliSakit": true }
    ]
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
        ],
    ],
    [
        'id'        => 'provider',
        'code'      => '6.14',
        'title'     => 'Provider',
        'type'      => 'endpoints',
        'summary'   => 'Daftar Provider Rayonisasi untuk rujukan FKTP.',
        'endpoints' => [
            [
                'id'           => 'pcare-provider-get',
                'code'         => '6.14.1',
                'title'        => 'Get Provider Rayonisasi',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/provider/{Parameter 1}/{Parameter 2}',
                'summary'      => 'Get Data Provider Rayonisasi dengan paging.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Row data awal', 'example' => '0'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Limit jumlah data', 'example' => '10'],
                ],
                'response'     => <<<'JSON'
{
  "response": {
    "count": 47,
    "list": [
      { "kdProvider": "0195R001", "nmProvider": "RUMKITBAN SIDOARJO" },
      { "kdProvider": "0195R027", "nmProvider": "RSU AL-Islam HM Mawardi" }
    ]
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
        ],
    ],
    [
        'id'        => 'spesialis',
        'code'      => '6.15',
        'title'     => 'Spesialis & Faskes Rujukan',
        'type'      => 'endpoints',
        'summary'   => '7 endpoint referensi Spesialis, Sub Spesialis, Sarana, Rujukan Khusus (HD, Thalasemia, Hemofili, dll.), serta pencarian Faskes Rujukan.',
        'endpoints' => [
            [
                'id'           => 'pcare-spesialis-list',
                'code'         => '6.15.1',
                'title'        => 'Get Referensi Spesialis',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/spesialis',
                'summary'      => 'Daftar referensi spesialis.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'response'     => <<<'JSON'
{
  "response": {
    "count": 2,
    "list": [
      { "kdSpesialis": "ANA", "nmSpesialis": "ANAK" },
      { "kdSpesialis": "AND", "nmSpesialis": "ANDROLOGI" }
    ]
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
            [
                'id'           => 'pcare-spesialis-sub',
                'code'         => '6.15.2',
                'title'        => 'Get Referensi Sub Spesialis',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/spesialis/{Parameter 1}/subspesialis',
                'summary'      => 'Daftar referensi sub spesialis berdasarkan kode spesialis.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'params'       => [['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Kode Spesialis', 'example' => 'ANA']],
                'response'     => <<<'JSON'
{
  "response": {
    "count": 2,
    "list": [
      { "kdSubSpesialis": "26", "nmSubSpesialis": "Anak", "kdPoliRujuk": "ANA" },
      { "kdSubSpesialis": "27", "nmSubSpesialis": "Anak Alergi Imunologi", "kdPoliRujuk": "027" }
    ]
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
            [
                'id'           => 'pcare-spesialis-sarana',
                'code'         => '6.15.3',
                'title'        => 'Get Referensi Sarana',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/spesialis/sarana',
                'summary'      => 'Daftar referensi sarana rumah sakit rujukan.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'response'     => <<<'JSON'
{
  "response": {
    "count": 2,
    "list": [
      { "kdSarana": "1", "nmSarana": "Rekam Medik" },
      { "kdSarana": "2", "nmSarana": "Laboratorium" }
    ]
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
            [
                'id'           => 'pcare-spesialis-khusus',
                'code'         => '6.15.4',
                'title'        => 'Get Referensi Khusus',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/spesialis/khusus',
                'summary'      => 'Daftar 10 kode layanan khusus (Hemodialisa, Thalasemia, Hemofili, dll.).',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'tables'       => [
                    [
                        'title'   => 'Kode Layanan Khusus',
                        'columns' => ['kdKhusus', 'nmKhusus'],
                        'rows'    => [
                            ['HDL', 'HEMODIALISA'], ['THA', 'THALASEMIA'], ['HEM', 'HEMOFILI'],
                            ['IGD', 'ALIH RAWAT'], ['JIW', 'JIWA'], ['KLT', 'KUSTA'],
                            ['PAR', 'TB-MDR'], ['KEM', 'SARANA KEMOTERAPI'], ['RAT', 'SARANA RADIOTERAPI'],
                            ['HIV', 'HIV-ODHA'],
                        ],
                    ],
                ],
                'response'     => <<<'JSON'
{
  "response": {
    "count": 10,
    "list": [
      { "kdKhusus": "HDL", "nmKhusus": "HEMODIALISA" },
      { "kdKhusus": "THA", "nmKhusus": "THALASEMIA" },
      { "kdKhusus": "HEM", "nmKhusus": "HEMOFILI" }
    ]
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
            [
                'id'           => 'pcare-spesialis-rujuk-sub',
                'code'         => '6.15.5',
                'title'        => 'Get Faskes Rujukan Sub Spesialis',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/spesialis/rujuk/subspesialis/{Parameter 1}/sarana/{Parameter 2}/tglEstRujuk/{Parameter 3}',
                'summary'      => 'Daftar FKRTL rujukan berdasarkan sub spesialis, sarana, dan estimasi tanggal rujuk.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Kode Sub Spesialis', 'example' => '26'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Kode Sarana', 'example' => '1'],
                    ['name' => 'Parameter 3', 'in' => 'path', 'desc' => 'Tanggal Estimasi Rujuk (dd-mm-yyyy)', 'example' => '27-03-2022'],
                ],
                'response'     => $faskesRujukResponse,
            ],
            [
                'id'           => 'pcare-spesialis-rujuk-khusus',
                'code'         => '6.15.6',
                'title'        => 'Get Faskes Rujukan Khusus (IGD, HDL, JIW, KLT, PAR, KEM, RAT, HIV)',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/spesialis/rujuk/khusus/{Parameter 1}/noKartu/{Parameter 2}/tglEstRujuk/{Parameter 3}',
                'summary'      => 'Daftar FKRTL rujukan khusus (ALIH RAWAT, HEMODIALISA, JIWA, KUSTA, TB-MDR, KEMOTERAPI, RADIOTERAPI, HIV-ODHA).',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'kdKhusus: IGD, HDL, JIW, KLT, PAR, KEM, RAT, HIV', 'example' => 'HDL'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Nomor Kartu Peserta', 'example' => '0000043678034'],
                    ['name' => 'Parameter 3', 'in' => 'path', 'desc' => 'Tanggal Estimasi Rujuk (dd-mm-yyyy)', 'example' => '27-03-2022'],
                ],
                'response'     => $faskesRujukResponse,
            ],
            [
                'id'           => 'pcare-spesialis-rujuk-tha-hem',
                'code'         => '6.15.7',
                'title'        => 'Get Faskes Rujukan Khusus THALASEMIA dan HEMOFILI',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/spesialis/rujuk/khusus/{Parameter 1}/subspesialis/{Parameter 2}/noKartu/{Parameter 3}/tglEstRujuk/{Parameter 4}',
                'summary'      => 'Daftar FKRTL rujukan khusus Thalasemia (THA) dan Hemofili (HEM).',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Kode Khusus: THA atau HEM', 'example' => 'THA'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Kode Sub Spesialis (3, 8, 26, atau 30)', 'example' => '8'],
                    ['name' => 'Parameter 3', 'in' => 'path', 'desc' => 'Nomor Kartu Peserta', 'example' => '0000043678034'],
                    ['name' => 'Parameter 4', 'in' => 'path', 'desc' => 'Tanggal Estimasi Rujuk (dd-mm-yyyy)', 'example' => '27-03-2022'],
                ],
                'tables'       => [
                    [
                        'title'   => 'Kode Sub Spesialis untuk THA / HEM',
                        'columns' => ['kdSubSpesialis', 'nmSubSpesialis'],
                        'rows'    => [
                            ['3', 'PENYAKIT DALAM'],
                            ['8', 'HEMATOLOGI - ONKOLOGI MEDIK'],
                            ['26', 'ANAK'],
                            ['30', 'ANAK HEMATOLOGI ONKOLOGI'],
                        ],
                    ],
                ],
                'response'     => $faskesRujukResponse,
            ],
        ],
    ],
    [
        'id'        => 'status-pulang',
        'code'      => '6.16',
        'title'     => 'Status Pulang',
        'type'      => 'endpoints',
        'summary'   => 'Referensi Status Pulang rawat inap maupun rawat jalan pada PCare.',
        'endpoints' => [
            [
                'id'           => 'pcare-statuspulang-get',
                'code'         => '6.16.1',
                'title'        => 'Get Status Pulang',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/statuspulang/rawatInap/{Parameter 1}',
                'summary'      => 'Get daftar Status Pulang berdasarkan flag rawatInap (true / false).',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'params'       => [['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'true jika rawat inap, false jika rawat jalan', 'example' => 'false']],
                'response'     => <<<'JSON'
{
  "response": {
    "count": 3,
    "list": [
      { "kdStatusPulang": "3", "nmStatusPulang": "Berobat Jalan" },
      { "kdStatusPulang": "4", "nmStatusPulang": "Rujuk Lanjut" },
      { "kdStatusPulang": "5", "nmStatusPulang": "Rujuk Internal" }
    ]
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
        ],
    ],
    [
        'id'        => 'alergi',
        'code'      => '6.17',
        'title'     => 'Alergi',
        'type'      => 'endpoints',
        'summary'   => 'Referensi data Alergi (Makanan, Udara, Obat) untuk pengisian Kunjungan PCare.',
        'endpoints' => [
            [
                'id'           => 'pcare-alergi-get',
                'code'         => '6.17.1',
                'title'        => 'Get Alergi',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/alergi/jenis/{parameter 1}',
                'summary'      => 'Get Data Alergi berdasarkan jenis (01 Makanan, 02 Udara, 03 Obat).',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['New'],
                'params'       => [['name' => 'parameter 1', 'in' => 'path', 'desc' => '01 Makanan, 02 Udara, 03 Obat', 'example' => '01']],
                'tables'       => [
                    [
                        'title'   => 'Contoh Kode Alergi Jenis 01 (Makanan)',
                        'columns' => ['kdAlergi', 'nmAlergi'],
                        'rows'    => [['00', 'Tidak Ada'], ['01', 'Seafood'], ['02', 'Gandum'], ['03', 'Susu Sapi'], ['04', 'Kacang-Kacangan'], ['05', 'Makanan Lain']],
                    ],
                ],
                'response'     => <<<'JSON'
{
  "response": {
    "list": [
      { "kdAlergi": "00", "nmAlergi": "Tidak Ada" },
      { "kdAlergi": "01", "nmAlergi": "Seafood" },
      { "kdAlergi": "02", "nmAlergi": "Gandum" },
      { "kdAlergi": "03", "nmAlergi": "Susu Sapi" },
      { "kdAlergi": "04", "nmAlergi": "Kacang-Kacangan" },
      { "kdAlergi": "05", "nmAlergi": "Makanan Lain" }
    ]
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
        ],
    ],
    [
        'id'        => 'prognosa',
        'code'      => '6.18',
        'title'     => 'Prognosa',
        'type'      => 'endpoints',
        'summary'   => 'Referensi data Prognosa klinis pasien.',
        'endpoints' => [
            [
                'id'           => 'pcare-prognosa-get',
                'code'         => '6.18.1',
                'title'        => 'Get Prognosa',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/prognosa',
                'summary'      => 'Get daftar 5 kode prognosa klinis.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['New'],
                'tables'       => [
                    [
                        'title'   => 'Daftar Kode Prognosa',
                        'columns' => ['kdPrognosa', 'nmPrognosa'],
                        'rows'    => [
                            ['01', 'Sanam (Sembuh)'],
                            ['02', 'Bonam (Baik)'],
                            ['03', 'Malam (Buruk/Jelek)'],
                            ['04', 'Dubia Ad Sanam/Bolam (Tidak tentu/Ragu-ragu, Cenderung Sembuh/Baik)'],
                            ['05', 'Dubia Ad Malam (Tidak tentu/Ragu-ragu, Cenderung Sembuh/Baik)'],
                        ],
                    ],
                ],
                'response'     => <<<'JSON'
{
  "response": {
    "list": [
      { "kdPrognosa": "01", "nmPrognosa": "Sanam (Sembuh)" },
      { "kdPrognosa": "02", "nmPrognosa": "Bonam (Baik)" },
      { "kdPrognosa": "03", "nmPrognosa": "Malam (Buruk/Jelek)" },
      { "kdPrognosa": "04", "nmPrognosa": "Dubia Ad Sanam/Bolam (Tidak tentu/Ragu-ragu, Cenderung Sembuh/Baik)" },
      { "kdPrognosa": "05", "nmPrognosa": "Dubia Ad Malam (Tidak tentu/Ragu-ragu, Cenderung Sembuh/Baik)" }
    ]
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
        ],
    ],
    [
        'id'        => 'skrining',
        'code'      => '6.19',
        'title'     => 'Skrining Riwayat Kesehatan',
        'type'      => 'endpoints',
        'summary'   => 'Rekapitulasi hasil Skrining Riwayat Kesehatan (12 penyakit), detail per peserta, serta data Prolanis DM & Hipertensi.',
        'endpoints' => [
            [
                'id'           => 'pcare-skrining-rekap',
                'code'         => '6.19.1',
                'title'        => 'Get Skrining Riwayat Kesehatan by Penyakit',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/skrinning/rekap',
                'summary'      => 'Mengambil data rekapitulasi hasil Skrining Riwayat Kesehatan per penyakit (beresiko vs tidak beresiko).',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['New', 'Perlu Dekripsi'],
                'response'     => <<<'JSON'
{
  "response": {
    "list": [
      { "nama_penyakit": "penyakit_anemia", "beresiko": 131, "tidak_beresiko": 8881 },
      { "nama_penyakit": "penyakit_diabetes_mellitus", "beresiko": 4842, "tidak_beresiko": 9239 },
      { "nama_penyakit": "penyakit_hepatitis_b", "beresiko": 746, "tidak_beresiko": 14596 },
      { "nama_penyakit": "penyakit_hepatitis_c", "beresiko": 389, "tidak_beresiko": 14953 },
      { "nama_penyakit": "penyakit_hipertensi_stroke_ischemic_heart_disease", "beresiko": 5942, "tidak_beresiko": 7591 },
      { "nama_penyakit": "penyakit_kanker_paru", "beresiko": 352, "tidak_beresiko": 6792 },
      { "nama_penyakit": "penyakit_kanker_payudara", "beresiko": 440, "tidak_beresiko": 9084 },
      { "nama_penyakit": "penyakit_kanker_serviks", "beresiko": 5749, "tidak_beresiko": 3779 },
      { "nama_penyakit": "penyakit_kolorektal", "beresiko": 43, "tidak_beresiko": 5741 },
      { "nama_penyakit": "penyakit_paru_obstruktif_kronis", "beresiko": 826, "tidak_beresiko": 7559 },
      { "nama_penyakit": "penyakit_thalasemia", "beresiko": 90, "tidak_beresiko": 15211 },
      { "nama_penyakit": "penyakit_tuberkulosis", "beresiko": 961, "tidak_beresiko": 14381 }
    ]
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
            [
                'id'           => 'pcare-skrining-peserta',
                'code'         => '6.19.2',
                'title'        => 'Get Detail Peserta Skrining Riwayat Kesehatan',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/skrinning/peserta/{Parameter 1}/{Parameter 2}/{Parameter 3}',
                'summary'      => 'Mengambil data rekapitulasi Skrining Riwayat Kesehatan per peserta.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['New', 'Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Nomor atau Nama Peserta', 'example' => '0000127207697'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Row data awal', 'example' => '0'],
                    ['name' => 'Parameter 3', 'in' => 'path', 'desc' => 'Limit jumlah data', 'example' => '10'],
                ],
                'response'     => <<<'JSON'
{
  "response": {
    "count": 1,
    "list": [
      {
        "nomor_peserta": "0000127207697",
        "nama": "A SITI RAHMA SYAHIDAH PUTRI",
        "usia": 17,
        "no_hp": "08111789265",
        "email": "",
        "status_penyakit": {
          "anemia": "Tidak Berisiko",
          "hepatitis_b": "Tidak Berisiko",
          "hepatitis_c": "Tidak Berisiko",
          "hipertensi_stroke_ischemic_heart_disease": "Tidak Berisiko",
          "kanker_paru": "Tidak Mengisi",
          "kanker_payudara": "Tidak Berisiko",
          "kanker_serviks": "Berisiko",
          "kolorektal": "Tidak Mengisi",
          "paru_obstruktif_kronis": "Tidak Mengisi",
          "penyakit_diabetes_mellitus": "Tidak Berisiko",
          "thalasemia": "Tidak Berisiko",
          "tuberkulosis": "Tidak Berisiko"
        }
      }
    ]
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
            [
                'id'           => 'pcare-skrining-prolanis-dm',
                'code'         => '6.19.3',
                'title'        => 'Get Data Prolanis Diabetes Mellitus',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/skrinning/prolanis/dm/{Parameter 1}/{Parameter 2}/{Parameter 3}',
                'summary'      => 'Mengambil data peserta prolanis DM sejak tahun 2017.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['New', 'Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Nomor atau Nama Peserta', 'example' => '0001222114487'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Row data awal', 'example' => '0'],
                    ['name' => 'Parameter 3', 'in' => 'path', 'desc' => 'Limit jumlah data', 'example' => '10'],
                ],
                'response'     => <<<'JSON'
{
  "response": {
    "count": 1,
    "list": [
      {
        "nomor_peserta": "0001222114487",
        "nama": "ABDUL BASIT",
        "usia": 52,
        "jenis_kelamin": "Laki-laki",
        "diagnosa_terakhir": "E119;Non-insulin-dependent diabetes mellitus without complications;",
        "status_prolanis": "Sudah"
      }
    ]
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
            [
                'id'           => 'pcare-skrining-prolanis-ht',
                'code'         => '6.19.4',
                'title'        => 'Get Data Prolanis Hipertensi',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/skrinning/prolanis/ht/{Parameter 1}/{Parameter 2}/{Parameter 3}',
                'summary'      => 'Mengambil data peserta prolanis HT sejak tahun 2017.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['New', 'Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Nomor atau Nama Peserta', 'example' => '0001222114487'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Row data awal', 'example' => '0'],
                    ['name' => 'Parameter 3', 'in' => 'path', 'desc' => 'Limit jumlah data', 'example' => '10'],
                ],
                'response'     => <<<'JSON'
{
  "response": {
    "count": 1,
    "list": [
      {
        "nomor_peserta": "0001222114487",
        "nama": "ABDUL BASIT",
        "usia": 52,
        "jenis_kelamin": "Laki-laki",
        "diagnosa_terakhir": "I10;Essential (primary) hypertension;",
        "status_prolanis": "Sudah"
      }
    ]
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
        ],
    ],
];
