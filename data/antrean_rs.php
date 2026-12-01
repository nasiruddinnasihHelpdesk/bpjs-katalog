<?php
declare(strict_types=1);

$rsAntreanResponse = <<<'JSON'
{
  "response": {
    "list": [
      {
        "kodebooking": "ABC0000001",
        "tanggal": "2021-03-24",
        "kodepoli": "INT",
        "kodedokter": 1234,
        "jampraktek": "08:00-17:00",
        "nik": "2749494383830001",
        "nokapst": "0000000000013",
        "nohp": "081234567890",
        "norekammedis": "654321",
        "jeniskunjungan": 1,
        "nomorreferensi": "1029R0021221K000012",
        "sumberdata": "Mobile JKN",
        "ispeserta": 1,
        "noantrean": "INT-0001",
        "estimasidilayani": 1669278161000,
        "createdtime": 1669278161000,
        "status": "Selesai dilayani"
      }
    ]
  },
  "metadata": { "code": 200, "message": "OK" }
}
JSON;

$dashboardResponse = <<<'JSON'
{
  "metadata": { "code": 200, "message": "OK" },
  "response": {
    "list": [
      {
        "kdppk": "1311R002",
        "waktu_task1": 0, "waktu_task2": 0, "waktu_task3": 0,
        "waktu_task4": 0, "waktu_task5": 0, "waktu_task6": 0,
        "avg_waktu_task1": 0, "avg_waktu_task2": 0, "avg_waktu_task3": 0,
        "avg_waktu_task4": 0, "avg_waktu_task5": 0, "avg_waktu_task6": 0,
        "jumlah_antrean": 1,
        "namapoli": "BEDAH",
        "nmppk": "RSU AISYIYAH",
        "kodepoli": "BED",
        "insertdate": 1627873951000,
        "tanggal": "2021-04-16"
      }
    ]
  }
}
JSON;

