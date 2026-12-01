<?php
declare(strict_types=1);

return [
    'id'          => 'antrean-fktp',
    'section_num' => '7',
    'name'        => 'Antrean FKTP',
    'tagline'     => 'Antrean Online Puskesmas & Klinik Pratama (WS FKTP v1/v2 & WS BPJS).',
    'icon'        => 'users',
    'accent'      => '#0891B2',
    'base_url'    => 'https://apijkn-dev.bpjs-kesehatan.go.id/antreanfktp_dev',
    'auth_type'   => 'hmac',
    'auth_label'  => 'x-token (WS FKTP) · HMAC-SHA256 (WS BPJS)',
    'pages'       => [
        [
            'id'        => 'ws-fktp',
            'code'      => '7.1',
            'title'     => 'Antrean FKTP — WS FKTP (Diakses Mobile JKN)',
            'type'      => 'endpoints',
            'summary'   => '9 endpoint Web Service yang dibuat FKTP untuk diakses Mobile JKN (termasuk Ambil, Status, dan Batal Antrean V2). Header umum: x-token & x-username (kecuali Token).',
            'endpoints' => [
                [
                    'id'           => 'antreanfktp-fktp-token',
                    'code'         => '7.1.1',
                    'title'        => 'Token',
                    'method'       => 'GET',
                    'url'          => '{BASE_URL}/auth',
                    'summary'      => 'Membuat token autentikasi (JWT) untuk mengakses WS FKTP.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'headers'      => [
                        ['name' => 'x-username', 'value' => '{user akses}'],
                        ['name' => 'x-password', 'value' => '{password akses}'],
                    ],
                    'response'     => <<<'JSON'
{
  "response": { "token": "1231242353534645645" },
  "metadata": { "message": "Ok", "code": 200 }
}
JSON,
                    'notes'        => ['Contoh generate token dapat menggunakan JWT (https://jwt.io/).'],
                ],
                [
                    'id'           => 'antreanfktp-fktp-status',
                    'code'         => '7.1.2',
                    'title'        => 'Status Antrean',
                    'method'       => 'GET',
                    'url'          => '{BASE_URL}/antrean/status/{kode_poli}/{tanggalperiksa}',
                    'example_url'  => '{BASE_URL}/antrean/status/001/2020-01-28',
                    'summary'      => 'Menampilkan status antrean per poli pada FKTP.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'headers'      => [
                        ['name' => 'x-token', 'value' => '{token}'],
                        ['name' => 'x-username', 'value' => '{user akses}'],
                    ],
                    'params'       => [
                        ['name' => 'kode_poli', 'in' => 'path', 'desc' => 'Kode Poli FKTP', 'example' => '001'],
                        ['name' => 'tanggalperiksa', 'in' => 'path', 'desc' => 'Tanggal periksa (yyyy-MM-dd)', 'example' => '2020-01-28'],
                    ],
                    'response'     => <<<'JSON'
{
  "response": {
    "namapoli": "Poli Umum",
    "totalantrean": "25",
    "sisaantrean": "4",
    "antreanpanggil": "A21",
    "keterangan": ""
  },
  "metadata": { "message": "Ok", "code": 200 }
}
JSON,
                    'notes'        => ['Metadata code — 200: Sukses, 201: Gagal.'],
                ],
                [
                    'id'           => 'antreanfktp-fktp-ambil',
                    'code'         => '7.1.3',
                    'title'        => 'Ambil Antrean',
                    'method'       => 'POST',
                    'url'          => '{BASE_URL}/antrean',
                    'summary'      => 'Mengambil nomor antrean FKTP (v1).',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'headers'      => [
                        ['name' => 'x-token', 'value' => '{token}'],
                        ['name' => 'x-username', 'value' => '{user akses}'],
                    ],
                    'request'      => <<<'JSON'
{
  "nomorkartu": "00012345678",
  "nik": "3212345678987654",
  "kodepoli": "001",
  "tanggalperiksa": "2020-01-28",
  "keluhan": "sakit kepala"
}
JSON,
                    'response'     => <<<'JSON'
{
  "response": {
    "nomorantrean": "A12",
    "angkaantrean": "12",
    "namapoli": "Poli Umum",
    "sisaantrean": "4",
    "antreanpanggil": "A8",
    "keterangan": "Apabila antrean terlewat harap mengambil antrean kembali."
  },
  "metadata": { "message": "Ok", "code": 200 }
}
JSON,
                    'notes'        => ['Metadata code — 200: Sukses, 201: Gagal, 202: Pasien Baru.'],
                ],
                [
                    'id'           => 'antreanfktp-fktp-sisa',
                    'code'         => '7.1.4',
                    'title'        => 'Sisa Antrean',
                    'method'       => 'GET',
                    'url'          => '{BASE_URL}/antrean/sisapeserta/{nomorkartu_jkn}/{kode_poli}/{tanggalperiksa}',
                    'example_url'  => '{BASE_URL}/antrean/sisapeserta/00012345678/001/2020-01-28',
                    'summary'      => 'Melihat sisa antrean peserta di hari H pelayanan.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'headers'      => [
                        ['name' => 'x-token', 'value' => '{token}'],
                        ['name' => 'x-username', 'value' => '{user akses}'],
                    ],
                    'params'       => [
                        ['name' => 'nomorkartu_jkn', 'in' => 'path', 'desc' => 'Nomor kartu JKN peserta', 'example' => '00012345678'],
                        ['name' => 'kode_poli', 'in' => 'path', 'desc' => 'Kode Poli', 'example' => '001'],
                        ['name' => 'tanggalperiksa', 'in' => 'path', 'desc' => 'Tanggal periksa (yyyy-MM-dd)', 'example' => '2020-01-28'],
                    ],
                    'response'     => <<<'JSON'
{
  "response": {
    "nomorantrean": "A20",
    "namapoli": "Poli Umum",
    "sisaantrean": "4",
    "antreanpanggil": "A8",
    "keterangan": ""
  },
  "metadata": { "message": "Ok", "code": 200 }
}
JSON,
                ],
                [
                    'id'           => 'antreanfktp-fktp-pasienbaru',
                    'code'         => '7.1.5',
                    'title'        => 'Pasien Baru',
                    'method'       => 'POST',
                    'url'          => '{BASE_URL}/peserta',
                    'summary'      => 'Kirim informasi identitas peserta sebagai pasien baru di FKTP.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'headers'      => [
                        ['name' => 'x-token', 'value' => '{token}'],
                        ['name' => 'x-username', 'value' => '{user akses}'],
                    ],
                    'request'      => <<<'JSON'
{
  "nomorkartu": "00012345678",
  "nik": "3212345678987654",
  "nomorkk": "3212345678987654",
  "nama": "sumarsono",
  "jeniskelamin": "L",
  "tanggallahir": "1985-03-01",
  "alamat": "alamat yang muncul merupakan alamat lengkap",
  "kodeprop": "11",
  "namaprop": "Jawa Barat",
  "kodedati2": "0120",
  "namadati2": "Kab. Bandung",
  "kodekec": "1319",
  "namakec": "Soreang",
  "kodekel": "D2105",
  "namakel": "Cingcin",
  "rw": "001",
  "rt": "013"
}
JSON,
                    'response'     => <<<'JSON'
{ "metadata": { "message": "Ok", "code": 200 } }
JSON,
                ],
                [
                    'id'           => 'antreanfktp-fktp-batal',
                    'code'         => '7.1.6',
                    'title'        => 'Batal Antrean',
                    'method'       => 'PUT',
                    'url'          => '{BASE_URL}/antrean/batal',
                    'summary'      => 'Membatalkan antrean peserta (v1).',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'headers'      => [
                        ['name' => 'x-token', 'value' => '{token}'],
                        ['name' => 'x-username', 'value' => '{user akses}'],
                    ],
                    'request'      => <<<'JSON'
{
  "nomorkartu": "00012345678",
  "kodepoli": "001",
  "tanggalperiksa": "2020-01-28"
}
JSON,
                    'response'     => <<<'JSON'
{ "metadata": { "code": 200, "message": "OK" } }
JSON,
                ],
                [
                    'id'           => 'antreanfktp-fktp-ambil-v2',
                    'code'         => '7.1.7',
                    'group_label'  => 'Antrean FKTP V2',
                    'title'        => 'Ambil Antrean V2',
                    'method'       => 'POST',
                    'url'          => '{BASE_URL}/antrean',
                    'summary'      => 'Mengambil antrean V2 dengan tambahan kodedokter, jampraktek, norm, dan nohp.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'badges'       => ['New'],
                    'headers'      => [
                        ['name' => 'x-token', 'value' => '{token}'],
                        ['name' => 'x-username', 'value' => '{user akses}'],
                    ],
                    'request'      => <<<'JSON'
{
  "nomorkartu": "0000012345678",
  "nik": "3212345678987654",
  "kodepoli": "001",
  "tanggalperiksa": "2020-01-28",
  "keluhan": "sakit kepala",
  "kodedokter": 123456,
  "jampraktek": "08:00-12:00",
  "norm": "654321",
  "nohp": "081234567890"
}
JSON,
                    'response'     => <<<'JSON'
{
  "response": {
    "nomorantrean": "A12",
    "angkaantrean": 12,
    "namapoli": "Poli Umum",
    "sisaantrean": "4",
    "antreanpanggil": "A8",
    "keterangan": "Apabila antrean terlewat harap mengambil antrean kembali."
  },
  "metadata": { "message": "Ok", "code": 200 }
}
JSON,
                    'notes'        => ['Metadata code — 200: Sukses, 201: Gagal, 202: Pasien Baru.'],
                ],
                [
                    'id'           => 'antreanfktp-fktp-status-v2',
                    'code'         => '7.1.8',
                    'title'        => 'Status Antrean V2',
                    'method'       => 'GET',
                    'url'          => '{BASE_URL}/antrean/status/{kode_poli}/{tanggalperiksa}',
                    'example_url'  => '{BASE_URL}/antrean/status/001/2020-01-28',
                    'summary'      => 'Menampilkan list (array) status antrean per dokter dan jam praktek dalam poli.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'badges'       => ['New'],
                    'headers'      => [
                        ['name' => 'x-token', 'value' => '{token}'],
                        ['name' => 'x-username', 'value' => '{user akses}'],
                    ],
                    'params'       => [
                        ['name' => 'kode_poli', 'in' => 'path', 'desc' => 'Kode Poli FKTP', 'example' => '001'],
                        ['name' => 'tanggalperiksa', 'in' => 'path', 'desc' => 'Tanggal periksa (yyyy-MM-dd)', 'example' => '2020-01-28'],
                    ],
                    'response'     => <<<'JSON'
{
  "response": [
    {
      "namapoli": "Poli Umum",
      "totalantrean": "25", "sisaantrean": 4, "antreanpanggil": "A1-21", "keterangan": "",
      "kodedokter": 123456, "namadokter": "Dr. Ali", "jampraktek": "08:00-13:00"
    },
    {
      "namapoli": "Poli Umum",
      "totalantrean": "11", "sisaantrean": 1, "antreanpanggil": "A2-10", "keterangan": "",
      "kodedokter": 123466, "namadokter": "Dr. Adi", "jampraktek": "08:00-12:00"
    }
  ],
  "metadata": { "message": "Ok", "code": 200 }
}
JSON,
                ],
                [
                    'id'           => 'antreanfktp-fktp-batal-v2',
                    'code'         => '7.1.9',
                    'title'        => 'Batal Antrean V2',
                    'method'       => 'PUT',
                    'url'          => '{BASE_URL}/antrean/batal',
                    'summary'      => 'Membatalkan antrean peserta V2 dengan keterangan alasan batal.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'badges'       => ['New'],
                    'headers'      => [
                        ['name' => 'x-token', 'value' => '{token}'],
                        ['name' => 'x-username', 'value' => '{user akses}'],
                    ],
                    'request'      => <<<'JSON'
{
  "nomorkartu": "00012345678",
  "kodepoli": "001",
  "tanggalperiksa": "2020-01-28",
  "keterangan": "peserta batal hadir"
}
JSON,
                    'response'     => <<<'JSON'
{ "metadata": { "message": "Ok", "code": 200 } }
JSON,
                ],
            ],
        ],
        [
            'id'        => 'ws-bpjs',
            'code'      => '7.2',
            'title'     => 'Antrean FKTP — WS BPJS (Diakses FKTP)',
            'type'      => 'endpoints',
            'summary'   => '5 endpoint Antrean FKTP di server BPJS Kesehatan yang diakses sistem FKTP. Memakai header standar: x-cons-id, x-timestamp, x-signature, user_key.',
            'endpoints' => [
                [
                    'id'           => 'antreanfktp-bpjs-ref-poli',
                    'code'         => '7.2.1',
                    'title'        => 'Referensi Poli',
                    'method'       => 'GET',
                    'url'          => '{BASE URL}/{Service Name}/ref/poli/tanggal/{tanggal}',
                    'summary'      => 'Melihat referensi poli FKTP pada tanggal tertentu.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'badges'       => ['New', 'Perlu Dekripsi'],
                    'params'       => [['name' => 'tanggal', 'in' => 'path', 'desc' => 'Tanggal (yyyy-MM-dd)', 'example' => '2024-03-01']],
                    'response'     => <<<'JSON'
{
  "metadata": { "code": 1, "message": "OK" },
  "response": {
    "list": [
      { "namapoli": "POLI UMUM", "nmsubspesialis": "AKUPUNTUR MEDIK", "kdsubspesialis": "AKP", "kodepoli": "001" },
      { "namapoli": "POLI GIGI & MULUT", "kodepoli": "002" }
    ]
  }
}
JSON,
                ],
                [
                    'id'           => 'antreanfktp-bpjs-ref-dokter',
                    'code'         => '7.2.2',
                    'title'        => 'Referensi Dokter',
                    'method'       => 'GET',
                    'url'          => '{BASE URL}/{Service Name}/ref/dokter/kodepoli/{kodepoli}/tanggal/{tanggal}',
                    'summary'      => 'Melihat list dokter per poli beserta jam praktek dan kapasitas.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'badges'       => ['New', 'Perlu Dekripsi'],
                    'params'       => [
                        ['name' => 'kodepoli', 'in' => 'path', 'desc' => 'Kode Poli', 'example' => '001'],
                        ['name' => 'tanggal', 'in' => 'path', 'desc' => 'Tanggal (yyyy-MM-dd)', 'example' => '2024-03-01'],
                    ],
                    'response'     => <<<'JSON'
{
  "metadata": { "code": 1, "message": "OK" },
  "response": {
    "list": [
      { "namadokter": "drg. Kusumawati Sukadi, Sp.BM", "kodedokter": 700, "jampraktek": "07:00-12:00", "kapasitas": 100 },
      { "namadokter": "Dr. Dr. Noer Rachma, Sp.KFR", "kodedokter": 854, "jampraktek": "12:00-16:00", "kapasitas": 60 }
    ]
  }
}
JSON,
                ],
                [
                    'id'           => 'antreanfktp-bpjs-add',
                    'code'         => '7.2.3',
                    'title'        => 'Tambah Antrean',
                    'method'       => 'POST',
                    'url'          => '{BASE URL}/{Service Name}/antrean/add',
                    'summary'      => 'Mengirimkan data tambah antrean dari sistem FKTP ke BPJS.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'badges'       => ['New'],
                    'request'      => <<<'JSON'
{
  "nomorkartu": "00012345678",
  "nik": "3212345678987654",
  "nohp": "085635228888",
  "kodepoli": "ANA",
  "namapoli": "Anak",
  "norm": "123345",
  "tanggalperiksa": "2021-01-28",
  "kodedokter": 12345,
  "namadokter": "Dr. Hendra",
  "jampraktek": "08:00-16:00",
  "nomorantrean": "A-12",
  "angkaantrean": 12,
  "keterangan": ""
}
JSON,
                    'response'     => <<<'JSON'
{ "metadata": { "message": "Ok", "code": 200 } }
JSON,
                ],
                [
                    'id'           => 'antreanfktp-bpjs-panggil',
                    'code'         => '7.2.4',
                    'title'        => 'Update Status / Panggil Antrean',
                    'method'       => 'POST',
                    'url'          => '{BASE URL}/{Service Name}/antrean/panggil',
                    'summary'      => 'Update status kehadiran antrean pasien (1 = Hadir, 2 = Tidak Hadir).',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'badges'       => ['New'],
                    'request'      => <<<'JSON'
{
  "tanggalperiksa": "2024-03-01",
  "kodepoli": "001",
  "nomorkartu": "0000034563234",
  "status": 1,
  "waktu": 1616559330000
}
JSON,
                    'response'     => <<<'JSON'
{ "metadata": { "message": "Ok", "code": 200 } }
JSON,
                    'notes'        => ['status: 1 = Hadir, 2 = Tidak Hadir. waktu: timestamp dalam milisecond.'],
                ],
                [
                    'id'           => 'antreanfktp-bpjs-batal',
                    'code'         => '7.2.5',
                    'title'        => 'Batal Antrean',
                    'method'       => 'POST',
                    'url'          => '{BASE URL}/{Service Name}/antrean/batal',
                    'summary'      => 'Membatalkan antrean pasien di server BPJS FKTP.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'badges'       => ['New'],
                    'request'      => <<<'JSON'
{
  "tanggalperiksa": "2024-01-03",
  "kodepoli": "001",
  "nomorkartu": "0000045258563",
  "alasan": "Terjadi perubahan jadwal dokter"
}
JSON,
                    'response'     => <<<'JSON'
{ "metadata": { "message": "Ok", "code": 200 } }
JSON,
                ],
            ],
        ],
    ],
];
