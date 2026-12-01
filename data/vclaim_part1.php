<?php
declare(strict_types=1);

$shared = require __DIR__ . '/shared_snippets.php';

return [
    [
        'id'      => 'panduan',
        'code'    => '3.0',
        'title'   => 'Panduan Bridging VClaim',
        'type'    => 'guide',
        'summary' => 'Dokumen Panduan Bridging VClaim Versi 2 pada aplikasi Trust Mark BPJS Kesehatan.',
        'blocks'  => [
            [
                'kind'  => 'info',
                'title' => 'Download Panduan Bridging VClaim Versi 2',
                'body'  => 'Tautan unduhan resmi Panduan Bridging VClaim Versi 2 tersedia pada halaman Panduan di portal Trust Mark BPJS Kesehatan (dvlp.bpjs-kesehatan.go.id:8888/trust-mark). Pastikan sistem SIMRS telah menerapkan mekanisme autentikasi HMAC-SHA256 (§3.1) dan dekripsi AES-256-CBC + LZ-String (§3.2).',
            ],
            [
                'kind'  => 'tip',
                'title' => 'Alur Integrasi VClaim 2.0',
                'body'  => '1) Generate X-timestamp (UTC) & X-signature (HMAC-SHA256) beserta user_key. 2) Panggil endpoint VClaim menggunakan Base URL Development (https://apijkn-dev.bpjs-kesehatan.go.id/vclaim-rest-dev). 3) Dekripsi field response menggunakan AES-256-CBC dengan key consid + conspwd + timestamp, lalu dekompresi dengan LZ-String decompressFromEncodedURIComponent.',
            ],
        ],
        'endpoints' => [],
    ],
    [
        'id'      => 'create-signature',
        'code'    => '3.1',
        'title'   => 'Create Signature (Autentikasi Umum)',
        'type'    => 'guide',
        'summary' => 'Panduan pembuatan HTTP Header X-cons-id, X-timestamp, X-signature (HMAC-SHA256), dan user_key dalam 7 bahasa pemrograman.',
        'tables'  => [
            [
                'title'   => 'Header HTTP Wajib',
                'columns' => ['#', 'Nama Header', 'Nilai (contoh)', 'Keterangan'],
                'rows'    => [
                    ['1', 'X-cons-id', '743627386', 'Consumer ID dari BPJS Kesehatan'],
                    ['2', 'X-timestamp', '234234234', 'Generated unix-based timestamp (UTC)'],
                    ['3', 'X-signature', 'DogC5UiQurNcigrBdQ3QN5oYvXeUF5E82I/LHUcI9v0=', 'Generated signature dengan pola HMAC-SHA256 (Base64)'],
                    ['4', 'user_key', 'd795b04f4a72d74fae727be9da0xxxxx', 'user_key untuk akses webservice'],
                ],
            ],
        ],
        'blocks'  => [
            [
                'kind'  => 'info',
                'title' => 'Overview & Keamanan Consumer Secret',
                'body'  => 'Pemanggil web service (service consumer) memperoleh Consumer ID dan Consumer Secret dari BPJS Kesehatan. Informasi Consumer Secret hanya disimpan di sisi client (tidak dikirim dalam HTTP header) dan digunakan sebagai key untuk menghasilkan X-signature. X-timestamp menggunakan UTC unix-based time: (local time in UTC timezone in seconds) - (1970-01-01 in seconds).',
            ],
            [
                'kind'  => 'formula',
                'title' => 'Formula Signature HMAC-SHA256',
                'body'  => "variabel1 = consumerID & timestamp   (contoh: 1234&433223232)\nSignature = Base64( HMAC-SHA256( message = variabel1, key = consumerSecret ) )\n\nContoh verifikasi server BPJS Kesehatan:\nmessage : aaa\nkey     : bbb\nhasil   : 20BKS3PWnD3XU4JbSSZvVlGi2WWnDa8Sv9uHJ+wsELA=",
            ],
        ],
        'code_tabs' => $shared['signature_code_tabs'],
        'tool_cta'  => 'signature',
        'endpoints' => [],
    ],
    [
        'id'      => 'decrypt',
        'code'    => '3.2',
        'title'   => 'How to Decrypt',
        'type'    => 'guide',
        'summary' => 'Panduan dekripsi AES-256-CBC (SHA-256) dan dekompresi LZ-String untuk response Web Service VClaim.',
        'blocks'  => [
            [
                'kind'  => 'warning',
                'title' => 'Format Response Terenkripsi & Terkompresi',
                'body'  => 'Response kembalian dari web service VClaim sudah dalam bentuk terkompresi (Lz-string) dan terenkripsi (AES 256 mode CBC – SHA256). Key enkripsi dibentuk dari penggabungan string: consid + conspwd + timestamp request.',
            ],
            [
                'kind'  => 'formula',
                'title' => 'Urutan Langkah Decrypt Response',
                'body'  => "Key       : consid + conspwd + timestamp request (concatenate string)\nKey Hash  : SHA-256(Key) -> 32 bytes untuk AES-256 Key\nIV        : 16 bytes pertama dari SHA-256(Key)\n\nLangkah 1 : Dekripsi AES-256-CBC (Base64 decode ciphertext terlebih dahulu)\nLangkah 2 : Dekompresi LZ-String menggunakan decompressFromEncodedURIComponent()",
            ],
        ],
        'code_tabs' => $shared['decrypt_code_tabs'],
        'tool_cta'  => 'decrypt',
        'endpoints' => [],
    ],
    [
        'id'        => 'peserta',
        'code'      => '3.3',
        'title'     => 'Peserta',
        'type'      => 'endpoints',
        'summary'   => 'Pencarian data kepesertaan BPJS Kesehatan berdasarkan Nomor Kartu BPJS maupun NIK Kependudukan. Semua service memakai Content-Type: application/json; charset=utf-8, Format JSON.',
        'endpoints' => [
            [
                'id'           => 'vclaim-peserta-nokartu',
                'code'         => '3.3.1',
                'title'        => 'Pencarian Peserta by No. Kartu BPJS',
                'method'       => 'GET',
                'url'          => '{BASE URL}/{Service Name}/Peserta/nokartu/{parameter 1}/tglSEP/{parameter 2}',
                'summary'      => 'Pencarian data peserta BPJS Kesehatan berdasarkan Nomor Kartu BPJS.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'parameter 1', 'in' => 'path', 'desc' => 'Nomor Kartu BPJS (13 digit)', 'example' => '0011336526592'],
                    ['name' => 'parameter 2', 'in' => 'path', 'desc' => 'Tanggal Pelayanan/SEP — format yyyy-MM-dd', 'example' => '2026-08-19'],
                ],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "OK" },
  "response": {
    "peserta": {
      "cob": { "nmAsuransi": null, "noAsuransi": null, "tglTAT": null, "tglTMT": null },
      "hakKelas": { "keterangan": "KELAS I", "kode": "1" },
      "informasi": { "dinsos": null, "noSKTM": null, "prolanisPRB": null },
      "jenisPeserta": { "keterangan": "PEGAWAI SWASTA", "kode": "13" },
      "mr": { "noMR": null, "noTelepon": null },
      "nama": "TRI M",
      "nik": "3319022010810007",
      "noKartu": "0011336526592",
      "pisa": "1",
      "provUmum": { "kdProvider": "0138U020", "nmProvider": "KPRJ PALA MEDIKA" },
      "sex": "L",
      "statusPeserta": { "keterangan": "AKTIF", "kode": "0" },
      "tglCetakKartu": "2016-02-12",
      "tglLahir": "1981-10-10",
      "tglTAT": "2014-12-31",
      "tglTMT": "2008-10-01",
      "umur": {
        "umurSaatPelayanan": "35 tahun ,1 bulan ,11 hari",
        "umurSekarang": "35 tahun ,2 bulan ,10 hari"
      }
    }
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-peserta-nik',
                'code'         => '3.3.2',
                'title'        => 'Pencarian Peserta by NIK',
                'method'       => 'GET',
                'url'          => '{BASE URL}/{Service Name}/Peserta/nik/{parameter 1}/tglSEP/{parameter 2}',
                'summary'      => 'Pencarian data peserta berdasarkan NIK Kependudukan (KTP).',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'parameter 1', 'in' => 'path', 'desc' => 'NIK KTP (16 digit)', 'example' => '3319022010810007'],
                    ['name' => 'parameter 2', 'in' => 'path', 'desc' => 'Tanggal Pelayanan/SEP — format yyyy-MM-dd', 'example' => '2026-08-19'],
                ],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "OK" },
  "response": {
    "peserta": {
      "cob": { "nmAsuransi": null, "noAsuransi": null, "tglTAT": null, "tglTMT": null },
      "hakKelas": { "keterangan": "KELAS I", "kode": "1" },
      "informasi": { "dinsos": null, "noSKTM": null, "prolanisPRB": null },
      "jenisPeserta": { "keterangan": "PEGAWAI SWASTA", "kode": "13" },
      "mr": { "noMR": null, "noTelepon": null },
      "nama": "TRI M",
      "nik": "3319022010810007",
      "noKartu": "0011336526592",
      "pisa": "1",
      "provUmum": { "kdProvider": "0138U020", "nmProvider": "KPRJ PALA MEDIKA" },
      "sex": "L",
      "statusPeserta": { "keterangan": "AKTIF", "kode": "0" },
      "tglCetakKartu": "2016-02-12",
      "tglLahir": "1981-10-10",
      "tglTAT": "2014-12-31",
      "tglTMT": "2008-10-01",
      "umur": {
        "umurSaatPelayanan": "35 tahun ,1 bulan ,11 hari",
        "umurSekarang": "35 tahun ,2 bulan ,10 hari"
      }
    }
  }
}
JSON,
                'notes'        => [
                    'Struktur response identik dengan §3.3.1 (objek response.peserta lengkap dengan cob, hakKelas, informasi, jenisPeserta, mr, nama, nik, noKartu, pisa, provUmum, sex, statusPeserta, tglCetakKartu, tglLahir, tglTAT, tglTMT, umur).',
                ],
            ],
        ],
    ],
    [
        'id'        => 'monitoring',
        'code'      => '3.4',
        'title'     => 'Monitoring',
        'type'      => 'endpoints',
        'summary'   => 'Monitoring data kunjungan SEP, status klaim INA-CBG, histori pelayanan peserta, dan klaim jaminan Jasa Raharja. Semua service: Method GET, Format JSON.',
        'endpoints' => [
            [
                'id'           => 'vclaim-monitoring-kunjungan',
                'code'         => '3.4.1',
                'title'        => 'Data Kunjungan',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/Monitoring/Kunjungan/Tanggal/{Parameter 1}/JnsPelayanan/{Parameter 2}',
                'summary'      => 'Data Kunjungan SEP berdasarkan tanggal SEP dan jenis pelayanan.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Tanggal SEP, format yyyy-mm-dd', 'example' => '2017-10-01'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Jenis Pelayanan (1. Inap, 2. Jalan)', 'example' => '1'],
                ],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "sep": [
      {
        "diagnosa": "K65.0",
        "jnsPelayanan": "R.Inap",
        "kelasRawat": "2",
        "nama": "HANIF ABDURRAHMAN",
        "noKartu": "0001819122189",
        "noSep": "0301R00110170000004",
        "noRujukan": "0301U01108180200084",
        "poli": null,
        "tglPlgSep": "2017-10-03",
        "tglSep": "2017-10-01"
      },
      {
        "diagnosa": "I50.0",
        "jnsPelayanan": "R.Inap",
        "kelasRawat": "3",
        "nama": "ASRIZAL",
        "noKartu": "0002283324674",
        "noSep": "0301R00110170000005",
        "noRujukan": "0301U01108180200184",
        "poli": null,
        "tglPlgSep": "2017-10-10",
        "tglSep": "2017-10-01"
      }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-monitoring-klaim',
                'code'         => '3.4.2',
                'title'        => 'Data Klaim',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/Monitoring/Klaim/Tanggal/{Parameter 1}/JnsPelayanan/{Parameter 2}/Status/{Parameter 3}',
                'summary'      => 'Monitoring Data Klaim INA-CBG berdasarkan tanggal pulang, jenis pelayanan, dan status verifikasi.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Tanggal Pulang, format yyyy-mm-dd', 'example' => '2017-09-02'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Jenis Pelayanan (1. Inap, 2. Jalan)', 'example' => '2'],
                    ['name' => 'Parameter 3', 'in' => 'path', 'desc' => 'Status Klaim (1. Proses Verifikasi, 2. Pending Verifikasi, 3. Klaim)', 'example' => '1'],
                ],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "klaim": [
      {
        "Inacbg": { "kode": "N-3-15-0", "nama": "DIALYSIS" },
        "biaya": {
          "byPengajuan": "991200",
          "bySetujui": "0",
          "byTarifGruper": "991200",
          "byTarifRS": "1170689",
          "byTopup": "0"
        },
        "kelasRawat": "3",
        "noFPK": "",
        "noSEP": "0301R00109170001280",
        "peserta": { "nama": "NUR", "noKartu": "0033681422715", "noMR": "974956" },
        "poli": "Hemodialisa",
        "status": "Proses Verifikasi",
        "tglPulang": "2017-09-02",
        "tglSep": "2017-09-02"
      },
      {
        "Inacbg": { "kode": "N-3-15-0", "nama": "DIALYSIS" },
        "biaya": {
          "byPengajuan": "991200",
          "bySetujui": "0",
          "byTarifGruper": "991200",
          "byTarifRS": "1015000",
          "byTopup": "0"
        },
        "kelasRawat": "3",
        "noFPK": "",
        "noSEP": "0301R00109170000094",
        "peserta": { "nama": "YUH", "noKartu": "0223416974628", "noMR": "878410" },
        "poli": "Hemodialisa",
        "status": "Proses Verifikasi",
        "tglPulang": "2017-09-02",
        "tglSep": "2017-09-02"
      }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-monitoring-histori',
                'code'         => '3.4.3',
                'title'        => 'Data Histori Pelayanan Peserta',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/monitoring/HistoriPelayanan/NoKartu/{Parameter 1}/tglMulai/{Parameter 2}/tglAkhir/{Parameter 3}',
                'summary'      => 'Histori Pelayanan Per Peserta dalam rentang tanggal tertentu.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'No. Kartu Peserta', 'example' => '0001160271256'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Tgl Mulai Pencarian (yyyy-mm-dd)', 'example' => '2018-07-01'],
                    ['name' => 'Parameter 3', 'in' => 'path', 'desc' => 'Tgl Akhir Pencarian (yyyy-mm-dd)', 'example' => '2018-08-31'],
                ],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "histori": [
      {
        "diagnosa": "A00.1 - Cholera due to Vibrio cholerae 01, biovar eltor",
        "jnsPelayanan": "1",
        "kelasRawat": "Kelas 1",
        "namaPeserta": "STAMI",
        "noKartu": "0001160271256",
        "noSep": "0301R0110818V200084",
        "noRujukan": "0301U01108180200084",
        "poli": "",
        "ppkPelayanan": "RS YOS SUDARSO",
        "tglPlgSep": "2018-07-11",
        "tglSep": "2018-07-09"
      },
      {
        "diagnosa": "A00.1 - Cholera due to Vibrio cholerae 01, biovar eltor",
        "jnsPelayanan": "2",
        "kelasRawat": null,
        "namaPeserta": "STAMI",
        "noKartu": "0001160271256",
        "noSep": "0301R0110818V100085",
        "noRujukan": "0301U01108180201084",
        "poli": "",
        "ppkPelayanan": "RS YOS SUDARSO",
        "tglPlgSep": "2018-08-09",
        "tglSep": "2018-08-09"
      }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-monitoring-jasaraharja',
                'code'         => '3.4.4',
                'title'        => 'Data Klaim Jaminan Jasa Raharja',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/monitoring/JasaRaharja/JnsPelayanan/{Parameter 1}/tglMulai/{Parameter 2}/tglAkhir/{Parameter 3}',
                'summary'      => 'Monitoring Klaim Jaminan Jasa Raharja.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Jenis Pelayanan (1. Rawat Inap, 2. Rawat Jalan)', 'example' => '2'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Tgl Mulai Pencarian (yyyy-mm-dd)', 'example' => '2018-08-01'],
                    ['name' => 'Parameter 3', 'in' => 'path', 'desc' => 'Tgl Akhir Pencarian (yyyy-mm-dd)', 'example' => '2018-08-31'],
                ],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "jaminan": [
      {
        "sep": {
          "noSEP": "0301R0110818V100085",
          "tglSEP": "2018-08-09",
          "tglPlgSEP": "2018-08-09",
          "noMr": "AA-01-11",
          "jnsPelayanan": "2",
          "poli": "INT",
          "diagnosa": "A00.1",
          "peserta": {
            "noKartu": "0001161271256",
            "nama": "JASA RAHARJA",
            "noMR": "AA-01-11"
          }
        },
        "jasaRaharja": {
          "tglKejadian": "2018-08-09",
          "noRegister": "AA-JR-0801",
          "ketStatusDijamin": "Dijamin",
          "ketStatusDikirim": "Sukses",
          "biayaDijamin": "100000",
          "plafon": "20000000",
          "jmlDibayar": "10000",
          "resultsJasaRaharja": "Sukses"
        }
      }
    ]
  }
}
JSON,
            ],
        ],
    ],
    [
        'id'        => 'lpk',
        'code'      => '3.5',
        'title'     => 'LPK — Lembar Pengajuan Klaim',
        'type'      => 'endpoints',
        'summary'   => 'Insert, Update, Delete, dan Pencarian data Lembar Pengajuan Klaim (LPK).',
        'endpoints' => [
            [
                'id'           => 'vclaim-lpk-insert',
                'code'         => '3.5.1',
                'title'        => 'Insert LPK',
                'method'       => 'POST',
                'url'          => '{BASE URL}/{Service Name}/LPK/insert',
                'summary'      => 'Insert LPK (Lembar Pengajuan Klaim).',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'request'      => <<<'JSON'
{
  "request": {
    "t_lpk": {
      "noSep": "0301R0011017V000015",
      "tglMasuk": "2017-10-30",
      "tglKeluar": "2017-10-30",
      "jaminan": "1",
      "poli": { "poli": "INT" },
      "perawatan": {
        "ruangRawat": "1",
        "kelasRawat": "1",
        "spesialistik": "1",
        "caraKeluar": "1",
        "kondisiPulang": "1"
      },
      "diagnosa": [
        { "kode": "N88.0", "level": "1" },
        { "kode": "A00.1", "level": "2" }
      ],
      "procedure": [
        { "kode": "00.82" },
        { "kode": "00.83" }
      ],
      "rencanaTL": {
        "tindakLanjut": "1",
        "dirujukKe": { "kodePPK": "" },
        "kontrolKembali": { "tglKontrol": "2017-11-10", "poli": "" }
      },
      "DPJP": "3",
      "user": "Coba Ws"
    }
  }
}
JSON,
                'request_spec' => <<<'JSON'
{
  "request": {
    "t_lpk": {
      "noSep": "{nomor sep}",
      "tglMasuk": "{tanggal masuk format yyyy-mm-dd}",
      "tglKeluar": "{tanggal keluar format yyyy-mm-dd}",
      "jaminan": "{penjamin -> 1. JKN}",
      "poli": { "poli": "{kode poli -> data di referensi poli}" },
      "perawatan": {
        "ruangRawat": "{ruang rawat -> data di referensi ruang rawat}",
        "kelasRawat": "{kelas rawat -> data di referensi kelas rawat}",
        "spesialistik": "{spesialistik -> data di referensi spesialistik}",
        "caraKeluar": "{cara keluar -> data di referensi cara keluar}",
        "kondisiPulang": "{kondisi pulang -> data di referensi kondisi pulang}"
      },
      "diagnosa": [
        { "kode": "{kode diagnosa -> referensi diagnosa}", "level": "{1.Primer 2.Sekunder}" }
      ],
      "procedure": [
        { "kode": "{kode procedure -> referensi procedure/tindakan}" }
      ],
      "rencanaTL": {
        "tindakLanjut": "{1:Diperbolehkan Pulang, 2:Pemeriksaan Penunjang, 3:Dirujuk Ke, 4:Kontrol Kembali}",
        "dirujukKe": { "kodePPK": "{kode faskes -> referensi faskes}" },
        "kontrolKembali": {
          "tglKontrol": "{tanggal kontrol kembali format: yyyy-mm-dd}",
          "poli": "{kode poli -> referensi poli}"
        }
      },
      "DPJP": "{kode dokter dpjp -> referensi dokter}",
      "user": "{user pemakai}"
    }
  }
}
JSON,
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "OK" },
  "response": "0301R0011017V000015"
}
JSON,
            ],
            [
                'id'           => 'vclaim-lpk-update',
                'code'         => '3.5.2',
                'title'        => 'Update LPK',
                'method'       => 'PUT',
                'url'          => '{BASE URL}/{Service Name}/LPK/update',
                'summary'      => 'Update LPK dengan struktur request identik Insert LPK (§3.5.1).',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'request'      => <<<'JSON'
{
  "request": {
    "t_lpk": {
      "noSep": "0301R0011017V000015",
      "tglMasuk": "2017-10-30",
      "tglKeluar": "2017-10-30",
      "jaminan": "1",
      "poli": { "poli": "INT" },
      "perawatan": {
        "ruangRawat": "1",
        "kelasRawat": "1",
        "spesialistik": "1",
        "caraKeluar": "1",
        "kondisiPulang": "1"
      },
      "diagnosa": [
        { "kode": "N88.0", "level": "1" }
      ],
      "procedure": [
        { "kode": "00.82" }
      ],
      "rencanaTL": {
        "tindakLanjut": "1",
        "dirujukKe": { "kodePPK": "" },
        "kontrolKembali": { "tglKontrol": "2017-11-10", "poli": "" }
      },
      "DPJP": "3",
      "user": "Coba Ws"
    }
  }
}
JSON,
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "OK" },
  "response": "0301R0011017V000015"
}
JSON,
            ],
            [
                'id'           => 'vclaim-lpk-delete',
                'code'         => '3.5.3',
                'title'        => 'Delete LPK',
                'method'       => 'DELETE',
                'url'          => '{BASE URL}/{Service Name}/LPK/delete',
                'summary'      => 'Hapus data LPK berdasarkan nomor SEP.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'request'      => <<<'JSON'
{ "request": { "t_lpk": { "noSep": "0301R0011017V000015" } } }
JSON,
                'request_spec' => <<<'JSON'
{ "request": { "t_lpk": { "noSep": "{nomor sep}" } } }
JSON,
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "OK" },
  "response": "0301R0011017V000015"
}
JSON,
            ],
            [
                'id'           => 'vclaim-lpk-list',
                'code'         => '3.5.4',
                'title'        => 'Data Lembar Pengajuan Klaim',
                'method'       => 'GET',
                'url'          => '{BASE URL}/{Service Name}/LPK/TglMasuk/{Parameter 1}/JnsPelayanan/{Parameter 2}',
                'summary'      => 'Pencarian data LPK berdasarkan Tanggal Masuk dan Jenis Pelayanan.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Tanggal Masuk — format yyyy-MM-dd', 'example' => '2017-10-30'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Jenis Pelayanan (1. Inap, 2. Jalan)', 'example' => '1'],
                ],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "OK" },
  "response": {
    "lpk": {
      "list": [
        {
          "DPJP": { "dokter": { "kode": "3", "nama": "Satro Jadhit, dr" } },
          "diagnosa": {
            "list": [
              { "level": "1", "list": { "kode": "N88.1", "nama": "Old laceration of cervix uteri" } },
              { "level": "2", "list": { "kode": "A00.1", "nama": "Cholera due to Vibrio cholerae 01, biovar eltor" } }
            ]
          },
          "jnsPelayanan": "1",
          "noSep": "0301R0011017V000014",
          "perawatan": {
            "caraKeluar": { "kode": "1", "nama": "Atas Persetujuan Dokter" },
            "kelasRawat": { "kode": "1", "nama": "VVIP" },
            "kondisiPulang": { "kode": "1", "nama": "Sembuh" },
            "ruangRawat": { "kode": "3", "nama": "Ruang Melati I" },
            "spesialistik": { "kode": "1", "nama": "Spesialis Penyakit dalam" }
          },
          "peserta": {
            "kelamin": "L",
            "nama": "123456",
            "noKartu": "0000000001231",
            "noMR": "123456",
            "tglLahir": "2008-02-05"
          },
          "poli": { "eksekutif": "0", "poli": { "kode": "INT" } },
          "procedure": {
            "list": [
              { "list": { "kode": "00.82", "nama": "Revision of knee replacement, femoral component" } },
              { "list": { "kode": "00.83", "nama": "Revision of knee replacement, patellar component" } }
            ]
          },
          "rencanaTL": null,
          "tglKeluar": "2017-10-30",
          "tglMasuk": "2017-10-30"
        }
      ]
    }
  }
}
JSON,
            ],
        ],
    ],
    [
        'id'        => 'prb',
        'code'      => '3.6',
        'title'     => 'PRB — Pembuatan Rujuk Balik',
        'type'      => 'endpoints',
        'summary'   => 'Insert, Update, Hapus, Pencarian Data PRB (Surat Rujuk Balik / SRB), serta Rekap Potensi PRB.',
        'endpoints' => [
            [
                'id'           => 'vclaim-prb-insert',
                'code'         => '3.6.1',
                'title'        => 'Insert PRB',
                'method'       => 'POST',
                'url'          => '{BASE URL}/{Service Name}/PRB/insert',
                'summary'      => 'Insert Rujuk Balik (Program Rujuk Balik / SRB).',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'request'      => <<<'JSON'
{
  "request": {
    "t_prb": {
      "noSep": "1101R0070118V999006",
      "noKartu": "0009999979951",
      "alamat": "Jln. Medan Merdekah",
      "email": "email@gmail.com",
      "programPRB": "09",
      "kodeDPJP": "27590",
      "keterangan": "Kecapekan kerja",
      "saran": "Pasien harus olahraga bersama setiap minggu dan cuti, edukasi agar jangan disuruh kerja terus, lama lama stress.",
      "user": "1234567",
      "obat": [
        { "kdObat": "00196120124", "signa1": "1", "signa2": "1", "jmlObat": "11" },
        { "kdObat": "00011220018", "signa1": "1", "signa2": "1", "jmlObat": "10" }
      ]
    }
  }
}
JSON,
                'request_spec' => <<<'JSON'
{
  "request": {
    "t_prb": {
      "noSep": "{no sep rawat jalan}",
      "noKartu": "{nomor kartu peserta}",
      "alamat": "{alamat lengkap peserta}",
      "email": "{alamat email}",
      "programPRB": "{kode program PRB --> lihat referensi}",
      "kodeDPJP": "{kode DPJP --> lihat referensi}",
      "keterangan": "{keterangan}",
      "saran": "{saran dokter pemberi rujuk balik}",
      "user": "{user harus diisi numeric}",
      "obat": [
        { "kdObat": "{kode obat generik --> lihat referensi obat generik}", "signa1": "{signa 1}", "signa2": "{signa 2}", "jmlObat": "{jumlah obat}" }
      ]
    }
  }
}
JSON,
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "DPJP": { "kode": "27510", "nama": "Suwito, dr. Sp.PD" },
    "keterangan": "Capek Kerja",
    "noSRB": "94111924",
    "obat": {
      "list": [
        { "jmlObat": "1", "nmObat": "Vitamin B1 (Thiamin HCl) tab 50 mg", "signa": "1 x 1" },
        { "jmlObat": "1", "nmObat": "Analog Insulin Mix Acting Inj 100 UI/ml", "signa": "1 x 1" }
      ]
    },
    "peserta": {
      "alamat": "Jl. Medan Merdekah",
      "asalFaskes": { "kode": "01691101", "nama": "Klinik KALIGANGSAS" },
      "email": "email@gmail.com",
      "kelamin": "P",
      "nama": "SITI JUBAEDAH",
      "noKartu": "000999979951",
      "noTelepon": "081234567890",
      "tglLahir": "1945-09-06"
    },
    "programPRB": "Systemic Lupus Erythematosus",
    "saran": "Pasien harus cuti setiap minggu, edukasi agar jangan disuruh kerja terus, lama lama stress..",
    "tglSRB": "2018-01-08"
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-prb-update',
                'code'         => '3.6.2',
                'title'        => 'Update PRB',
                'method'       => 'PUT',
                'url'          => '{BASE URL}/{Service Name}/PRB/Update',
                'summary'      => 'Update data Surat Rujuk Balik (SRB).',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'request'      => <<<'JSON'
{
  "request": {
    "t_prb": {
      "noSrb": "9118924",
      "noSep": "0301R0011117V000008",
      "alamat": "jl. Merdekah",
      "email": "emailkudisadap@gmail.com",
      "kodeDPJP": "271190",
      "keterangan": "Capek Kerja",
      "saran": "Pasien harus Cuti, Kecapekan Kerja dan Kerja.",
      "user": "123456",
      "obat": [
        { "kdObat": "00196999124", "signa1": "3", "signa2": "1", "jmlObat": "5" },
        { "kdObat": "00011999918", "signa1": "3", "signa2": "1", "jmlObat": "10" }
      ]
    }
  }
}
JSON,
                'request_spec' => <<<'JSON'
{
  "request": {
    "t_prb": {
      "noSrb": "{Nomor Surat Rujuk Balik (SRB)}",
      "noSep": "{nomor sep}",
      "alamat": "{alamat lengkap pasien}",
      "email": "{alamat email pasien}",
      "kodeDPJP": "{kode dokter DPJP --> lihat referensi}",
      "keterangan": "{keterangan pasien}",
      "saran": "{saran dari dokter DPJP}",
      "user": "{user entri harus diisi numerik}",
      "obat": [
        { "kdObat": "{kode obat generik --> lihat referensi}", "signa1": "{signa 1}", "signa2": "{signa 2}", "jmlObat": "{jumlah obat}" }
      ]
    }
  }
}
JSON,
                'response'     => <<<'JSON'
{ "metaData": { "code": "200", "message": "OK" }, "response": "9111924" }
JSON,
            ],
            [
                'id'           => 'vclaim-prb-delete',
                'code'         => '3.6.3',
                'title'        => 'Hapus PRB',
                'method'       => 'DELETE',
                'url'          => '{BASE URL}/{Service Name}/PRB/Delete',
                'summary'      => 'Hapus Data PRB berdasarkan nomor SRB dan nomor SEP.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'request'      => <<<'JSON'
{
  "request": {
    "t_prb": {
      "noSrb": "91141924",
      "noSep": "0301R0011117V000008",
      "user": "123456"
    }
  }
}
JSON,
                'request_spec' => <<<'JSON'
{
  "request": {
    "t_prb": {
      "noSrb": "{no Surat Rujuk Balik (SRB)}",
      "noSep": "{nomor SEP}",
      "user": "{user entri harus diisi numerik}"
    }
  }
}
JSON,
                'response'     => <<<'JSON'
{ "metaData": { "code": "200", "message": "OK" }, "response": "941111924" }
JSON,
            ],
            [
                'id'           => 'vclaim-prb-by-srb',
                'code'         => '3.6.4',
                'group_label'  => 'Pencarian Data PRB',
                'title'        => 'Pencarian PRB by Nomor SRB',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/prb/{Parameter 1}/nosep/{Parameter 2}',
                'summary'      => 'Pencarian data PRB (Rujuk Balik) berdasarkan Nomor SRB dan Nomor SEP.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'No. SRB Peserta', 'example' => '9419118'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'No. SEP', 'example' => '1101R0070118V999996'],
                ],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "prb": {
      "DPJP": { "kode": "275190", "nama": "Marwoto, dr. Sp.PD" },
      "noSEP": "1101R0070118V999996",
      "noSRB": "9419118",
      "obat": {
        "obat": [
          { "jmlObat": "5", "kdObat": "00019990017", "nmObat": "Analog Insulin Long Acting inj 100 UI/ml", "signa1": "3", "signa2": "1" },
          { "jmlObat": "10", "kdObat": "00078990062", "nmObat": "Human Insulin Long Acting penfill 3 ml", "signa1": "3", "signa2": "1" }
        ]
      },
      "peserta": {
        "alamat": "Jl. Merdekah",
        "asalFaskes": { "kode": "016999901", "nama": "Klinik KALI ADEM" },
        "email": "emailkudisadap@gmail.com",
        "kelamin": "P",
        "nama": "SITI RONALDO",
        "noKartu": "0054679979951",
        "noTelepon": "089101999101",
        "tglLahir": "1949-09-06"
      },
      "programPRB": { "kode": "01 ", "nama": "Diabetes Mellitus" },
      "keterangan": "Kecapekan Kerja",
      "saran": "Pasien Harus Cuti, Kebanyakan Kerja",
      "tglSRB": "2018-01-08"
    }
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-prb-by-tanggal',
                'code'         => '3.6.5',
                'title'        => 'Pencarian PRB by Tanggal SRB',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/prb/tglMulai/{Parameter 1}/tglAkhir/{Parameter 2}',
                'summary'      => 'Pencarian data PRB (Rujuk Balik) berdasarkan rentang Tanggal SRB.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Tgl. Mulai (yyyy-mm-dd)', 'example' => '2018-01-01'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Tgl. Akhir (yyyy-mm-dd)', 'example' => '2018-01-31'],
                ],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "OK" },
  "response": {
    "prb": {
      "list": [
        {
          "DPJP": { "kode": "2759111", "nama": "Marwoto, dr. Sp.PD" },
          "noSEP": "1101R0070118V110086",
          "noSRB": "9419118",
          "peserta": {
            "alamat": "Jl. Merdekah",
            "email": "emailkudisadap@gmail.com",
            "nama": "SITI RONALD",
            "noKartu": "0011079979951",
            "noTelepon": "081728191919191"
          },
          "programPRB": { "kode": "01 ", "nama": "Diabetes Mellitus" },
          "keterangan": "Alergi Cuti",
          "saran": "Pasien Wajib Berlibur, Jangan Disuruh Kerja",
          "tglSRB": "2018-01-08"
        }
      ]
    }
  }
}
JSON,
                'notes'        => [
                    'Catatan katalog Trust Mark mencantumkan pola URL /prb/tglMulai{Parameter 1}/tglAkhir{Parameter 2} — pastikan menguji slash pemisah di lingkungan development sesuai versi API.',
                ],
            ],
            [
                'id'           => 'vclaim-prb-potensi',
                'code'         => '3.6.6',
                'group_label'  => 'Rekap Data Peserta Potensi PRB',
                'title'        => 'Rekap Potensi PRB',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/prbpotensi/tahun/{parameter 1}/bulan/{parameter 2}',
                'summary'      => 'Menyediakan data rekap klaim yang diajukan oleh Rumah Sakit (RS), di mana dalam klaim tersebut terdapat peserta dengan flagging Potensi PRB.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['New', 'Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'parameter 1', 'in' => 'path', 'desc' => 'Tahun (4 digit)', 'example' => '2025'],
                    ['name' => 'parameter 2', 'in' => 'path', 'desc' => 'Bulan (1-12 / 01-12)', 'example' => '01'],
                ],
                'response'     => <<<'JSON'
{
  "response": {
    "list": [
      {
        "NamaPeserta": "UJI COBA",
        "NomorKartu": "0001731124168",
        "NOSEP": "0112R0270125V002761",
        "TanggalPelayanan": "07/01/2025",
        "DiagnosaPotensiPRB": "E11 - Non-insulin-dependent diabetes mellitus",
        "KategoriPenyakitPRB": "Diabetes Mellitus"
      }
    ]
  },
  "metaData": { "code": "200", "message": "OK" }
}
JSON,
            ],
        ],
    ],
    [
        'id'        => 'referensi',
        'code'      => '3.7',
        'title'     => 'Referensi',
        'type'      => 'endpoints',
        'summary'   => '16 endpoint data referensi master VClaim (ICD-10, Poli, Faskes, Dokter DPJP, Wilayah, PRB, serta referensi LPK). Seluruh service: Method GET, Format JSON, Content-Type: application/json; charset=utf-8.',
        'endpoints' => [
            [
                'id'           => 'vclaim-ref-diagnosa',
                'code'         => '3.7.1',
                'title'        => 'Diagnosa',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/referensi/diagnosa/{parameter}',
                'summary'      => 'Pencarian data diagnosa (ICD-10).',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [['name' => 'parameter', 'in' => 'path', 'desc' => 'Kode atau Nama Diagnosa', 'example' => 'A04']],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "diagnosa": [
      { "kode": "A04", "nama": "A04 - Other bacterial intestinal infections" }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-ref-poli',
                'code'         => '3.7.2',
                'title'        => 'Poli',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/referensi/poli/{Parameter}',
                'summary'      => 'Pencarian data poli berdasarkan kode atau nama poli.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [['name' => 'Parameter', 'in' => 'path', 'desc' => 'Kode atau Nama Poli', 'example' => 'INT']],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "poli": [
      { "kode": "ICU", "nama": "Intensive Care Unit" },
      { "kode": "INT", "nama": "Poli Penyakit Dalam" },
      { "kode": "IVP", "nama": "Intravena Pydografi" }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-ref-faskes',
                'code'         => '3.7.3',
                'title'        => 'Fasilitas Kesehatan',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/referensi/faskes/{Parameter 1}/{Parameter 2}',
                'summary'      => 'Pencarian data fasilitas kesehatan (Faskes 1 / Faskes 2 RS).',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Nama atau kode faskes', 'example' => 'simeulue'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Jenis Faskes (1. Faskes 1, 2. Faskes 2/RS)', 'example' => '1'],
                ],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "faskes": [
      { "kode": "00161001", "nama": "PUSKESMAS SANGIRAN - KAB. SIMEULUE" },
      { "kode": "00161002", "nama": "PUSKESMAS SIMEULUE - KAB. SIMEULUE" }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-ref-dpjp',
                'code'         => '3.7.4',
                'title'        => 'Dokter DPJP',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/referensi/dokter/pelayanan/{Parameter 1}/tglPelayanan/{Parameter 2}/Spesialis/{Parameter 3}',
                'summary'      => 'Pencarian data dokter DPJP untuk pengisian DPJP Layan.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Jenis Pelayanan (1. Rawat Inap, 2. Rawat Jalan)', 'example' => '2'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Tgl. Pelayanan/SEP (yyyy-mm-dd)', 'example' => '2026-08-19'],
                    ['name' => 'Parameter 3', 'in' => 'path', 'desc' => 'Kode Spesialis/Subspesialis', 'example' => 'INT'],
                ],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "list": [
      { "kode": "31486", "nama": "Satro Jadhit, dr" },
      { "kode": "31492", "nama": "Satroni Lawa, dr" }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-ref-propinsi',
                'code'         => '3.7.5',
                'title'        => 'Propinsi',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/referensi/propinsi',
                'summary'      => 'Pencarian data propinsi di Indonesia.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "list": [
      { "kode": "16", "nama": "Bali" },
      { "kode": "17", "nama": "Banten" }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-ref-kabupaten',
                'code'         => '3.7.6',
                'title'        => 'Kabupaten',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/referensi/kabupaten/propinsi/{parameter 1}',
                'summary'      => 'Pencarian data kabupaten berdasarkan kode propinsi.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [['name' => 'parameter 1', 'in' => 'path', 'desc' => 'Kode Propinsi', 'example' => '16']],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "list": [
      { "kode": "0227", "nama": "KAB. BADUNG" },
      { "kode": "0230", "nama": "KAB. BANGLI" }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-ref-kecamatan',
                'code'         => '3.7.7',
                'title'        => 'Kecamatan',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/referensi/kecamatan/kabupaten/{parameter 1}',
                'summary'      => 'Pencarian data kecamatan berdasarkan kode kabupaten.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [['name' => 'parameter 1', 'in' => 'path', 'desc' => 'Kode Kabupaten', 'example' => '0227']],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "list": [
      { "kode": "3139", "nama": "KUTA" },
      { "kode": "3135", "nama": "KUTA UTARA" }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-ref-diagnosaprb',
                'code'         => '3.7.8',
                'title'        => 'Diagnosa Program PRB',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/referensi/diagnosaprb',
                'summary'      => 'Pencarian data 9 diagnosa penyakit Program Rujuk Balik (PRB).',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'tables'       => [
                    [
                        'title'   => 'Daftar Kode Diagnosa Program PRB',
                        'columns' => ['Kode', 'Nama'],
                        'rows'    => [
                            ['01', 'Diabetes Mellitus'],
                            ['02', 'Hypertensi'],
                            ['03', 'Asthma'],
                            ['04', 'Penyakit Jantung'],
                            ['05', 'PPOK (Penyakit Paru Obstruktif Kronik)'],
                            ['06', 'Schizophrenia'],
                            ['07', 'Stroke'],
                            ['08', 'Epilepsi'],
                            ['09', 'Systemic Lupus Erythematosus'],
                        ],
                    ],
                ],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "list": [
      { "kode": "01", "nama": "Diabetes Mellitus" },
      { "kode": "02", "nama": "Hypertensi" },
      { "kode": "03", "nama": "Asthma" }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-ref-obatprb',
                'code'         => '3.7.9',
                'title'        => 'Obat Generik Program PRB',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/referensi/obatprb/{Parameter 1}',
                'summary'      => 'Pencarian data obat generik Program PRB.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Nama obat generik', 'example' => 'insulin']],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "list": [
      { "kode": "00019100017", "nama": "Analog Insulin Long Acting inj 100 UI/ml" },
      { "kode": "00012300016", "nama": "Analog Insulin Mix Acting inj 100 UI/ml" }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-ref-procedure',
                'code'         => '3.7.10',
                'group_label'  => 'Referensi Khusus LPK',
                'title'        => 'Procedure / Tindakan (Hanya untuk LPK)',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/referensi/procedure/{Parameter}',
                'summary'      => 'Pencarian data procedure/tindakan ICD-9-CM (khusus LPK).',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'params'       => [['name' => 'Parameter', 'in' => 'path', 'desc' => 'Nama atau kode procedure', 'example' => '21.05']],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "procedure": [
      { "kode": "21.05", "nama": "21.05 - Control of epistaxis by (transantral) ligation of the maxillary artery" },
      { "kode": "382.2", "nama": "382.2 - Chronic atticoantral suppurative otitis media" }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-ref-kelasrawat',
                'code'         => '3.7.11',
                'title'        => 'Kelas Rawat (Hanya untuk LPK)',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/referensi/kelasrawat',
                'summary'      => 'Daftar kode kelas rawat khusus LPK.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'tables'       => [
                    [
                        'title'   => 'Kode Kelas Rawat',
                        'columns' => ['Kode', 'Nama'],
                        'rows'    => [['1', 'VVIP'], ['2', 'VIP'], ['3', 'Kelas 1'], ['4', 'Kelas 2'], ['5', 'Kelas 3']],
                    ],
                ],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "list": [
      { "kode": "1", "nama": "VVIP" },
      { "kode": "2", "nama": "VIP" },
      { "kode": "3", "nama": "Kelas 1" },
      { "kode": "4", "nama": "Kelas 2" },
      { "kode": "5", "nama": "Kelas 3" }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-ref-dokter-lpk',
                'code'         => '3.7.12',
                'title'        => 'Dokter (Hanya untuk LPK)',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/referensi/dokter/{Parameter}',
                'summary'      => 'Pencarian dokter dalam faskes sesuai consid (hanya untuk LPK).',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'params'       => [['name' => 'Parameter', 'in' => 'path', 'desc' => 'Nama dokter/DPJP', 'example' => 'satro']],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "list": [
      { "kode": "3", "nama": "Satro Jadhit, dr" },
      { "kode": "2", "nama": "Satroni Lawa, dr" }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-ref-spesialistik',
                'code'         => '3.7.13',
                'title'        => 'Spesialistik (Hanya untuk LPK)',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/referensi/spesialistik',
                'summary'      => 'Referensi kode spesialistik (khusus LPK).',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "list": [
      { "kode": "11", "nama": "Spesialis Anestesiologi dan Reanimasi" },
      { "kode": "27", "nama": "Spesialis Forensik" },
      { "kode": "28", "nama": "Spesialis Onkologi" }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-ref-ruangrawat',
                'code'         => '3.7.14',
                'title'        => 'Ruang Rawat (Hanya untuk LPK)',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/referensi/ruangrawat',
                'summary'      => 'Referensi kode ruang rawat (khusus LPK).',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'tables'       => [
                    [
                        'title'   => 'Kode Ruang Rawat',
                        'columns' => ['Kode', 'Nama'],
                        'rows'    => [['3', 'Ruang Melati I'], ['4', 'Ruang Melati II'], ['5', 'Ruang Kamboja I'], ['6', 'Ruang Kamboja II'], ['9', 'Ruang Bougenvile']],
                    ],
                ],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "list": [
      { "kode": "3", "nama": "Ruang Melati I" },
      { "kode": "4", "nama": "Ruang Melati II" },
      { "kode": "5", "nama": "Ruang Kamboja I" }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-ref-carakeluar',
                'code'         => '3.7.15',
                'title'        => 'Cara Keluar (Hanya untuk LPK)',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/referensi/carakeluar',
                'summary'      => 'Referensi cara keluar pasien (khusus LPK).',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'tables'       => [
                    [
                        'title'   => 'Kode Cara Keluar',
                        'columns' => ['Kode', 'Nama'],
                        'rows'    => [['1', 'Atas Persetujuan Dokter'], ['2', 'Dirujuk'], ['3', 'Atas Permintaan Sendiri'], ['4', 'Meninggal'], ['5', 'Lain-Lain']],
                    ],
                ],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "list": [
      { "kode": "1", "nama": "Atas Persetujuan Dokter" },
      { "kode": "2", "nama": "Dirujuk" },
      { "kode": "3", "nama": "Atas Permintaan Sendiri" },
      { "kode": "4", "nama": "Meninggal" },
      { "kode": "5", "nama": "Lain-Lain" }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-ref-pascapulang',
                'code'         => '3.7.16',
                'title'        => 'Pasca Pulang (Hanya untuk LPK)',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/referensi/pascapulang',
                'summary'      => 'Referensi kondisi pasca pulang (khusus LPK).',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'tables'       => [
                    [
                        'title'   => 'Kode Pasca Pulang',
                        'columns' => ['Kode', 'Nama'],
                        'rows'    => [['1', 'Sembuh'], ['2', 'Dirujuk'], ['3', 'Pulang Paksa'], ['4', 'Meninggal'], ['5', 'Lain-Lain']],
                    ],
                ],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "list": [
      { "kode": "1", "nama": "Sembuh" },
      { "kode": "2", "nama": "Dirujuk" },
      { "kode": "3", "nama": "Pulang Paksa" },
      { "kode": "4", "nama": "Meninggal" },
      { "kode": "5", "nama": "Lain-Lain" }
    ]
  }
}
JSON,
            ],
        ],
    ],
];
