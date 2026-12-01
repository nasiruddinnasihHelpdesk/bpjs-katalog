<?php
declare(strict_types=1);

return [
    'id'          => 'apotek',
    'section_num' => '5',
    'name'        => 'Apotek',
    'tagline'     => 'Web Service Apotek Online: DPHO, Obat Racikan/Non-Racikan, Resep, SEP, Klaim & Rekap PRB.',
    'icon'        => 'pill',
    'accent'      => '#10B981',
    'base_url'    => 'https://apijkn-dev.bpjs-kesehatan.go.id/apotek-rest-dev',
    'auth_type'   => 'hmac',
    'auth_label'  => 'HMAC-SHA256 + user_key',
    'pages'       => [
        [
            'id'        => 'referensi',
            'code'      => '5.1',
            'title'     => 'Referensi',
            'type'      => 'endpoints',
            'summary'   => '6 endpoint referensi master Apotek Online: DPHO, Poli, Faskes, Setting Apotek, Spesialistik, dan Obat.',
            'endpoints' => [
                [
                    'id'           => 'apotek-ref-dpho',
                    'code'         => '5.1.1',
                    'title'        => 'DPHO',
                    'method'       => 'GET',
                    'url'          => '{Base URL}/{Service Name}/referensi/dpho',
                    'summary'      => 'Daftar Obat DPHO (Daftar Plafon Harga Obat) lengkap dengan flag PRB, kronis, kemo, harga, dan stok.',
                    'content_type' => 'application/json; charset=utf-8',
                    'format'       => 'JSON',
                    'badges'       => ['Perlu Dekripsi'],
                    'response'     => <<<'JSON'
{
  "response": {
    "list": [
      {
        "kodeobat": "11250805294",
        "namaobat": "Levotiroksin 150 SK tab 150 mcg",
        "prb": "False", "kronis": "True", "kemo": "False",
        "harga": "1550", "restriksi": "Null",
        "generik": "Levotiroksin", "aktif": null,
        "sedia": "150", "stok": "100"
      },
      {
        "kodeobat": "11250805295",
        "namaobat": "Okskarbazepin 300 SK tab 300 mg",
        "prb": "True", "kronis": "True", "kemo": "False",
        "harga": "5028", "restriksi": "Null",
        "generik": "Okskarbazepin", "aktif": null,
        "sedia": "300", "stok": null
      }
    ]
  },
  "metaData": { "code": "200", "message": "OK" }
}
JSON,
                ],
                [
                    'id'           => 'apotek-ref-poli',
                    'code'         => '5.1.2',
                    'title'        => 'Poli',
                    'method'       => 'GET',
                    'url'          => '{Base URL}/{Service Name}/referensi/poli/{Parameter}',
                    'summary'      => 'Daftar Poli berdasarkan kode atau nama poli.',
                    'content_type' => 'application/json; charset=utf-8',
                    'format'       => 'JSON',
                    'params'       => [['name' => 'Parameter', 'in' => 'path', 'desc' => 'Kode atau Nama Poli', 'example' => 'INT']],
                    'response'     => <<<'JSON'
{
  "response": {
    "poli": [
      { "kode": "ICU", "nama": "Intensive Care Unit" },
      { "kode": "INT", "nama": "Poli Penyakit Dalam" },
      { "kode": "IVP", "nama": "Intravena Pydografi" }
    ]
  },
  "metaData": { "code": "200", "message": "OK" }
}
JSON,
                ],
                [
                    'id'           => 'apotek-ref-faskes',
                    'code'         => '5.1.3',
                    'title'        => 'Fasilitas Kesehatan',
                    'method'       => 'GET',
                    'url'          => '{Base URL}/{Service Name}/referensi/ppk/{Parameter 1}/{Parameter 2}',
                    'summary'      => 'Pencarian data fasilitas kesehatan (Faskes 1 / Faskes 2 RS).',
                    'content_type' => 'application/json; charset=utf-8',
                    'format'       => 'JSON',
                    'params'       => [
                        ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Jenis Faskes (1. Faskes 1, 2. Faskes 2/RS)', 'example' => '1'],
                        ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Nama faskes', 'example' => 'simeulue'],
                    ],
                    'response'     => <<<'JSON'
{
  "response": {
    "faskes": [
      { "kode": "00161001", "nama": "PUSKESMAS SANGIRAN - KAB. SIMEULUE" },
      { "kode": "00161002", "nama": "PUSKESMAS SIMEULUE - KAB. SIMEULUE" }
    ]
  },
  "metaData": { "code": "200", "message": "OK" }
}
JSON,
                ],
                [
                    'id'           => 'apotek-ref-setting',
                    'code'         => '5.1.4',
                    'title'        => 'Setting Apotek',
                    'method'       => 'GET',
                    'url'          => '{Base URL}/{Service Name}/referensi/settingppk/read/{Parameter}',
                    'summary'      => 'Pencarian Setting Apotek berdasarkan kode apotek.',
                    'content_type' => 'application/json; charset=utf-8',
                    'format'       => 'JSON',
                    'params'       => [['name' => 'Parameter', 'in' => 'path', 'desc' => 'Kode Apotek', 'example' => '0112A017']],
                    'response'     => <<<'JSON'
{
  "response": {
    "kode": "0112A017",
    "namaapoteker": "masapo",
    "namakepala": "maskep",
    "jabatankepala": "Kepala Apotek",
    "nipkepala": "34567",
    "siup": "1112233",
    "alamat": "Jl. Kebayoran Lama No. 34 K",
    "kota": "jakarta selatan",
    "namaverifikator": "masver",
    "nppverifikator": "12345",
    "namapetugasapotek": "maspet",
    "nippetugasapotek": "23456",
    "checkstock": "False"
  },
  "metaData": { "code": "200", "message": "OK" }
}
JSON,
                ],
                [
                    'id'           => 'apotek-ref-spesialistik',
                    'code'         => '5.1.5',
                    'title'        => 'Spesialistik',
                    'method'       => 'GET',
                    'url'          => '{Base URL}/{Service Name}/referensi/spesialistik',
                    'summary'      => 'Pencarian data spesialistik.',
                    'content_type' => 'application/json; charset=utf-8',
                    'format'       => 'JSON',
                    'response'     => <<<'JSON'
{
  "response": {
    "list": [
      { "kode": "11", "nama": "Spesialis Anestesiologi dan Reanimasi" },
      { "kode": "27", "nama": "Spesialis Forensik" },
      { "kode": "28", "nama": "Spesialis Onkologi" }
    ]
  },
  "metaData": { "code": "200", "message": "OK" }
}
JSON,
                ],
                [
                    'id'           => 'apotek-ref-obat',
                    'code'         => '5.1.6',
                    'title'        => 'Obat',
                    'method'       => 'GET',
                    'url'          => '{Base URL}/{Service Name}/referensi/obat/{Parameter 1}/{Parameter 2}/{Parameter 3}',
                    'summary'      => 'Pencarian obat berdasarkan jenis obat, tanggal resep, dan kata kunci filter.',
                    'content_type' => 'application/json; charset=utf-8',
                    'format'       => 'JSON',
                    'params'       => [
                        ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Kode Jenis Obat', 'example' => '1'],
                        ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Tgl Resep (yyyy-MM-dd)', 'example' => '2021-08-05'],
                        ['name' => 'Parameter 3', 'in' => 'path', 'desc' => 'Filter Pencarian', 'example' => 'amlodipin'],
                    ],
                    'response'     => <<<'JSON'
{
  "response": {
    "list": [
      { "kode": "13210404174", "nama": "Amlodipin 5 Temp tab 5 mg", "harga": "75" },
      { "kode": "13210404294", "nama": "Amlodipin 10 Temp tab 10 mg", "harga": "99" }
    ]
  },
  "metaData": { "code": "200", "message": "OK" }
}
JSON,
                ],
            ],
        ],
        [
            'id'        => 'obat',
            'code'      => '5.2',
            'title'     => 'Obat — Penyimpanan & Stok',
            'type'      => 'endpoints',
            'summary'   => 'Penyimpanan obat Non Racikan, Obat Racikan, dan pembaruan stok obat dari sistem apotek.',
            'endpoints' => [
                [
                    'id'           => 'apotek-obat-nonracikan',
                    'code'         => '5.2.1',
                    'title'        => 'Non Racikan',
                    'method'       => 'POST',
                    'url'          => '{Base URL}/{Service Name}/obatnonracikan/v3/insert',
                    'summary'      => 'Simpan Obat Non Racikan ke dalam resep Apotek Online.',
                    'content_type' => 'Application/x-www-form-urlencoded',
                    'format'       => 'JSON',
                    'request'      => <<<'JSON'
{
  "NOSJP": "0112A01704190000001",
  "NORESEP": "01236",
  "KDOBT": "123456",
  "NMOBAT": "IVAN",
  "SIGNA1OBT": 1,
  "SIGNA2OBT": 1,
  "JMLOBT": 1,
  "JHO": 1,
  "CatKhsObt": "TES"
}
JSON,
                    'response'     => <<<'JSON'
{ "response": null, "metaData": { "code": 200, "message": "Ok" } }
JSON,
                ],
                [
                    'id'           => 'apotek-obat-racikan',
                    'code'         => '5.2.2',
                    'title'        => 'Racikan',
                    'method'       => 'POST',
                    'url'          => '{Base URL}/{Service Name}/obatracikan/v3/insert',
                    'summary'      => 'Simpan Obat Racikan ke dalam resep Apotek Online.',
                    'content_type' => 'Application/x-www-form-urlencoded',
                    'format'       => 'JSON',
                    'request'      => <<<'JSON'
{
  "NOSJP": "0112A01704190000001",
  "NORESEP": "01236",
  "JNSROBT": "R.01",
  "KDOBT": "012131",
  "NMOBAT": "OBAT SOA 1",
  "SIGNA1OBT": 1,
  "SIGNA2OBT": 1,
  "PERMINTAAN": 1,
  "JMLOBT": 1,
  "JHO": 1,
  "CatKhsObt": "RACIKAN 1"
}
JSON,
                    'response'     => <<<'JSON'
{ "response": null, "metaData": { "code": 200, "message": "Ok" } }
JSON,
                ],
                [
                    'id'           => 'apotek-obat-updatestok',
                    'code'         => '5.2.3',
                    'title'        => 'Update Stok Obat',
                    'method'       => 'POST',
                    'url'          => '{Base URL}/{Service Name}/UpdateStokObat/updatestok',
                    'summary'      => 'Menerima data stok obat dari sistem informasi apotek ke aplikasi Apotek Online.',
                    'content_type' => 'Application/x-www-form-urlencoded',
                    'format'       => 'JSON',
                    'badges'       => ['New'],
                    'request'      => <<<'JSON'
{ "KDOBAT": "11250805294", "STOK": 100 }
JSON,
                    'response'     => <<<'JSON'
{
  "response": null,
  "metaData": { "code": "200", "message": "Stok obat berhasil diperbarui" }
}
JSON,
                ],
            ],
        ],
        [
            'id'        => 'pelayanan-obat',
            'code'      => '5.3',
            'title'     => 'Pelayanan Obat',
            'type'      => 'endpoints',
            'summary'   => 'Hapus, daftar, dan riwayat pelayanan obat peserta pada Apotek Online.',
            'endpoints' => [
                [
                    'id'           => 'apotek-pelayanan-hapus',
                    'code'         => '5.3.1',
                    'title'        => 'Hapus Pelayanan Obat',
                    'method'       => 'DELETE',
                    'url'          => '{Base URL}/{Service Name}/pelayanan/obat/hapus/',
                    'summary'      => 'Menghapus item pelayanan obat dari resep apotek.',
                    'content_type' => 'Application/x-www-form-urlencoded',
                    'format'       => 'JSON',
                    'request'      => <<<'JSON'
{
  "nosepapotek": "1801A00104190000001",
  "noresep": "12345",
  "kodeobat": "25180404057",
  "tipeobat": "N"
}
JSON,
                    'response'     => <<<'JSON'
{ "response": "Data berhasil dihapus.", "metaData": { "code": "200", "message": "Ok" } }
JSON,
                ],
                [
                    'id'           => 'apotek-pelayanan-daftar',
                    'code'         => '5.3.2',
                    'title'        => 'Daftar Pelayanan Obat',
                    'method'       => 'GET',
                    'url'          => '{Base URL}/{Service Name}/obat/daftar/{Parameter 1}',
                    'summary'      => 'Daftar Pelayanan Obat berdasarkan Nomor Kunjungan/SEP.',
                    'content_type' => 'application/json; charset=utf-8',
                    'format'       => 'JSON',
                    'params'       => [['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Nomor Kunjungan/SEP', 'example' => '1801A00104190000001']],
                    'response'     => <<<'JSON'
{
  "response": {
    "detailsep": {
      "noSepApotek": "1801A00104190000001",
      "noSepAsal": "1801R0010419V000001",
      "noresep": "12345",
      "nokartu": "0000000000044",
      "nmpst": "AGUSMA",
      "kdjnsobat": "1",
      "nmjnsobat": "Obat PRB",
      "tglpelayanan": "2019-04-04",
      "listobat": {
        "kodeobat": "25180404057",
        "namaobat": "Amlodipin 10 Plab tab 10 mg",
        "tipeobat": "N",
        "signa1": "1.00", "signa2": "1.00",
        "hari": "23.00", "permintaan": null,
        "jumlah": "23.00", "harga": "2797"
      }
    },
    "metaData": { "code": "200", "message": "Ok" }
  }
}
JSON,
                ],
                [
                    'id'           => 'apotek-pelayanan-riwayat',
                    'code'         => '5.3.3',
                    'title'        => 'Riwayat Pelayanan Obat',
                    'method'       => 'GET',
                    'url'          => '{Base URL}/{Service Name}/riwayatobat/{parameter 1}/{parameter 2}/{parameter 3}',
                    'summary'      => 'Riwayat pelayanan obat peserta dalam rentang tanggal.',
                    'content_type' => 'application/json; charset=utf-8',
                    'format'       => 'JSON',
                    'params'       => [
                        ['name' => 'parameter 1', 'in' => 'path', 'desc' => 'Tgl Awal (yyyy-MM-dd)', 'example' => '2018-09-01'],
                        ['name' => 'parameter 2', 'in' => 'path', 'desc' => 'Tgl Akhir (yyyy-MM-dd)', 'example' => '2018-09-30'],
                        ['name' => 'parameter 3', 'in' => 'path', 'desc' => 'No Kartu Peserta', 'example' => '0000000000044'],
                    ],
                    'response'     => <<<'JSON'
{
  "response": {
    "list": {
      "nokartu": "0000000000044",
      "namapeserta": "AGUSMA",
      "tgllhr": "1973-11-03",
      "history": [
        {
          "nosjp": "1101A00309180000002",
          "tglpelayanan": "2018-09-13",
          "noresep": "00001",
          "kodeobat": "12180400002",
          "namaobat": "Akarbose 50 Dexa tab 50 mg",
          "jmlobat": "46.00"
        },
        {
          "nosjp": "1101A00309180000003",
          "tglpelayanan": "2018-09-16",
          "noresep": "00002",
          "kodeobat": "12180401313",
          "namaobat": "Triheksilfenidil 2 Mers tab 2 mg",
          "jmlobat": "60.00"
        }
      ]
    }
  },
  "metaData": { "code": "200", "message": "Ok" }
}
JSON,
                ],
            ],
        ],
        [
            'id'        => 'resep',
            'code'      => '5.4',
            'title'     => 'Resep',
            'type'      => 'endpoints',
            'summary'   => 'Simpan Resep (SJP Resep v3), Hapus Resep, dan Daftar Resep Apotek Online.',
            'endpoints' => [
                [
                    'id'           => 'apotek-resep-simpan',
                    'code'         => '5.4.1',
                    'title'        => 'Simpan Resep',
                    'method'       => 'POST',
                    'url'          => '{Base URL}/{Service Name}/sjpresep/v3/insert',
                    'summary'      => 'Menyimpan resep baru pada Apotek Online (PRB, Kronis, Kemoterapi).',
                    'content_type' => 'Application/x-www-form-urlencoded',
                    'format'       => 'JSON',
                    'request'      => <<<'JSON'
{
  "TGLSJP": "2021-08-05 18:13:11",
  "REFASALSJP": "1202R0010318V000092",
  "POLIRSP": "IPD",
  "KDJNSOBAT": "3",
  "NORESEP": "12346",
  "IDUSERSJP": "USR-01",
  "TGLRSP": "2021-08-05 00:00:00",
  "TGLPELRSP": "2021-08-05 00:00:00",
  "KdDokter": "0",
  "iterasi": "0"
}
JSON,
                    'response'     => <<<'JSON'
{
  "response": {
    "noSep_Kunjungan": "1202R0010318V000092",
    "noKartu": "0000648450639",
    "nama": "SITI NAFISAH",
    "faskesAsal": "1202A002",
    "noApotik": "1202A00208210000001",
    "noResep": "12346",
    "tglResep": "2021-08-05",
    "kdJnsObat": "3",
    "byTagRsp": "0",
    "byVerRsp": "0",
    "tglEntry": "2021-08-05"
  },
  "metaData": {
    "code": "200",
    "message": "BERHASIL SIMPAN RESEP DENGAN NOSJP: 1202A00208210000001 No SEP RS sudah dilakukan iterasi sebanyak 1"
  }
}
JSON,
                    'notes'        => [
                        'KDJNSOBAT: 1. Obat PRB, 2. Obat Kronis Blm Stabil, 3. Obat Kemoterapi.',
                        'iterasi: 0. Non Iterasi, 1. Iterasi.',
                    ],
                ],
                [
                    'id'           => 'apotek-resep-hapus',
                    'code'         => '5.4.2',
                    'title'        => 'Hapus Resep',
                    'method'       => 'DELETE',
                    'url'          => '{Base URL}/{Service Name}/hapusresep',
                    'summary'      => 'Menghapus resep dari Apotek Online.',
                    'content_type' => 'Application/x-www-form-urlencoded',
                    'format'       => 'JSON',
                    'request'      => <<<'JSON'
{
  "nosjp": "1202A00201210000032",
  "refasalsjp": "1202R0010121V000325",
  "noresep": "0SI44"
}
JSON,
                    'response'     => <<<'JSON'
{ "metaData": { "code": "200", "message": "OK" }, "response": null }
JSON,
                ],
                [
                    'id'           => 'apotek-resep-daftar',
                    'code'         => '5.4.3',
                    'title'        => 'Daftar Resep',
                    'method'       => 'POST',
                    'url'          => '{Base URL}/{Service Name}/daftarresep',
                    'summary'      => 'Menampilkan daftar resep apotek dalam rentang tanggal.',
                    'content_type' => 'Application/x-www-form-urlencoded',
                    'format'       => 'JSON',
                    'request'      => <<<'JSON'
{
  "kdppk": "0112A017",
  "KdJnsObat": "0",
  "JnsTgl": "TGLPELSJP",
  "TglMulai": "2019-03-01 08:49:45",
  "TglAkhir": "2019-03-31 06:18:33"
}
JSON,
                    'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Ok." },
  "response": {
    "resep": {
      "NORESEP": "01236",
      "NOAPOTIK": "0112A01704190000001",
      "NOSEP_KUNJUNGAN": "0112R0340418V004961",
      "NOKARTU": "0002338679259",
      "NAMA": "SITI SULASTRI",
      "TGLENTRY": "2019-04-02 11:13:33.000+07:00",
      "TGLRESEP": "2019-03-19 00:00:00.000+07:00",
      "TGLPELRSP": "2019-03-26 00:00:00.000+07:00",
      "BYTAGRSP": "0.00",
      "BYVERRSP": "0.00",
      "KDJNSOBAT": "2",
      "FASKESASAL": "0112R034"
    }
  }
}
JSON,
                    'notes'        => ['JnsTgl format: TGLPELSJP atau TGLRSP.'],
                ],
            ],
        ],
        [
            'id'        => 'sep',
            'code'      => '5.5',
            'title'     => 'SEP',
            'type'      => 'endpoints',
            'summary'   => 'Pencarian data SEP / Kunjungan RS pada layanan Apotek Online.',
            'endpoints' => [
                [
                    'id'           => 'apotek-sep-cari',
                    'code'         => '5.5.1',
                    'title'        => 'Cari No Kunjungan / SEP',
                    'method'       => 'GET',
                    'url'          => '{Base URL}/{Service Name}/sep/{Parameter 1}',
                    'summary'      => 'Data No Kunjungan/SEP (19 digit) untuk validasi resep.',
                    'content_type' => 'application/json; charset=utf-8',
                    'format'       => 'JSON',
                    'params'       => [['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Nomor Kunjungan/SEP (19 digit)', 'example' => '1202R0010318V000092']],
                    'response'     => <<<'JSON'
{
  "response": {
    "noSep": "1202R0010318V000092",
    "faskesasalresep": "1202R001",
    "nmfaskesasalresep": "RSUP DR. SARDJITO",
    "nokartu": "0000648450639",
    "namapeserta": "SITI NAFISAH",
    "jnskelamin": "P",
    "tgllhr": "1990-10-01",
    "pisat": "4",
    "kdjenispeserta": "21",
    "nmjenispeserta": "PBI (APBN)",
    "kodebu": "00000021",
    "namabu": "PBI (APBN)",
    "tglsep": "2021-08-01",
    "tglplgsep": "2021-08-01",
    "jnspelayanan": "RJTL",
    "nmdiag": "Supervision of normal first pregnancy",
    "poli": "OBGYN",
    "flagprb": "0",
    "namaprb": "",
    "kodedokter": "",
    "namadokter": null
  },
  "metaData": { "code": "200", "message": "OK" }
}
JSON,
                ],
            ],
        ],
        [
            'id'        => 'monitoring',
            'code'      => '5.6',
            'title'     => 'Monitoring',
            'type'      => 'endpoints',
            'summary'   => 'Monitoring rekapitulasi klaim Apotek Online.',
            'endpoints' => [
                [
                    'id'           => 'apotek-monitoring-klaim',
                    'code'         => '5.6.1',
                    'title'        => 'Data Klaim',
                    'method'       => 'GET',
                    'url'          => '{Base URL}/{Service Name}/monitoring/klaim/{parameter 1}/{parameter 2}/{parameter 3}/{parameter 4}',
                    'summary'      => 'Monitoring Data Klaim Apotek berdasarkan bulan, tahun, jenis obat, dan status verifikasi.',
                    'content_type' => 'application/json; charset=utf-8',
                    'format'       => 'JSON',
                    'params'       => [
                        ['name' => 'parameter 1', 'in' => 'path', 'desc' => 'Bulan', 'example' => '4'],
                        ['name' => 'parameter 2', 'in' => 'path', 'desc' => 'Tahun', 'example' => '2019'],
                        ['name' => 'parameter 3', 'in' => 'path', 'desc' => 'Jenis Obat (0. Semua, 1. Obat PRB, 2. Obat Kronis Blm Stabil, 3. Obat Kemoterapi)', 'example' => '3'],
                        ['name' => 'parameter 4', 'in' => 'path', 'desc' => 'Status (1. Belum diverifikasi, 2. Sudah Verifikasi)', 'example' => '1'],
                    ],
                    'response'     => <<<'JSON'
{
  "response": {
    "rekap": {
      "jumlahdata": "2",
      "totalbiayapengajuan": "35646930",
      "totalbiayasetuju": "0",
      "listsep": [
        {
          "nosepapotek": "1801A00104190000002",
          "nosepaasal": "1801R0010419V000001",
          "nokartu": "0000000000044",
          "namapeserta": "AGUSMA",
          "noresep": "00001",
          "jnsobat": "Obat Kemoterapi",
          "tglpelayanan": "2019-04-04",
          "biayapengajuan": "35646930",
          "biayasetuju": "0"
        },
        {
          "nosepapotek": "1801A00104190000003",
          "nosepaasal": "1801R0010419V000001",
          "nokartu": "0000000000044",
          "namapeserta": "AGUSMA",
          "noresep": "00002",
          "jnsobat": "Obat Kemoterapi",
          "tglpelayanan": "2019-04-04",
          "biayapengajuan": "0",
          "biayasetuju": "0"
        }
      ]
    },
    "metaData": { "code": "200", "message": "Ok" }
  }
}
JSON,
                ],
            ],
        ],
        [
            'id'        => 'prb',
            'code'      => '5.7',
            'title'     => 'PRB — Rekap Peserta PRB',
            'type'      => 'endpoints',
            'summary'   => 'Rekapitulasi peserta PRB baru yang dirujuk balik oleh Rumah Sakit.',
            'endpoints' => [
                [
                    'id'           => 'apotek-prb-rekappeserta',
                    'code'         => '5.7.1',
                    'title'        => 'Rekap Peserta PRB',
                    'method'       => 'GET',
                    'url'          => '{BASE URL}/{Service Name}/Prb/rekappeserta/tahun/{parameter 1}/bulan/{parameter 2}',
                    'summary'      => 'Menyediakan data rekap peserta PRB yang baru dilakukan PRB oleh RS.',
                    'content_type' => 'application/json; charset=utf-8',
                    'format'       => 'JSON',
                    'badges'       => ['New'],
                    'params'       => [
                        ['name' => 'parameter 1', 'in' => 'path', 'desc' => 'Tahun (4 digit)', 'example' => '2025'],
                        ['name' => 'parameter 2', 'in' => 'path', 'desc' => 'Bulan (01-12)', 'example' => '02'],
                    ],
                    'response'     => <<<'JSON'
{
  "response": {
    "list": [
      {
        "No": 1,
        "NamaPeserta": "ZA*****",
        "NomorKaPst": "0002078775922",
        "Alamat": ", KELURAHAN, KECAMATAN, KABUPATEN",
        "TglSRB": "07/02/2025 00:00:00",
        "Diagnosa": "K30",
        "Obat": "Analog Insulin Long Acting inj 100 UI/ml, flexpen 3 ml",
        "DPJP": "Tenaga Medis 11230",
        "AsalFaskes": "RSU SERENAPITA"
      },
      {
        "No": 3,
        "NamaPeserta": "MUHAMMAD AKBAR",
        "NomorKaPst": "0002043779758",
        "Alamat": "PERUM. GRAHA METRO SERANG BLOK C2 NO.11",
        "TglSRB": "11/02/2025 00:00:00",
        "Diagnosa": "I12",
        "Obat": "Amiodaron tab 200 mg",
        "DPJP": "Tenaga Medis 216825",
        "AsalFaskes": "RS MITRA JAMBI"
      }
    ]
  },
  "metaData": { "code": "200", "message": "OK" }
}
JSON,
                    'notes'        => ['Field per item: No, NamaPeserta, NomorKaPst, Alamat, TglSRB, Diagnosa, Obat, DPJP, AsalFaskes.'],
                ],
            ],
        ],
    ],
];
