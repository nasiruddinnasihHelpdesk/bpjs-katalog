<?php
declare(strict_types=1);

$shared = require __DIR__ . '/shared_snippets.php';

return [
    [
        'id'      => 'create-signature',
        'code'    => '6.1',
        'title'   => 'Create Signature (PCare)',
        'type'    => 'guide',
        'summary' => 'Autentikasi PCare FKTP: X-cons-id, X-timestamp, X-signature (HMAC-SHA256), X-authorization (Base64 Basic), dan user_key.',
        'tables'  => [
            [
                'title'   => 'Header HTTP Wajib PCare',
                'columns' => ['#', 'Nama Header', 'Nilai (contoh)', 'Keterangan'],
                'rows'    => [
                    ['1', 'X-cons-id', '743627386', 'Consumer ID dari BPJS Kesehatan'],
                    ['2', 'X-timestamp', '234234234', 'Generated unix-based timestamp (UTC)'],
                    ['3', 'X-signature', 'DogC5UiQurNcigrBdQ3QN5oYvXeUF5E82I/LHUcI9v0=', 'Generated signature dengan pola HMAC-SHA256'],
                    ['4', 'X-authorization', 'MDkwMzA0MDI6UXdlcnR5MSE6MDk1', 'Generated signature dengan pola Base64 Basic'],
                    ['5', 'user_key', 'd795b04f4a72d74fae727be9da0xxxxx', 'user_key untuk akses webservice'],
                ],
            ],
        ],
        'blocks'  => [
            [
                'kind'  => 'formula',
                'title' => 'Formula X-authorization (Base64 Basic)',
                'body'  => "X-authorization = Base64( username : password : kdAplikasi )\nContoh kdAplikasi PCare = 095\nHeader dikirim sebagai: X-authorization: Basic MDkwMzA0MDI6UXdlcnR5MSE6MDk1",
            ],
        ],
        'code_tabs' => $shared['signature_code_tabs'],
        'tool_cta'  => 'signature',
        'endpoints' => [],
    ],
    [
        'id'      => 'decrypt',
        'code'    => '6.2',
        'title'   => 'Decrypt (PCare)',
        'type'    => 'guide',
        'summary' => 'Dekripsi AES-256-CBC (SHA-256) dan dekompresi LZ-String untuk response PCare FKTP (identik dengan §3.2).',
        'blocks'  => [
            [
                'kind'  => 'formula',
                'title' => 'Proses Decrypt Response PCare',
                'body'  => "Key Enkripsi : consid + conspwd + timestamp request (concatenate string)\nLangkah 1    : Dekripsi AES-256-CBC – SHA256\nLangkah 2    : Dekompresi LZ-String (decompressFromEncodedURIComponent)",
            ],
        ],
        'code_tabs' => $shared['decrypt_code_tabs'],
        'tool_cta'  => 'decrypt',
        'endpoints' => [],
    ],
    [
        'id'        => 'pendaftaran',
        'code'      => '6.3',
        'title'     => 'Pendaftaran',
        'type'      => 'endpoints',
        'summary'   => 'Get, Add, dan Delete pendaftaran kunjungan peserta pada FKTP (PCare).',
        'endpoints' => [
            [
                'id'           => 'pcare-pendaftaran-nourut',
                'code'         => '6.3.1',
                'title'        => 'Get Pendaftaran by Nomor Urut',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/pendaftaran/noUrut/{Parameter 1}/tglDaftar/{Parameter 2}',
                'summary'      => 'Get Data Pendaftaran by Nomor Urut dan Tanggal Daftar.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Nomor Urut Pendaftaran', 'example' => 'A1'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Tanggal Pendaftaran (dd-mm-yyyy)', 'example' => '13-08-2015'],
                ],
                'response'     => <<<'JSON'
{
  "response": {
    "noUrut": "A1",
    "tgldaftar": "13-08-2015",
    "providerPelayanan": { "kdProvider": "1301U007", "nmProvider": "MAULIDA JUNIAR, dr" },
    "peserta": {
      "noKartu": "0000029247423",
      "nama": "ANDIKA TRI UTARI",
      "hubunganKeluarga": "Peserta",
      "sex": "P",
      "tglLahir": "01-11-1992",
      "tglMulaiAktif": "12-09-2002",
      "tglAkhirBerlaku": "31-12-2050",
      "kdProviderPst": { "kdProvider": "0611U006", "nmProvider": "dr. HESTI WIDYANINGSIH" },
      "kdProviderGigi": { "kdProvider": "0091G002", "nmProvider": "drg. SRIWIDIASTUTI" },
      "jnsKelas": { "kode": "2", "nama": "KELAS II" },
      "jnsPeserta": { "kode": "13", "nama": "PEGAWAI SWASTA" },
      "golDarah": "4", "noHP": "", "noKTP": "1674010000",
      "aktif": true, "ketAktif": "AKTIF",
      "asuransi": { "kdAsuransi": "05", "nmAsuransi": "PT ASURANSI SINAR MAS", "noAsuransi": "056M000045274004792a" }
    },
    "poli": { "kdPoli": "001", "nmPoli": "Umum" },
    "keluhan": "", "status": "Sudah dilayani",
    "sistole": 0, "diastole": 0, "beratBadan": 0, "tinggiBadan": 0, "respRate": 0, "heartRate": 0,
    "tkp": { "kdTkp": "10", "nmTkp": "RJTP" }
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
            [
                'id'           => 'pcare-pendaftaran-provider',
                'code'         => '6.3.2',
                'title'        => 'Get Pendaftaran Provider',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/pendaftaran/tglDaftar/{Parameter 1}/{Parameter 2}/{Parameter 3}',
                'summary'      => 'Get daftar pendaftaran pada provider per tanggal daftar dengan paging.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Tanggal Pendaftaran (dd-mm-yyyy)', 'example' => '15-05-2018'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Row data awal yang akan ditampilkan', 'example' => '0'],
                    ['name' => 'Parameter 3', 'in' => 'path', 'desc' => 'Limit jumlah data yang akan ditampilkan', 'example' => '10'],
                ],
                'response'     => <<<'JSON'
{
  "response": {
    "count": 1,
    "list": [
      {
        "noUrut": "A1",
        "tgldaftar": "15-05-2018",
        "providerPelayanan": null,
        "peserta": { "noKartu": "0000043678034", "nama": "FERRY APRIADI", "sex": "L", "tglLahir": "05-04-1965", "aktif": false },
        "poli": { "kdPoli": "001", "nmPoli": "Umum", "poliSakit": true },
        "keluhan": "", "kunjSakit": true, "status": "Baru",
        "sistole": 0, "diastole": 0, "beratBadan": 0, "tinggiBadan": 0, "respRate": 0, "heartRate": 0,
        "tkp": { "kdTkp": "10", "nmTkp": "RJTP" }
      }
    ]
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
            [
                'id'           => 'pcare-pendaftaran-add',
                'code'         => '6.3.3',
                'title'        => 'Add Pendaftaran',
                'method'       => 'POST',
                'url'          => '{Base URL}/{Service Name}/pendaftaran',
                'summary'      => 'Menambahkan data pendaftaran peserta di FKTP.',
                'content_type' => 'text/plain',
                'format'       => 'JSON',
                'tables'       => [
                    [
                        'title'   => 'Referensi TKP (kdTkp)',
                        'columns' => ['kdTkp', 'nmTkp'],
                        'rows'    => [['10', 'RJTP'], ['20', 'RITP'], ['50', 'Promotif']],
                    ],
                ],
                'request'      => <<<'JSON'
{
  "kdProviderPeserta": "0114A026",
  "tglDaftar": "12-08-2015",
  "noKartu": "0001113569638",
  "kdPoli": "001",
  "keluhan": null,
  "kunjSakit": true,
  "sistole": 0,
  "diastole": 0,
  "beratBadan": 0,
  "tinggiBadan": 0,
  "respRate": 0,
  "lingkarPerut": 0,
  "heartRate": 0,
  "rujukBalik": 0,
  "kdTkp": "10"
}
JSON,
                'response'     => <<<'JSON'
{
  "response": { "field": "noUrut", "message": "A1" },
  "metaData": { "message": "CREATED", "code": 201 }
}
JSON,
            ],
            [
                'id'           => 'pcare-pendaftaran-delete',
                'code'         => '6.3.4',
                'title'        => 'Delete Pendaftaran',
                'method'       => 'DELETE',
                'url'          => '{Base URL}/{Service Name}/pendaftaran/peserta/{Parameter 1}/tglDaftar/{Parameter 2}/noUrut/{Parameter 3}/kdPoli/{Parameter 4}',
                'summary'      => 'Menghapus data pendaftaran peserta.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Nomor Kartu Peserta', 'example' => '0001113569638'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Tanggal Pendaftaran (dd-mm-yyyy)', 'example' => '12-08-2015'],
                    ['name' => 'Parameter 3', 'in' => 'path', 'desc' => 'Nomor Urut Pendaftaran', 'example' => 'A1'],
                    ['name' => 'Parameter 4', 'in' => 'path', 'desc' => 'Kode Poli', 'example' => '001'],
                ],
                'response'     => <<<'JSON'
{ "response": "", "metaData": { "message": "OK", "code": 200 } }
JSON,
            ],
        ],
    ],
    [
        'id'      => 'kunjungan',
        'code'    => '6.4',
        'title'   => 'Kunjungan',
        'type'    => 'endpoints',
        'summary' => 'Get Rujukan, Riwayat Kunjungan, Add/Edit/Delete Kunjungan PCare beserta Referensi TACC (Time, Age, Complication, Comorbidity).',
        'tables'  => [
            [
                'title'   => 'Referensi TACC (Ref_TACC) — dipakai pada Add/Edit Kunjungan',
                'columns' => ['kdTacc', 'nmTacc', 'alasanTacc'],
                'rows'    => [
                    ['-1', 'Tanpa TACC', '(kosong)'],
                    ['1', 'Time', '< 3 Hari, >= 3 - 7 Hari, >= 7 Hari'],
                    ['2', 'Age', '< 1 Bulan, >= 1 Bulan s/d < 12 Bulan, >= 1 Tahun s/d < 5 Tahun, >= 5 Tahun s/d < 12 Tahun, >= 12 Tahun s/d < 55 Tahun, >= 55 Tahun'],
                    ['3', 'Complication', 'Format: kdDiagnosa + " - " + NamaDiagnosa (cth: A09 - Diarrhoea and gastroenteritis of presumed infectious origin)'],
                    ['4', 'Comorbidity', '< 3 Hari, >= 3 - 7 Hari, >= 7 Hari'],
                ],
            ],
        ],
        'endpoints' => [
            [
                'id'           => 'pcare-kunjungan-rujukan',
                'code'         => '6.4.1',
                'title'        => 'Get Rujukan',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/kunjungan/rujukan/{Parameter 1}',
                'summary'      => 'Get Data Rujukan dari nomor kunjungan PCare.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Nomor Kunjungan', 'example' => '0114U1630316Y000003']],
                'response'     => <<<'JSON'
{
  "response": {
    "noRujukan": "0114U1630316Y000003",
    "ppk": {
      "kdPPK": "0114U163", "nmPPK": "Klinik Cempaka Putih (JST)", "alamat": null,
      "kc": {
        "kdKC": "0901", "nmKC": "JAKARTA PUSAT",
        "dati": { "kdProp": null, "kdDati": "0114", "nmDati": "KOTA JAKARTA PUSAT" },
        "kdKR": { "kdKR": "04", "nmKR": "REGIONAL IV - JAKARTA" }
      }
    },
    "tglKunjungan": "31-07-2016",
    "poli": { "kdPoli": "UGD", "nmPoli": "Unit Gawat Darurat" },
    "nokaPst": "0001149957551", "nmPst": "HANY TJOA", "tglLahir": "16-06-1970",
    "pisa": "1", "ketPisa": "Peserta", "sex": "L",
    "diag1": { "kdDiag": "A01.1", "nmDiag": "Paratyphoid fever A" },
    "diag2": null, "diag3": null, "catatan": "",
    "dokter": { "kdDokter": "019", "nmDokter": "dr henny" },
    "tacc": { "nmTacc": null, "alasanTacc": null },
    "infoDenda": "Anda memasuki masa denda 45 hari jika melakukan rawat inap di FKRTL mulai tanggal : 01-08-2016 sampai tanggal : 15-09-2016"
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
            [
                'id'           => 'pcare-kunjungan-riwayat',
                'code'         => '6.4.2',
                'title'        => 'Get Riwayat Kunjungan',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/kunjungan/peserta/{Parameter 1}',
                'summary'      => 'Get Data Riwayat Kunjungan berdasarkan nomor kartu peserta.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Nomor kartu peserta', 'example' => '0000029247423']],
                'response'     => <<<'JSON'
{
  "response": {
    "count": 1,
    "list": [
      {
        "noKunjungan": "0114A0260815Y000003",
        "tglKunjungan": "25-08-2015",
        "providerPelayanan": { "kdProvider": "0114A026", "nmProvider": "IF RS THAMRIN" },
        "peserta": { "noKartu": "0000029247423", "hubunganKeluarga": "Peserta" },
        "poli": { "kdPoli": "002", "nmPoli": "Gigi", "poliSakit": true },
        "progProlanis": { "kdProgram": "", "nmProgram": "" },
        "keluhan": "keluhan",
        "diagnosa1": { "kdDiag": "K296", "nmDiag": "Other gastritis", "nonSpesialis": false },
        "kesadaran": { "kdSadar": "01", "nmSadar": "Compos mentis" },
        "catatan": "catatan", "rujukBalik": 0,
        "providerRujukLanjut": { "kdProvider": "00010003", "nmProvider": "POLIKLINIK POLRES LANGSA" },
        "dokter": { "kdDokter": "002", "nmDokter": "Asmaul Husna" },
        "statusPulang": { "kdStatusPulang": "4", "nmStatusPulang": "Rujuk Lanjut" },
        "tkp": { "kdTkp": "10", "nmTkp": "RJTP" },
        "poliRujukLanjut": { "kdPoli": "TAK", "nmPoli": "TAK", "poliSakit": true },
        "tglPulang": "25-08-2015"
      }
    ]
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
            [
                'id'           => 'pcare-kunjungan-add',
                'code'         => '6.4.3',
                'title'        => 'Add Kunjungan',
                'method'       => 'POST',
                'url'          => '{Base URL}/{Service Name}/kunjungan',
                'summary'      => 'Add Data Kunjungan PCare (mendukung Rujukan Khusus Hemodialisa, Rujukan Spesialis, anamnesa, alergi, prognosa, terapi, BMHP, suhu).',
                'content_type' => 'text/plain',
                'format'       => 'JSON',
                'badges'       => ['Update'],
                'request'      => [
                    [
                        'label' => 'Rujukan HEMODIALISA',
                        'json'  => <<<'JSON'
{
  "noKunjungan": null,
  "noKartu": "0000043678034",
  "tglDaftar": "13-08-2018",
  "kdPoli": null,
  "keluhan": "keluhan",
  "kdSadar": "01",
  "sistole": 0, "diastole": 0,
  "beratBadan": 0, "tinggiBadan": 0,
  "respRate": 0, "heartRate": 0,
  "lingkarPerut": 36,
  "kdStatusPulang": "4",
  "tglPulang": "19-05-2016",
  "kdDokter": "73229",
  "kdDiag1": "A01.0", "kdDiag2": null, "kdDiag3": null,
  "kdPoliRujukInternal": null,
  "rujukLanjut": {
    "tglEstRujuk": "02-10-2018",
    "kdppk": "0116R028",
    "subSpesialis": null,
    "khusus": {
      "kdKhusus": "HDL",
      "kdSubSpesialis": null,
      "catatan": "peserta sudah biasa hemodialisa"
    }
  },
  "kdTacc": 0, "alasanTacc": null,
  "anamnesa": "test anamnesa",
  "alergiMakan": "00", "alergiUdara": "00", "alergiObat": "00",
  "kdPrognosa": "01",
  "terapiObat": "test terapi obat",
  "terapiNonObat": "test terapi nonobat",
  "bmhp": "bmhp",
  "suhu": "36,4"
}
JSON,
                    ],
                    [
                        'label' => 'Rujukan Spesialis',
                        'json'  => <<<'JSON'
{
  "noKunjungan": null,
  "noKartu": "0000000114759",
  "tglDaftar": "26-03-2022",
  "kdPoli": "002",
  "keluhan": "keluhan",
  "kdSadar": "04",
  "sistole": 80, "diastole": 80,
  "beratBadan": 50, "tinggiBadan": 170,
  "respRate": 80, "heartRate": 80,
  "lingkarPerut": 36,
  "kdStatusPulang": "4",
  "tglPulang": "27-03-2022",
  "kdDokter": "179007",
  "kdDiag1": "O82", "kdDiag2": null, "kdDiag3": null,
  "kdPoliRujukInternal": null,
  "rujukLanjut": {
    "kdppk": "0112R016",
    "tglEstRujuk": "27-03-2022",
    "subSpesialis": { "kdSubSpesialis1": "16", "kdSarana": null },
    "khusus": null
  },
  "kdTacc": -1, "alasanTacc": null,
  "anamnesa": "test anamnesa",
  "alergiMakan": "00", "alergiUdara": "00", "alergiObat": "00",
  "kdPrognosa": "01",
  "terapiObat": "test terapi obat",
  "terapiNonObat": "test terapi nonobat",
  "bmhp": "bmhp",
  "suhu": "36,4"
}
JSON,
                    ],
                ],
                'response'     => <<<'JSON'
{
  "response": { "field": "noKunjungan", "message": "0114U1630316Y000001" },
  "metaData": { "message": "CREATED", "code": 201 }
}
JSON,
            ],
            [
                'id'           => 'pcare-kunjungan-edit',
                'code'         => '6.4.4',
                'title'        => 'Edit Kunjungan',
                'method'       => 'PUT',
                'url'          => '{Base URL}/{Service Name}/kunjungan',
                'summary'      => 'Edit Data Kunjungan PCare yang sudah tersimpan.',
                'content_type' => 'text/plain',
                'format'       => 'JSON',
                'badges'       => ['Update'],
                'request'      => <<<'JSON'
{
  "noKunjungan": "011200210322Y000012",
  "noKartu": "0000000114759",
  "keluhan": "keluhan",
  "kdSadar": "03",
  "sistole": 90, "diastole": 90,
  "beratBadan": 50, "tinggiBadan": 170,
  "respRate": 90, "heartRate": 90,
  "lingkarPerut": 36,
  "kdStatusPulang": "4",
  "tglPulang": "27-03-2022",
  "kdDokter": "179007",
  "kdDiag1": "B54", "kdDiag2": null, "kdDiag3": null,
  "kdPoliRujukInternal": null,
  "rujukLanjut": {
    "tglEstRujuk": "27-03-2022",
    "kdppk": "0112R016",
    "subSpesialis": null,
    "khusus": { "kdKhusus": "HDL", "kdSubSpesialis": null, "catatan": "peserta sudah biasa hemodialisa" }
  },
  "kdTacc": 1, "alasanTacc": "< 3 Hari",
  "anamnesa": "test anamnesa",
  "alergiMakan": "00", "alergiUdara": "00", "alergiObat": "00",
  "kdPrognosa": "01",
  "terapiObat": "test terapi obat",
  "terapiNonObat": "test terapi nonobat",
  "bmhp": "bmhp",
  "suhu": "36,4"
}
JSON,
                'response'     => <<<'JSON'
{ "response": null, "metaData": { "message": "OK", "code": 200 } }
JSON,
            ],
            [
                'id'           => 'pcare-kunjungan-delete',
                'code'         => '6.4.5',
                'title'        => 'Delete Kunjungan',
                'method'       => 'DELETE',
                'url'          => '{Base URL}/{Service Name}/kunjungan/{Parameter 1}',
                'summary'      => 'Delete Data Kunjungan berdasarkan Nomor Kunjungan.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'params'       => [['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Nomor Kunjungan', 'example' => '011200210322Y000012']],
                'response'     => <<<'JSON'
{ "response": null, "metaData": { "message": "OK", "code": 200 } }
JSON,
            ],
        ],
    ],
    [
        'id'        => 'peserta',
        'code'      => '6.5',
        'title'     => 'Peserta',
        'type'      => 'endpoints',
        'summary'   => 'Pencarian data kepesertaan JKN melalui PCare berdasarkan Nomor Kartu atau Jenis Kartu (nik / noka).',
        'endpoints' => [
            [
                'id'           => 'pcare-peserta-get',
                'code'         => '6.5.1',
                'title'        => 'Get Peserta',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/peserta/{Parameter 1}',
                'summary'      => 'Get Data Peserta berdasarkan Nomor Kartu BPJS.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Nomor Kartu Peserta', 'example' => '0000039043765']],
                'response'     => <<<'JSON'
{
  "response": {
    "noKartu": "0000039043765",
    "nama": "SUSIAMINI IMAM SOERADI",
    "hubunganKeluarga": "Peserta",
    "sex": "P",
    "tglLahir": "25-10-1939",
    "tglMulaiAktif": "12-11-2014",
    "tglAkhirBerlaku": "01-01-2050",
    "kdProviderPst": { "kdProvider": "0114U163", "nmProvider": "Klinik Cempaka Putih" },
    "kdProviderGigi": { "kdProvider": null, "nmProvider": null },
    "jnsKelas": { "nama": "KELAS I", "kode": "1" },
    "jnsPeserta": { "nama": "PENERIMA PENSIUN PNS", "kode": "15" },
    "golDarah": "0", "noHP": "", "noKTP": "",
    "pstProl": "HT", "pstPrb": "HT",
    "aktif": true, "ketAktif": "AKTIF",
    "asuransi": { "kdAsuransi": null, "nmAsuransi": null, "noAsuransi": null, "cob": false },
    "tunggakan": 0
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
            [
                'id'           => 'pcare-peserta-jenis',
                'code'         => '6.5.2',
                'title'        => 'Get Peserta by Jenis Kartu',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/peserta/{Parameter 1}/{Parameter 2}',
                'summary'      => 'Get Data Peserta berdasarkan jenis identitas (nik / noka).',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Jenis Kartu — nik atau noka', 'example' => 'nik'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Nomor NIK atau kartu peserta sesuai Parameter 1', 'example' => '3174016909650001'],
                ],
                'response'     => <<<'JSON'
{
  "response": {
    "noKartu": "0001261832477",
    "nama": "TRI ARNI",
    "hubunganKeluarga": "Istri",
    "sex": "P",
    "tglLahir": "29-09-1965",
    "tglMulaiAktif": "09-01-2014",
    "tglAkhirBerlaku": "31-12-2050",
    "kdProviderPst": { "kdProvider": "09020107", "nmProvider": "KEL. MANGGARAI SELATAN" },
    "jnsKelas": { "kode": "3", "nama": "KELAS III" },
    "jnsPeserta": { "kode": "22", "nama": "PBI (APBD)" },
    "golDarah": "0", "noHP": "083876592594", "noKTP": "3174016909650001",
    "aktif": true, "ketAktif": "AKTIF",
    "tunggakan": 0
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
        ],
    ],
    [
        'id'        => 'obat',
        'code'      => '6.6',
        'title'     => 'Obat',
        'type'      => 'endpoints',
        'summary'   => 'Get DPHO, Stok DPHO per Apotek Tujuan, Get/Add/Delete Obat Kunjungan PCare.',
        'endpoints' => [
            [
                'id'           => 'pcare-obat-dpho',
                'code'         => '6.6.1',
                'title'        => 'Get DPHO',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/obat/dpho/{Parameter 1}/{Parameter 2}/{Parameter 3}',
                'summary'      => 'Get Data Obat DPHO dengan pencarian kode/nama dan paging.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Kode atau nama DPHO', 'example' => 'canderin'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Row data awal', 'example' => '0'],
                    ['name' => 'Parameter 3', 'in' => 'path', 'desc' => 'Limit jumlah data', 'example' => '10'],
                ],
                'response'     => <<<'JSON'
{
  "response": {
    "count": 100,
    "list": [
      { "kdObat": "130199999", "nmObat": "Kapsul Kosong Kapsul Apt kaps", "sedia": 1 },
      { "kdObat": "130103595", "nmObat": "Canderin 16 mg Dexa tab", "sedia": 16 },
      { "kdObat": "130103594", "nmObat": "Quinin 25 %, 2 ml Kifa amp", "sedia": 1 }
    ]
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
            [
                'id'           => 'pcare-obat-dpho-kdppk',
                'code'         => '6.6.2',
                'title'        => 'Get DPHO by KDPPK',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/dpho/kdppk/{parameter1}/{parameter2}/{parameter3}/{parameter4}',
                'summary'      => 'Melihat stok obat berdasarkan apotek tujuan yang dipilih.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['New', 'Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'parameter1', 'in' => 'path', 'desc' => 'Kode PPK Apotek Tujuan', 'example' => '0112A017'],
                    ['name' => 'parameter2', 'in' => 'path', 'desc' => 'Nama Obat', 'example' => 'akarbose'],
                    ['name' => 'parameter3', 'in' => 'path', 'desc' => 'Row data awal', 'example' => '0'],
                    ['name' => 'parameter4', 'in' => 'path', 'desc' => 'Limit jumlah data', 'example' => '10'],
                ],
                'response'     => <<<'JSON'
{
  "response": {
    "count": 4,
    "list": [
      { "kdObat": "12250804924", "nmObat": "Akarbose", "sediaan": "tab 100 mg", "stok": 10 },
      { "kdObat": "12250804925", "nmObat": "Akarbose", "sediaan": "tab 50 mg", "stok": 0 },
      { "kdObat": "12250805037", "nmObat": "Indakaterol", "sediaan": "serb ih 150 mcg", "stok": 0 },
      { "kdObat": "12250805038", "nmObat": "Indakaterol", "sediaan": "serb ih 300 mcg", "stok": 0 }
    ]
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
            [
                'id'           => 'pcare-obat-kunjungan',
                'code'         => '6.6.3',
                'title'        => 'Get Obat by Kunjungan',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/obat/kunjungan/{Parameter 1}',
                'summary'      => 'Get Data Obat yang diresepkan pada nomor kunjungan tertentu.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Nomor Kunjungan', 'example' => '1301U0070815Y000004']],
                'response'     => <<<'JSON'
{
  "response": {
    "count": 1,
    "list": [
      {
        "kdObatSK": 38,
        "kdRacikan": "R.01",
        "obat": { "kdObat": "130199999", "nmObat": "Kapsul Kosong Apt Kapsul", "sedia": 0 },
        "signa1": 3, "signa2": 1, "jmlObat": 10, "jmlHari": 3,
        "kekuatan": 2, "jmlPermintaan": 0, "jmlObatRacikan": 20
      }
    ]
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
            [
                'id'           => 'pcare-obat-add',
                'code'         => '6.6.4',
                'title'        => 'Add Obat',
                'method'       => 'POST',
                'url'          => '{Base URL}/{Service Name}/obat/kunjungan',
                'summary'      => 'Menambahkan obat pada kunjungan PCare.',
                'content_type' => 'text/plain',
                'format'       => 'JSON',
                'request'      => <<<'JSON'
{
  "kdObatSK": 0,
  "noKunjungan": "1301U0070815Y000004",
  "racikan": true,
  "kdRacikan": null,
  "obatDPHO": true,
  "kdObat": "130199999",
  "signa1": 3,
  "signa2": 1,
  "jmlObat": 10,
  "jmlPermintaan": 2,
  "nmObatNonDPHO": "racikan 1 obat 1"
}
JSON,
                'response'     => <<<'JSON'
{
  "response": [
    { "field": "kdObatSK", "message": "37" },
    { "field": "kdRacikan", "message": "R.12" }
  ],
  "metaData": { "message": "CREATED", "code": 201 }
}
JSON,
            ],
            [
                'id'           => 'pcare-obat-delete',
                'code'         => '6.6.5',
                'title'        => 'Delete Obat',
                'method'       => 'DELETE',
                'url'          => '{Base URL}/{Service Name}/obat/{Parameter 1}/kunjungan/{Parameter 2}',
                'summary'      => 'Menghapus data obat pada kunjungan PCare.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'kodeObatSK', 'example' => '37'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Nomor Kunjungan', 'example' => '1301U0070815Y000004'],
                ],
                'response'     => <<<'JSON'
{ "response": null, "metaData": { "message": "OK", "code": 200 } }
JSON,
            ],
        ],
    ],
    [
        'id'        => 'tindakan',
        'code'      => '6.7',
        'title'     => 'Tindakan',
        'type'      => 'endpoints',
        'summary'   => 'Get Tindakan by Kunjungan, Referensi Tindakan per TKP, Add, Edit, dan Delete Tindakan PCare.',
        'endpoints' => [
            [
                'id'           => 'pcare-tindakan-kunjungan',
                'code'         => '6.7.1',
                'title'        => 'Get Tindakan by Kunjungan',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/tindakan/kunjungan/{Parameter 1}',
                'summary'      => 'Daftar tindakan medis yang dicatat pada nomor kunjungan.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'params'       => [['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Nomor Kunjungan', 'example' => '1301U0070815Y000005']],
                'response'     => <<<'JSON'
{
  "response": {
    "count": 1,
    "list": [
      {
        "kdTindakanSK": 199,
        "noKunjungan": "1301U0070815Y000005",
        "kdTindakan": "01006",
        "nmTindakan": "Pelayanan KB : Suntik",
        "biaya": 15000, "keterangan": "2000", "hasil": 0
      }
    ]
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
            [
                'id'           => 'pcare-tindakan-ref',
                'code'         => '6.7.2',
                'title'        => 'Get Referensi Tindakan',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/tindakan/kdTkp/{Parameter 1}/{Parameter 2}/{Parameter 3}',
                'summary'      => 'Daftar referensi tindakan beserta tarif maksimal berdasarkan kdTkp.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'kdTkp -> 10: RJTP, 20: RITP, 50: Promotif', 'example' => '10'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Row data awal', 'example' => '0'],
                    ['name' => 'Parameter 3', 'in' => 'path', 'desc' => 'Limit jumlah data', 'example' => '10'],
                ],
                'response'     => <<<'JSON'
{
  "response": {
    "count": 212,
    "list": [
      { "kdTindakan": "02007", "nmTindakan": "Penanganan pendarahan pasca keguguran", "maxTarif": 750000, "withValue": false },
      { "kdTindakan": "02005", "nmTindakan": "Paket persalinan per vaginam normal", "maxTarif": 600000, "withValue": false },
      { "kdTindakan": "02003", "nmTindakan": "Pelayanan tindakan pasca persalinan", "maxTarif": 175000, "withValue": false }
    ]
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
            [
                'id'           => 'pcare-tindakan-add',
                'code'         => '6.7.3',
                'title'        => 'Add Tindakan',
                'method'       => 'POST',
                'url'          => '{Base URL}/{Service Name}/tindakan',
                'summary'      => 'Menambahkan tindakan medis pada kunjungan.',
                'content_type' => 'text/plain',
                'format'       => 'JSON',
                'request'      => <<<'JSON'
{
  "kdTindakanSK": 0,
  "noKunjungan": "1301U0070815Y000004",
  "kdTindakan": "01007",
  "biaya": 0,
  "keterangan": null,
  "hasil": 0
}
JSON,
                'response'     => <<<'JSON'
{
  "response": { "field": "kdTindakanSK", "message": "218" },
  "metaData": { "message": "CREATED", "code": 201 }
}
JSON,
            ],
            [
                'id'           => 'pcare-tindakan-edit',
                'code'         => '6.7.4',
                'title'        => 'Edit Tindakan',
                'method'       => 'PUT',
                'url'          => '{Base URL}/{Service Name}/tindakan',
                'summary'      => 'Memperbarui data tindakan medis kunjungan.',
                'content_type' => 'text/plain',
                'format'       => 'JSON',
                'request'      => <<<'JSON'
{
  "kdTindakanSK": 218,
  "noKunjungan": "1301U0070815Y000004",
  "kdTindakan": "01007",
  "biaya": 0,
  "keterangan": null,
  "hasil": 0
}
JSON,
                'response'     => <<<'JSON'
{
  "response": { "field": "kdTindakanSK", "message": "219" },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
            [
                'id'           => 'pcare-tindakan-delete',
                'code'         => '6.7.5',
                'title'        => 'Delete Tindakan',
                'method'       => 'DELETE',
                'url'          => '{Base URL}/{Service Name}/tindakan/{Parameter 1}/kunjungan/{Parameter 2}',
                'summary'      => 'Menghapus tindakan medis berdasarkan kdTindakanSK dan Nomor Kunjungan.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'kdTindakanSK', 'example' => '218'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Nomor Kunjungan', 'example' => '1301U0070815Y000004'],
                ],
                'response'     => <<<'JSON'
{ "response": null, "metaData": { "message": "OK", "code": 200 } }
JSON,
            ],
        ],
    ],
    [
        'id'        => 'mcu',
        'code'      => '6.8',
        'title'     => 'MCU — Medical Check Up',
        'type'      => 'endpoints',
        'summary'   => 'Get, Add, Edit, dan Delete hasil pemeriksaan Medical Check Up (MCU) pada kunjungan PCare.',
        'blocks'    => [
            [
                'kind'  => 'info',
                'title' => 'Daftar Lengkap Field Objek MCU (Get / Add / Edit)',
                'body'  => 'kdMCU, noKunjungan, kdProvider, tglPelayanan, tekananDarahSistole, tekananDarahDiastole, radiologiFoto, darahRutinHemo, darahRutinLeu, darahRutinErit, darahRutinLaju, darahRutinHema, darahRutinTrom, lemakDarahHDL, lemakDarahLDL, lemakDarahChol, lemakDarahTrigli, gulaDarahSewaktu, gulaDarahPuasa, gulaDarahPostPrandial, gulaDarahHbA1c, fungsiHatiSGOT, fungsiHatiSGPT, fungsiHatiGamma, fungsiHatiProtKual, fungsiHatiAlbumin, fungsiGinjalCrea, fungsiGinjalUreum, fungsiGinjalAsam, fungsiJantungABI, fungsiJantungEKG, fungsiJantungEcho, funduskopi, pemeriksaanLain, keterangan.',
            ],
        ],
        'endpoints' => [
            [
                'id'           => 'pcare-mcu-get',
                'code'         => '6.8.1',
                'title'        => 'Get MCU',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/MCU/kunjungan/{Parameter 1}',
                'summary'      => 'Mendapatkan data hasil pemeriksaan MCU berdasarkan Nomor Kunjungan.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'params'       => [['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Nomor Kunjungan', 'example' => '0114U1630316Y000003']],
                'response'     => <<<'JSON'
{
  "response": {
    "count": 1,
    "list": [
      {
        "kdMCU": 43,
        "noKunjungan": "0114U1630316Y000003",
        "kdProvider": "0114u163",
        "tglPelayanan": "22-03-2016",
        "tekananDarahSistole": 0, "tekananDarahDiastole": 0, "radiologiFoto": null,
        "darahRutinHemo": 0, "darahRutinLeu": 0, "darahRutinErit": 7, "darahRutinLaju": 0, "darahRutinHema": 0, "darahRutinTrom": 0,
        "lemakDarahHDL": 0, "lemakDarahLDL": 0, "lemakDarahChol": 0, "lemakDarahTrigli": 0,
        "gulaDarahSewaktu": 0, "gulaDarahPuasa": 0, "gulaDarahPostPrandial": 0, "gulaDarahHbA1c": 0,
        "fungsiHatiSGOT": 0, "fungsiHatiSGPT": 0, "fungsiHatiGamma": 0, "fungsiHatiProtKual": 0, "fungsiHatiAlbumin": 0,
        "fungsiGinjalCrea": 0, "fungsiGinjalUreum": 0, "fungsiGinjalAsam": 0,
        "fungsiJantungABI": 0, "fungsiJantungEKG": null, "fungsiJantungEcho": null,
        "funduskopi": null, "pemeriksaanLain": null, "keterangan": null
      }
    ]
  },
  "metaData": { "message": "OK", "code": 200 }
}
JSON,
            ],
            [
                'id'           => 'pcare-mcu-add',
                'code'         => '6.8.2',
                'title'        => 'Add MCU',
                'method'       => 'POST',
                'url'          => '{Base URL}/{Service Name}/MCU',
                'summary'      => 'Menambahkan data pemeriksaan MCU (isi kdMCU = 0).',
                'content_type' => 'text/plain',
                'format'       => 'JSON',
                'request'      => <<<'JSON'
{
  "kdMCU": 0,
  "noKunjungan": "0114U1630316Y000003",
  "kdProvider": "0114u163",
  "tglPelayanan": "22-03-2016",
  "tekananDarahSistole": 120, "tekananDarahDiastole": 80,
  "gulaDarahPuasa": 95, "gulaDarahHbA1c": 5.6
}
JSON,
                'response'     => <<<'JSON'
{
  "response": { "field": "kdMCU", "message": "33" },
  "metaData": { "message": "CREATED", "code": 201 }
}
JSON,
            ],
            [
                'id'           => 'pcare-mcu-edit',
                'code'         => '6.8.3',
                'title'        => 'Edit MCU',
                'method'       => 'PUT',
                'url'          => '{Base URL}/{Service Name}/MCU',
                'summary'      => 'Memperbarui data MCU (isi kdMCU sesuai data yang diubah).',
                'content_type' => 'text/plain',
                'format'       => 'JSON',
                'request'      => <<<'JSON'
{
  "kdMCU": 44,
  "noKunjungan": "0114U1630316Y000003",
  "kdProvider": "0114u163",
  "tglPelayanan": "22-03-2016",
  "tekananDarahSistole": 120, "tekananDarahDiastole": 80
}
JSON,
                'response'     => <<<'JSON'
{ "response": null, "metaData": { "message": "OK", "code": 200 } }
JSON,
            ],
            [
                'id'           => 'pcare-mcu-delete',
                'code'         => '6.8.4',
                'title'        => 'Delete MCU',
                'method'       => 'DELETE',
                'url'          => '{Base URL}/{Service Name}/MCU/{Parameter 1}/kunjungan/{Parameter 2}',
                'summary'      => 'Menghapus data pemeriksaan MCU.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Kode MCU', 'example' => '44'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Nomor Kunjungan', 'example' => '0114U1630316Y000003'],
                ],
                'response'     => <<<'JSON'
{ "response": null, "metaData": { "message": "OK", "code": 200 } }
JSON,
            ],
        ],
    ],
];