return [
    'id'          => 'antrean-rs',
    'section_num' => '4',
    'name'        => 'Antrean RS',
    'tagline'     => 'Web Service Antrean Online Rumah Sakit (WS BPJS & WS RS untuk Mobile JKN).',
    'icon'        => 'clock',
    'accent'      => '#0284C7',
    'base_url'    => 'https://apijkn-dev.bpjs-kesehatan.go.id/antreanrs_dev',
    'auth_type'   => 'hmac',
    'auth_label'  => 'HMAC-SHA256 (WS BPJS) · x-token (WS RS)',
    'pages'       => [
        [
            'id'        => 'ws-bpjs',
            'code'      => '4.1',
            'title'     => 'Antrean RS — WS BPJS (Diakses RS)',
            'type'      => 'endpoints',
            'summary'   => '17 endpoint Antrean RS yang disediakan server BPJS Kesehatan untuk diakses sistem Rumah Sakit. Memakai header standar: x-cons-id, x-timestamp, x-signature, user_key.',
            'endpoints' => [
                [
                    'id'           => 'antreanrs-bpjs-ref-poli',
                    'code'         => '4.1.1',
                    'title'        => 'Referensi Poli',
                    'method'       => 'GET',
                    'url'          => '{BASE URL}/{Service Name}/ref/poli',
                    'summary'      => 'Melihat referensi poli yang ada pada Aplikasi HFIS.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'badges'       => ['Perlu Dekripsi'],
                    'response'     => <<<'JSON'
{
  "metadata": { "code": 1, "message": "OK" },
  "response": {
    "list": [
      { "nmpoli": "AKUPUNTUR MEDIK", "nmsubspesialis": "AKUPUNTUR MEDIK", "kdsubspesialis": "AKP", "kdpoli": "AKP" },
      { "nmpoli": "ANAK", "nmsubspesialis": "ANAK ALERGI IMUNOLOGI", "kdsubspesialis": "027", "kdpoli": "ANA" }
    ]
  }
}
JSON,
                ],
                [
                    'id'           => 'antreanrs-bpjs-ref-dokter',
                    'code'         => '4.1.2',
                    'title'        => 'Referensi Dokter',
                    'method'       => 'GET',
                    'url'          => '{BASE URL}/{Service Name}/ref/dokter',
                    'summary'      => 'Melihat referensi dokter yang ada pada Aplikasi HFIS.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'badges'       => ['Perlu Dekripsi'],
                    'response'     => <<<'JSON'
{
  "metadata": { "code": 1, "message": "OK" },
  "response": {
    "list": [
      { "namadokter": "drg. Kusumawati Sukadi, Sp.BM", "kodedokter": 700 },
      { "namadokter": "Dr. Dr. Noer Rachma, Sp.KFR", "kodedokter": 854 }
    ]
  }
}
JSON,
                ],
                [
                    'id'           => 'antreanrs-bpjs-jadwal-dokter',
                    'code'         => '4.1.3',
                    'title'        => 'Referensi Jadwal Dokter',
                    'method'       => 'GET',
                    'url'          => '{BASE URL}/{Service Name}/jadwaldokter/kodepoli/{Parameter1}/tanggal/{Parameter2}',
                    'summary'      => 'Melihat referensi jadwal dokter yang ada pada Aplikasi HFIS.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'badges'       => ['Perlu Dekripsi'],
                    'params'       => [
                        ['name' => 'Parameter1', 'in' => 'path', 'desc' => 'Kode poli BPJS (contoh ANA)', 'example' => 'ANA'],
                        ['name' => 'Parameter2', 'in' => 'path', 'desc' => 'Tanggal (format yyyy-MM-dd)', 'example' => '2021-08-07'],
                    ],
                    'response'     => <<<'JSON'
{
  "response": {
    "list": [
      {
        "kodesubspesialis": "ANA", "hari": 4, "kapasitaspasien": 54, "libur": 0,
        "namahari": "KAMIS", "jadwal": "08:00 - 12:00", "namasubspesialis": "ANAK",
        "namadokter": "DR. OKTORA WAHYU WIJAYANTO, SP.A",
        "kodepoli": "ANA", "namapoli": "Anak", "kodedokter": 33690
      },
      {
        "kodesubspesialis": "ANA", "hari": 4, "kapasitaspasien": 20, "libur": 0,
        "namahari": "KAMIS", "jadwal": "13:00 - 17:00", "namasubspesialis": "ANAK",
        "namadokter": "DR. OKTORA WAHYU WIJAYANTO, SP.A",
        "kodepoli": "ANA", "namapoli": "Anak", "kodedokter": 33690
      }
    ]
  },
  "metadata": { "message": "Ok", "code": 200 }
}
JSON,
                    'notes'        => ['hari: 1 (Senin), 2 (Selasa), 3 (Rabu), 4 (Kamis), 5 (Jumat), 6 (Sabtu), 7 (Minggu), 8 (hari libur nasional).'],
                ],
                [
                    'id'           => 'antreanrs-bpjs-ref-poli-fp',
                    'code'         => '4.1.4',
                    'title'        => 'Referensi Poli Finger Print',
                    'method'       => 'GET',
                    'url'          => '{BASE URL}/{Service Name}/ref/poli/fp',
                    'summary'      => 'Melihat referensi poli yang mewajibkan finger print.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'badges'       => ['New', 'Perlu Dekripsi'],
                    'response'     => <<<'JSON'
{
  "response": {
    "list": [
      { "kodesubspesialis": "027", "namasubspesialis": "Anak Alergi Imunologi", "kodepoli": "ANA", "namapoli": "ANAK" }
    ]
  },
  "metadata": { "message": "Ok", "code": 1 }
}
JSON,
                ],
                [
                    'id'           => 'antreanrs-bpjs-ref-pasien-fp',
                    'code'         => '4.1.5',
                    'title'        => 'Referensi Pasien Finger Print',
                    'method'       => 'GET',
                    'url'          => '{BASE URL}/{Service Name}/ref/pasien/fp/identitas/{nik/noka}/noidentitas/{noidentitas}',
                    'summary'      => 'Melihat status pendaftaran finger print pasien berdasarkan NIK atau No. Kartu.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'badges'       => ['New', 'Perlu Dekripsi'],
                    'params'       => [
                        ['name' => 'nik/noka', 'in' => 'path', 'desc' => 'Jenis identitas: nik atau noka', 'example' => 'noka'],
                        ['name' => 'noidentitas', 'in' => 'path', 'desc' => 'Nomor NIK atau Nomor Kartu JKN', 'example' => '0000000000031'],
                    ],
                    'response'     => <<<'JSON'
{
  "response": {
    "nomorkartu": "0000000000031",
    "nik": "6748373747440003",
    "tgllahir": "2000-04-02",
    "daftarfp": 1
  },
  "metadata": { "message": "Ok", "code": 1 }
}
JSON,
                ],
                [
                    'id'           => 'antreanrs-bpjs-update-jadwal',
                    'code'         => '4.1.6',
                    'title'        => 'Update Jadwal Dokter',
                    'method'       => 'POST',
                    'url'          => '{BASE URL}/{Service Name}/jadwaldokter/updatejadwaldokter',
                    'summary'      => 'Update jadwal dokter yang ada pada Aplikasi HFIS.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'request'      => <<<'JSON'
{
  "kodepoli": "ANA",
  "kodesubspesialis": "ANA",
  "kodedokter": 12346,
  "jadwal": [
    { "hari": "1", "buka": "08:00", "tutup": "10:00" },
    { "hari": "2", "buka": "15:00", "tutup": "17:00" }
  ]
}
JSON,
                    'response'     => <<<'JSON'
{ "metadata": { "message": "Ok", "code": 200 } }
JSON,
                    'notes'        => [
                        'Data yang berhasil disimpan menunggu approval manual BPJS cabang (jam 20.01–00.00) atau otomatis approve by sistem setelah jam 00.00 dan berlaku esok harinya (H+1).',
                    ],
                ],
                [
                    'id'           => 'antreanrs-bpjs-add',
                    'code'         => '4.1.7',
                    'title'        => 'Tambah Antrean',
                    'method'       => 'POST',
                    'url'          => '{BASE URL}/{Service Name}/antrean/add',
                    'summary'      => 'Menambah Antrean RS (pasien JKN maupun NON JKN).',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'request'      => <<<'JSON'
{
  "kodebooking": "16032021A001",
  "jenispasien": "JKN",
  "nomorkartu": "00012345678",
  "nik": "3212345678987654",
  "nohp": "085635228888",
  "kodepoli": "ANA",
  "namapoli": "Anak",
  "pasienbaru": 0,
  "norm": "123345",
  "tanggalperiksa": "2021-01-28",
  "kodedokter": 12345,
  "namadokter": "Dr. Hendra",
  "jampraktek": "08:00-16:00",
  "jeniskunjungan": 1,
  "nomorreferensi": "0001R0040116A000001",
  "nomorantrean": "A-12",
  "angkaantrean": 12,
  "estimasidilayani": 1615869169000,
  "sisakuotajkn": 5,
  "kuotajkn": 30,
  "sisakuotanonjkn": 5,
  "kuotanonjkn": 30,
  "keterangan": "Peserta harap 30 menit lebih awal guna pencatatan administrasi."
}
JSON,
                    'request_spec' => <<<'TEXT'
"kodebooking"      : {kodebooking unik}
"jenispasien"      : {JKN / NON JKN}
"nomorkartu"       : {noka BPJS, kosong jika NON JKN}
"kodepoli"         : {memakai kode subspesialis BPJS}
"pasienbaru"       : {1 (Ya), 0 (Tidak)}
"jeniskunjungan"   : {1 (Rujukan FKTP), 2 (Rujukan Internal), 3 (Kontrol), 4 (Rujukan Antar RS)}
"nomorreferensi"   : {norujukan/kontrol pasien JKN, kosong jika NON JKN}
"estimasidilayani" : {timestamp dalam miliseconds}
TEXT,
                    'response'     => <<<'JSON'
{ "metadata": { "message": "Ok", "code": 200 } }
JSON,
                ],
                [
                    'id'           => 'antreanrs-bpjs-farmasi-add',
                    'code'         => '4.1.8',
                    'title'        => 'Tambah Antrean Farmasi',
                    'method'       => 'POST',
                    'url'          => '{BASE URL}/{Service Name}/antrean/farmasi/add',
                    'summary'      => 'Menambah Antrean Farmasi RS (racikan / non racikan).',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'badges'       => ['New'],
                    'request'      => <<<'JSON'
{
  "kodebooking": "16032021A001",
  "jenisresep": "racikan",
  "nomorantrean": 1,
  "keterangan": ""
}
JSON,
                    'response'     => <<<'JSON'
{ "metadata": { "message": "Ok", "code": 200 } }
JSON,
                    'notes'        => ['jenisresep: racikan atau non racikan.'],
                ],
                [
                    'id'           => 'antreanrs-bpjs-updatewaktu',
                    'code'         => '4.1.9',
                    'title'        => 'Update Waktu Antrean',
                    'method'       => 'POST',
                    'url'          => '{BASE URL}/{Service Name}/antrean/updatewaktu',
                    'summary'      => 'Mengirimkan timestamp waktu tunggu / waktu layan per Task ID (1 s.d. 7, 99).',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'badges'       => ['Update'],
                    'tables'       => [
                        [
                            'title'   => 'Daftar Nilai taskid',
                            'columns' => ['taskid', 'Keterangan'],
                            'rows'    => [
                                ['1', 'Mulai waktu tunggu admisi'],
                                ['2', 'Akhir waktu tunggu admisi / mulai waktu layan admisi'],
                                ['3', 'Akhir waktu layan admisi / mulai waktu tunggu poli'],
                                ['4', 'Akhir waktu tunggu poli / mulai waktu layan poli'],
                                ['5', 'Akhir waktu layan poli / mulai waktu tunggu farmasi'],
                                ['6', 'Akhir waktu tunggu farmasi / mulai waktu layan farmasi membuat obat'],
                                ['7', 'Akhir waktu obat selesai dibuat'],
                                ['99', 'Tidak hadir / batal'],
                            ],
                        ],
                    ],
                    'request'      => <<<'JSON'
{
  "kodebooking": "16032021A001",
  "taskid": 1,
  "waktu": 1616559330000,
  "jenisresep": "Tidak ada/Racikan/Non racikan"
}
JSON,
                    'response'     => <<<'JSON'
{ "metadata": { "message": "Ok", "code": 200 } }
JSON,
                    'notes'        => [
                        'Alur Pasien Baru: 1-2-3-4-5 (+ 6-7 bila ada obat). Alur Pasien Lama: 3-4-5 (+ 6-7 bila ada obat).',
                        'Sisa antrean berkurang pada task 5; pemanggilan antrean poli muncul pada task 4; check-in pasien baru mulai task 1, pasien lama mulai task 3.',
                        'Pengiriman Task Id harus berurutan dan timestamp Task Id kecil lebih awal dari Task Id lebih besar.',
                        'jenisresep khusus RS yang sudah implementasi antrean farmasi; bila belum, field jenisresep dapat dihilangkan.',
                    ],
                ],
                [
                    'id'           => 'antreanrs-bpjs-batal',
                    'code'         => '4.1.10',
                    'title'        => 'Batal Antrean',
                    'method'       => 'POST',
                    'url'          => '{BASE URL}/{Service Name}/antrean/batal',
                    'summary'      => 'Membatalkan antrean pasien di server BPJS.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'request'      => <<<'JSON'
{
  "kodebooking": "16032021A001",
  "keterangan": "Terjadi perubahan jadwal dokter, silahkan daftar kembali"
}
JSON,
                    'response'     => <<<'JSON'
{ "metadata": { "message": "Ok", "code": 200 } }
JSON,
                ],
                [
                    'id'           => 'antreanrs-bpjs-listtask',
                    'code'         => '4.1.11',
                    'title'        => 'List Waktu Task Id',
                    'method'       => 'POST',
                    'url'          => '{BASE URL}/{Service Name}/antrean/getlisttask',
                    'summary'      => 'Melihat daftar waktu Task Id yang telah dikirim ke BPJS.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'badges'       => ['Perlu Dekripsi'],
                    'request'      => <<<'JSON'
{ "kodebooking": "Y03-20#1617068533" }
JSON,
                    'response'     => <<<'JSON'
{
  "response": {
    "list": [
      {
        "wakturs": "16-03-2021 11:32:49 WIB",
        "waktu": "24-03-2021 12:55:23 WIB",
        "taskname": "mulai waktu tunggu admisi",
        "taskid": 1,
        "kodebooking": "Y03-20#1617068533"
      }
    ]
  },
  "metadata": { "code": 200, "message": "OK" }
}
JSON,
                ],
                [
                    'id'           => 'antreanrs-bpjs-dashboard-tgl',
                    'code'         => '4.1.12',
                    'title'        => 'Dashboard Per Tanggal',
                    'method'       => 'GET',
                    'url'          => '{Base URL}/{Service Name}/dashboard/waktutunggu/tanggal/{Parameter1}/waktu/{Parameter2}',
                    'summary'      => 'Dashboard waktu tunggu & waktu layan per tanggal.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'params'       => [
                        ['name' => 'Parameter1', 'in' => 'path', 'desc' => 'Tanggal (contoh 2021-04-16)', 'example' => '2021-04-16'],
                        ['name' => 'Parameter2', 'in' => 'path', 'desc' => 'Sumber waktu: rs atau server', 'example' => 'rs'],
                    ],
                    'response'     => $dashboardResponse,
                    'notes'        => [
                        'Waktu Task 1 = tunggu admisi, Task 2 = layan admisi, Task 3 = tunggu poli, Task 4 = layan poli, Task 5 = tunggu farmasi, Task 6 = layan farmasi (semua dalam detik).',
                        'insertdate = timestamp pengambilan data (milisecond). Waktu server dicatat server BPJS; waktu rs dikirimkan oleh RS.',
                    ],
                ],
                [
                    'id'           => 'antreanrs-bpjs-dashboard-bln',
                    'code'         => '4.1.13',
                    'title'        => 'Dashboard Per Bulan',
                    'method'       => 'GET',
                    'url'          => '{Base URL}/{Service Name}/dashboard/waktutunggu/bulan/{Parameter1}/tahun/{Parameter2}/waktu/{Parameter3}',
                    'summary'      => 'Dashboard waktu tunggu & waktu layan per bulan.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'params'       => [
                        ['name' => 'Parameter1', 'in' => 'path', 'desc' => 'Bulan (contoh 07)', 'example' => '07'],
                        ['name' => 'Parameter2', 'in' => 'path', 'desc' => 'Tahun (contoh 2021)', 'example' => '2021'],
                        ['name' => 'Parameter3', 'in' => 'path', 'desc' => 'Sumber waktu: rs atau server', 'example' => 'server'],
                    ],
                    'response'     => $dashboardResponse,
                ],
                [
                    'id'           => 'antreanrs-bpjs-pendaftaran-tgl',
                    'code'         => '4.1.14',
                    'group_label'  => 'Data Pendaftaran Antrean',
                    'title'        => 'Antrean Per Tanggal',
                    'method'       => 'GET',
                    'url'          => '{BASE URL}/{Service Name}/antrean/pendaftaran/tanggal/{tanggal}',
                    'summary'      => 'Melihat daftar pendaftaran antrean pada tanggal tertentu.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'badges'       => ['New', 'Perlu Dekripsi'],
                    'params'       => [['name' => 'tanggal', 'in' => 'path', 'desc' => 'Tanggal pelayanan (yyyy-MM-dd)', 'example' => '2021-03-24']],
                    'response'     => $rsAntreanResponse,
                ],
                [
                    'id'           => 'antreanrs-bpjs-pendaftaran-kodebooking',
                    'code'         => '4.1.15',
                    'title'        => 'Antrean Per Kode Booking',
                    'method'       => 'GET',
                    'url'          => '{BASE URL}/{Service Name}/antrean/pendaftaran/kodebooking/{kodebooking}',
                    'summary'      => 'Melihat detail pendaftaran antrean berdasarkan kode booking.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'badges'       => ['New', 'Perlu Dekripsi'],
                    'params'       => [['name' => 'kodebooking', 'in' => 'path', 'desc' => 'Kode booking antrean', 'example' => 'ABC0000001']],
                    'response'     => $rsAntreanResponse,
                ],
                [
                    'id'           => 'antreanrs-bpjs-pendaftaran-aktif',
                    'code'         => '4.1.16',
                    'title'        => 'Antrean Belum Dilayani',
                    'method'       => 'GET',
                    'url'          => '{BASE URL}/{Service Name}/antrean/pendaftaran/aktif',
                    'summary'      => 'Melihat seluruh pendaftaran antrean aktif yang belum dilayani.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'badges'       => ['New', 'Perlu Dekripsi'],
                    'response'     => $rsAntreanResponse,
                ],
                [
                    'id'           => 'antreanrs-bpjs-pendaftaran-filter',
                    'code'         => '4.1.17',
                    'title'        => 'Antrean Belum Dilayani Per Poli/Dokter/Hari/Jam Praktek',
                    'method'       => 'GET',
                    'url'          => '{BASE URL}/{Service Name}/antrean/pendaftaran/kodepoli/{kodepoli}/kodedokter/{kodedokter}/hari/{hari}/jampraktek/{jampraktek}',
                    'summary'      => 'Melihat daftar antrean belum dilayani difilter per poli, dokter, hari, dan jam praktek.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'badges'       => ['New', 'Perlu Dekripsi'],
                    'params'       => [
                        ['name' => 'kodepoli', 'in' => 'path', 'desc' => 'Kode Poli BPJS', 'example' => 'INT'],
                        ['name' => 'kodedokter', 'in' => 'path', 'desc' => 'Kode Dokter BPJS', 'example' => '1234'],
                        ['name' => 'hari', 'in' => 'path', 'desc' => 'Kode Hari (1-8)', 'example' => '3'],
                        ['name' => 'jampraktek', 'in' => 'path', 'desc' => 'Jam Praktek Dokter', 'example' => '08:00-17:00'],
                    ],
                    'response'     => $rsAntreanResponse,
                ],
            ],
        ],
        [
            'id'        => 'ws-rs',
            'code'      => '4.2',
            'title'     => 'Antrean RS — WS RS (Diakses Mobile JKN)',
            'type'      => 'endpoints',
            'summary'   => '11 endpoint Web Service yang dibangun oleh Rumah Sakit untuk diakses sistem BPJS / Mobile JKN. Autentikasi menggunakan x-token & x-username (kecuali endpoint Token).',
            'endpoints' => [
                [
                    'id'           => 'antreanrs-rs-token',
                    'code'         => '4.2.1',
                    'title'        => 'Token',
                    'method'       => 'GET',
                    'url'          => '{RS BASE URL}/token',
                    'summary'      => 'Membuat token autentikasi untuk diakses oleh sistem BPJS / Mobile JKN.',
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
                    'notes'        => ['User dan password diberikan oleh RS ke BPJS Kesehatan untuk mengakses WS RS.'],
                ],
                [
                    'id'           => 'antreanrs-rs-status',
                    'code'         => '4.2.2',
                    'title'        => 'Status Antrean',
                    'method'       => 'POST',
                    'url'          => '{RS BASE URL}/antrean/status',
                    'summary'      => 'Menampilkan status antrean per poli untuk perencanaan kedatangan pasien.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'headers'      => [
                        ['name' => 'x-token', 'value' => '{token}'],
                        ['name' => 'x-username', 'value' => '{user akses}'],
                    ],
                    'request'      => <<<'JSON'
{
  "kodepoli": "ANA",
  "kodedokter": 12346,
  "tanggalperiksa": "2020-01-28",
  "jampraktek": "08:00-16:00"
}
JSON,
                    'response'     => <<<'JSON'
{
  "response": {
    "namapoli": "Anak",
    "namadokter": "Dr. Hendra",
    "totalantrean": 25,
    "sisaantrean": 4,
    "antreanpanggil": "A-21",
    "sisakuotajkn": 5,
    "kuotajkn": 30,
    "sisakuotanonjkn": 5,
    "kuotanonjkn": 30,
    "keterangan": ""
  },
  "metadata": { "message": "Ok", "code": 200 }
}
JSON,
                    'notes'        => ['Metadata code — 200: Sukses, 201: Gagal (isi message sesuai kondisi di lapangan).'],
                ],
                [
                    'id'           => 'antreanrs-rs-ambil',
                    'code'         => '4.2.3',
                    'title'        => 'Ambil Antrean',
                    'method'       => 'POST',
                    'url'          => '{RS BASE URL}/antrean/ambil',
                    'summary'      => 'Mengambil nomor antrean poliklinik RS dari Mobile JKN.',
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
  "nohp": "085635228888",
  "kodepoli": "ANA",
  "norm": "123345",
  "tanggalperiksa": "2021-01-28",
  "kodedokter": 12345,
  "jampraktek": "08:00-16:00",
  "jeniskunjungan": 1,
  "nomorreferensi": "0001R0040116A000001"
}
JSON,
                    'response'     => <<<'JSON'
{
  "response": {
    "nomorantrean": "A-12",
    "angkaantrean": 12,
    "kodebooking": "16032021A001",
    "norm": "123345",
    "namapoli": "Anak",
    "namadokter": "Dr. Hendra",
    "estimasidilayani": 1615869169000,
    "sisakuotajkn": 5,
    "kuotajkn": 30,
    "sisakuotanonjkn": 5,
    "kuotanonjkn": 30,
    "keterangan": "Peserta harap 60 menit lebih awal guna pencatatan administrasi."
  },
  "metadata": { "message": "Ok", "code": 200 }
}
JSON,
                    'notes'        => [
                        'estimasidilayani dalam format timestamp milisecond.',
                        'Metadata code — 200: Sukses, 201: Gagal, 202: Pasien Baru (memicu Mobile JKN memanggil WS Info Pasien Baru).',
                    ],
                ],
                [
                    'id'           => 'antreanrs-rs-sisa',
                    'code'         => '4.2.4',
                    'title'        => 'Sisa Antrean',
                    'method'       => 'POST',
                    'url'          => '{RS BASE URL}/antrean/sisa',
                    'summary'      => 'Melihat sisa antrean di hari H pelayanan.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'headers'      => [
                        ['name' => 'x-token', 'value' => '{token}'],
                        ['name' => 'x-username', 'value' => '{user akses}'],
                    ],
                    'request'      => <<<'JSON'
{ "kodebooking": "16032021A001" }
JSON,
                    'response'     => <<<'JSON'
{
  "response": {
    "nomorantrean": "A20",
    "namapoli": "Anak",
    "namadokter": "Dr. Hendra",
    "sisaantrean": 12,
    "antreanpanggil": "A-8",
    "waktutunggu": 9000,
    "keterangan": ""
  },
  "metadata": { "message": "Ok", "code": 200 }
}
JSON,
                    'notes'        => ['waktutunggu dalam detik dengan formula: SPM * (sisa antrean - 1).'],
                ],
                [
                    'id'           => 'antreanrs-rs-batal',
                    'code'         => '4.2.5',
                    'title'        => 'Batal Antrean',
                    'method'       => 'POST',
                    'url'          => '{BASE URL}/antrean/batal',
                    'summary'      => 'Membatalkan antrean pasien pada sistem RS.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'headers'      => [
                        ['name' => 'x-token', 'value' => '{token}'],
                        ['name' => 'x-username', 'value' => '{user akses}'],
                    ],
                    'request'      => <<<'JSON'
{
  "kodebooking": "16032021A001",
  "keterangan": "Ada kebutuhan mendadak"
}
JSON,
                    'response'     => <<<'JSON'
{ "metadata": { "message": "Ok", "code": 200 } }
JSON,
                ],
                [
                    'id'           => 'antreanrs-rs-checkin',
                    'code'         => '4.2.6',
                    'title'        => 'Check In',
                    'method'       => 'POST',
                    'url'          => '{RS BASE URL}/antrean/checkin',
                    'summary'      => 'Memastikan pasien sudah datang di RS (check-in via Mobile JKN).',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'headers'      => [
                        ['name' => 'x-token', 'value' => '{token}'],
                        ['name' => 'x-username', 'value' => '{user akses}'],
                    ],
                    'request'      => <<<'JSON'
{
  "kodebooking": "16032021A001",
  "waktu": 1616559330000
}
JSON,
                    'response'     => <<<'JSON'
{ "metadata": { "code": 200, "message": "OK" } }
JSON,
                ],
                [
                    'id'           => 'antreanrs-rs-pasienbaru',
                    'code'         => '4.2.7',
                    'title'        => 'Info Pasien Baru',
                    'method'       => 'POST',
                    'url'          => '{RS BASE URL}/antrean/pasienbaru',
                    'summary'      => 'Menerima informasi identitas pasien baru yang belum memiliki No. RM di RS.',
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
  "nohp": "085635228888",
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
{
  "response": { "norm": "123456" },
  "metadata": {
    "message": "Harap datang ke admisi untuk melengkapi data rekam medis",
    "code": 200
  }
}
JSON,
                ],
                [
                    'id'           => 'antreanrs-rs-jadwal-operasi-rs',
                    'code'         => '4.2.8',
                    'title'        => 'Jadwal Operasi RS',
                    'method'       => 'POST',
                    'url'          => '{RS BASE URL}/operasi/rs',
                    'summary'      => 'Informasi jadwal operasi di rumah sakit dalam rentang tanggal.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'headers'      => [
                        ['name' => 'x-token', 'value' => '{token}'],
                        ['name' => 'x-username', 'value' => '{user akses}'],
                    ],
                    'request'      => <<<'JSON'
{
  "tanggalawal": "2019-12-11",
  "tanggalakhir": "2019-12-13"
}
JSON,
                    'response'     => <<<'JSON'
{
  "response": {
    "list": [
      {
        "kodebooking": "123456ZXC",
        "tanggaloperasi": "2019-12-11",
        "jenistindakan": "operasi gigi",
        "kodepoli": "001",
        "namapoli": "Poli Bedah Mulut",
        "terlaksana": 1,
        "nopeserta": "0000000924782",
        "lastupdate": 1577417743000
      },
      {
        "kodebooking": "67890QWE",
        "tanggaloperasi": "2019-12-11",
        "jenistindakan": "operasi mulut",
        "kodepoli": "001",
        "namapoli": "Poli Bedah Mulut",
        "terlaksana": 0,
        "nopeserta": "",
        "lastupdate": 1577417743000
      }
    ]
  },
  "metadata": { "message": "Ok", "code": 200 }
}
JSON,
                    'notes'        => ['Kode poli memakai kode subspesialis BPJS.'],
                ],
                [
                    'id'           => 'antreanrs-rs-jadwal-operasi-pasien',
                    'code'         => '4.2.9',
                    'title'        => 'Jadwal Operasi Pasien',
                    'method'       => 'POST',
                    'url'          => '{RS BASE URL}/operasi/pasien',
                    'summary'      => 'Informasi jadwal operasi per peserta JKN.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'headers'      => [
                        ['name' => 'x-token', 'value' => '{token}'],
                        ['name' => 'x-username', 'value' => '{user akses}'],
                    ],
                    'request'      => <<<'JSON'
{ "nopeserta": "0000000000123" }
JSON,
                    'response'     => <<<'JSON'
{
  "response": {
    "list": [
      {
        "kodebooking": "123456ZXC",
        "tanggaloperasi": "2019-12-11",
        "jenistindakan": "operasi gigi",
        "kodepoli": "001",
        "namapoli": "Poli Bedah Mulut",
        "terlaksana": 0
      }
    ]
  },
  "metadata": { "message": "Ok", "code": 200 }
}
JSON,
                ],
                [
                    'id'           => 'antreanrs-rs-farmasi-ambil',
                    'code'         => '4.2.10',
                    'title'        => 'Ambil Antrean Farmasi',
                    'method'       => 'POST',
                    'url'          => '{RS BASE URL}/farmasi/ambil',
                    'summary'      => 'Mengambil nomor antrean farmasi berdasarkan kodebooking.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'badges'       => ['New'],
                    'headers'      => [
                        ['name' => 'x-token', 'value' => '{token}'],
                        ['name' => 'x-username', 'value' => '{user akses}'],
                    ],
                    'request'      => <<<'JSON'
{ "kodebooking": "00012345678" }
JSON,
                    'response'     => <<<'JSON'
{
  "response": {
    "jenisresep": "Racikan/Non Racikan",
    "nomorantrean": 1,
    "keterangan": ""
  },
  "metadata": { "message": "Ok", "code": 200 }
}
JSON,
                ],
                [
                    'id'           => 'antreanrs-rs-farmasi-status',
                    'code'         => '4.2.11',
                    'title'        => 'Status Antrean Farmasi',
                    'method'       => 'POST',
                    'url'          => '{RS BASE URL}/farmasi/status',
                    'summary'      => 'Mengetahui status antrean farmasi secara real-time.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'badges'       => ['New'],
                    'headers'      => [
                        ['name' => 'x-token', 'value' => '{token}'],
                        ['name' => 'x-username', 'value' => '{user akses}'],
                    ],
                    'request'      => <<<'JSON'
{ "kodebooking": "00012345678" }
JSON,
                    'response'     => <<<'JSON'
{
  "response": {
    "jenisresep": "Racikan/Non Racikan",
    "totalantrean": 10,
    "sisaantrean": 8,
    "antreanpanggil": 2,
    "keterangan": ""
  },
  "metadata": { "message": "Ok", "code": 200 }
}
JSON,
                ],
            ],
        ],
    ],
];
