<?php
declare(strict_types=1);

return [
    [
        'id'      => 'rencana-kontrol',
        'code'    => '3.8',
        'title'   => 'Rencana Kontrol / SPRI',
        'type'    => 'endpoints',
        'summary' => 'Pembuatan, pembaruan, penghapusan, dan pencarian Surat Rencana Kontrol (v1 & v2 dengan formPRB) serta Surat Perintah Rawat Inap (SPRI). Semua service: Format JSON, Content-Type: Application/x-www-form-urlencoded.',
        'tables'  => [
            [
                'title'   => 'Struktur formPRB (Rencana Kontrol v2) — kdStatusPRB: 01 DM, 02 HT, 03 Asma, 04 Jantung, 05 PPOK, 06 Skizofrenia, 07 Stroke, 08 Epilepsi, 09 SLE',
                'columns' => ['Field', 'Berlaku utk kdStatusPRB', 'Rentang nilai (atau null)'],
                'rows'    => [
                    ['HBA1C', '01', '0.1 s.d. 15'],
                    ['GDP', '01, 07', '10 s.d. 500'],
                    ['GD2JPP', '01', '10 s.d. 500'],
                    ['eGFR', '01, 02', '5 s.d. 150'],
                    ['TD_Sistolik', '01, 07', '20 s.d. 200'],
                    ['TD_Diastolik', '01, 07', '20 s.d. 200'],
                    ['LDL', '01, 07', '20 s.d. 500'],
                    ['Rata_TD_Sistolik', '02, 04', '20 s.d. 200'],
                    ['Rata_TD_Diastolik', '02, 04', '20 s.d. 200'],
                    ['JantungKoroner', '02', '0 atau 1'],
                    ['Stroke', '02', '0 atau 1'],
                    ['VaskularPerifer', '02', '0 atau 1'],
                    ['Aritmia', '02, 04', '0 atau 1'],
                    ['AtrialFibrilasi', '02', '0 atau 1'],
                    ['NadiIstirahat', '04', '20 s.d. 200'],
                    ['SesakNapas3Bulan', '04', '0 atau 1'],
                    ['NyeriDada3Bulan', '04', '0 atau 1'],
                    ['SesakNapasAktivitas', '04', '0 atau 1'],
                    ['NyeriDadaAktivitas', '04', '0 atau 1'],
                    ['Terkontrol', '03', '0 atau 1'],
                    ['Gejala2xMinggu', '03', '0 atau 1'],
                    ['BangunMalam', '03', '0 atau 1'],
                    ['KeterbatasanFisik', '03', '0 atau 1'],
                    ['FungsiParu', '03', '0 s.d. 100'],
                    ['SkorMMRC', '05', '0 s.d. 40'],
                    ['Eksaserbasi1Tahun', '05', '0 atau 1'],
                    ['MampuAktivitas', '05', '0 atau 1'],
                    ['Epileptik6Bulan', '08', '0 atau 1'],
                    ['EfekSampingOAB', '08', '0 atau 1'],
                    ['HamilMenyusui', '08', '0 atau 1'],
                    ['Remisi', '06', '0 s.d. 100'],
                    ['TerapiRumatan', '06', '0 atau 1'],
                    ['Usia', '06', '1 s.d. 100'],
                    ['AsamUrat', '07', '0.1 s.d. 20'],
                    ['RemisiSLE', '09', '0 s.d. 100'],
                    ['Hamil', '09', '0 atau 1'],
                ],
            ],
        ],
        'endpoints' => [
            [
                'id'           => 'vclaim-rk-insert',
                'code'         => '3.8.1',
                'title'        => 'Insert Rencana Kontrol',
                'method'       => 'POST',
                'url'          => '{BASE URL}/{Service Name}/RencanaKontrol/insert',
                'summary'      => 'Membuat Surat Rencana Kontrol baru berdasarkan nomor SEP.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'request'      => <<<'JSON'
{
  "request": {
    "noSEP": "0301R0111018V000006",
    "kodeDokter": "12345",
    "poliKontrol": "INT",
    "tglRencanaKontrol": "2021-03-20",
    "user": "ws"
  }
}
JSON,
                'request_spec' => <<<'JSON'
{
  "request": {
    "noSEP": "{nomor SEP}",
    "kodeDokter": "{kode dokter}",
    "poliKontrol": "{kode poli}",
    "tglRencanaKontrol": "{Rawat Jalan: tanggal rencana kontrol (yyyy-MM-dd). Rawat Inap: tanggal SPRI (yyyy-MM-dd)}",
    "user": "{user pembuat rencana kontrol}"
  }
}
JSON,
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Ok" },
  "response": {
    "noSuratKontrol": "0301R0110520K000013",
    "tglRencanaKontrol": "2020-05-15",
    "namaDokter": "Dr. John Wick",
    "noKartu": "0001328186441",
    "nama": "ARIS",
    "kelamin": "Laki-laki",
    "tglLahir": "1947-12-31"
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-rk-update',
                'code'         => '3.8.2',
                'title'        => 'Update Rencana Kontrol',
                'method'       => 'PUT',
                'url'          => '{BASE URL}/{Service Name}/RencanaKontrol/Update',
                'summary'      => 'Memperbarui Surat Rencana Kontrol yang sudah ada.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'request'      => <<<'JSON'
{
  "request": {
    "noSuratKontrol": "0301R0110321K000002",
    "noSEP": "0301R0111018V000006",
    "kodeDokter": "11111",
    "poliKontrol": "INT",
    "tglRencanaKontrol": "2021-03-18",
    "user": "coba"
  }
}
JSON,
                'request_spec' => <<<'JSON'
{
  "request": {
    "noSuratKontrol": "{nomor surat kontrol}",
    "noSEP": "{nomor SEP}",
    "kodeDokter": "{kode dokter}",
    "poliKontrol": "{kode poli}",
    "tglRencanaKontrol": "{tanggal rencana kontrol, format: yyyy-MM-dd}",
    "user": "{user pembuat rencana kontrol}"
  }
}
JSON,
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Ok" },
  "response": {
    "noSuratKontrol": "0301R0110520K000013",
    "tglRencanaKontrol": "2020-05-15",
    "namaDokter": "Dr. John Wick",
    "noKartu": "0001328186441",
    "nama": "ARIS",
    "kelamin": "Laki-laki",
    "tglLahir": "1947-12-31"
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-rk-v2-insert',
                'code'         => '3.8.3',
                'title'        => 'Insert Rencana Kontrol v2',
                'method'       => 'POST',
                'url'          => '{BASE URL}/{Service Name}/RencanaKontrol/v2/Insert',
                'summary'      => 'Insert Rencana Kontrol versi 2 dengan objek klinis formPRB (lihat tabel Struktur formPRB di atas).',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'badges'       => ['New'],
                'request'      => <<<'JSON'
{
  "request": {
    "noSEP": "0301R0111018V000006",
    "kodeDokter": "12345",
    "poliKontrol": "INT",
    "tglRencanaKontrol": "2021-03-20",
    "user": "ws",
    "formPRB": {
      "kdStatusPRB": "07",
      "data": {
        "HBA1C": null, "GDP": 78, "GD2JPP": null, "eGFR": null,
        "TD_Sistolik": 90, "TD_Diastolik": 90, "LDL": 20,
        "Rata_TD_Sistolik": null, "Rata_TD_Diastolik": null,
        "JantungKoroner": null, "Stroke": null, "VaskularPerifer": null,
        "Aritmia": null, "AtrialFibrilasi": null, "NadiIstirahat": null,
        "SesakNapas3Bulan": null, "NyeriDada3Bulan": null,
        "SesakNapasAktivitas": null, "NyeriDadaAktivitas": null,
        "Terkontrol": null, "Gejala2xMinggu": null, "BangunMalam": null,
        "KeterbatasanFisik": null, "FungsiParu": null, "SkorMMRC": null,
        "Eksaserbasi1Tahun": null, "MampuAktivitas": null,
        "Epileptik6Bulan": null, "EfekSampingOAB": null, "HamilMenyusui": null,
        "Remisi": null, "TerapiRumatan": null, "Usia": null,
        "AsamUrat": 0.1, "RemisiSLE": null, "Hamil": null
      }
    }
  }
}
JSON,
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Ok" },
  "response": {
    "noSuratKontrol": "0301R0110520K000013",
    "tglRencanaKontrol": "2020-05-15",
    "namaDokter": "Dr. John Wick",
    "noKartu": "0001328186441",
    "nama": "ARIS",
    "kelamin": "Laki-laki",
    "tglLahir": "1947-12-31",
    "namaDiagnosa": "I60 - Subarachnoid haemorrhage",
    "formPRB": { "kdStatusPRB": "07", "data": { "GDP": 78, "TD_Sistolik": 90, "TD_Diastolik": 90, "LDL": 20, "AsamUrat": 0.1 } }
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-rk-v2-update',
                'code'         => '3.8.4',
                'title'        => 'Update Rencana Kontrol v2',
                'method'       => 'PUT',
                'url'          => '{BASE URL}/{Service Name}/RencanaKontrol/v2/Update',
                'summary'      => 'Update Rencana Kontrol versi 2 beserta formPRB.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'badges'       => ['New'],
                'request'      => <<<'JSON'
{
  "request": {
    "noSuratKontrol": "0301R0110321K000002",
    "noSEP": "0301R0111018V000006",
    "kodeDokter": "11111",
    "poliKontrol": "INT",
    "tglRencanaKontrol": "2021-03-18",
    "user": "coba",
    "formPRB": { "kdStatusPRB": "07", "data": { "GDP": 78, "TD_Sistolik": 90, "TD_Diastolik": 90, "LDL": 20, "AsamUrat": 0.1 } }
  }
}
JSON,
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Ok" },
  "response": {
    "noSuratKontrol": "0301R0110321K000002",
    "tglRencanaKontrol": "2021-03-18",
    "namaDokter": "Dr. John Wick",
    "noKartu": "0001328186441",
    "nama": "ARIS",
    "kelamin": "Laki-laki",
    "tglLahir": "1947-12-31",
    "namaDiagnosa": "I60 - Subarachnoid haemorrhage",
    "formPRB": { "kdStatusPRB": "07", "data": { "GDP": 78, "AsamUrat": 0.1 } }
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-rk-delete',
                'code'         => '3.8.5',
                'title'        => 'Hapus Rencana Kontrol',
                'method'       => 'DELETE',
                'url'          => '{BASE URL}/{Service Name}/RencanaKontrol/Delete',
                'summary'      => 'Menghapus Surat Rencana Kontrol.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'badges'       => ['New'],
                'request'      => <<<'JSON'
{
  "request": {
    "t_suratkontrol": {
      "noSuratKontrol": "0301R0010320K000004",
      "user": "xxx"
    }
  }
}
JSON,
                'response'     => <<<'JSON'
{ "metaData": { "code": "200", "message": "Sukses" }, "response": null }
JSON,
            ],
            [
                'id'           => 'vclaim-rk-insert-spri',
                'code'         => '3.8.6',
                'title'        => 'Insert SPRI',
                'method'       => 'POST',
                'url'          => '{BASE URL}/{Service Name}/RencanaKontrol/InsertSPRI',
                'summary'      => 'Membuat Surat Perintah Rawat Inap (SPRI) berdasarkan nomor kartu BPJS.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'badges'       => ['New'],
                'request'      => <<<'JSON'
{
  "request": {
    "noKartu": "0001116500714",
    "kodeDokter": "31537",
    "poliKontrol": "BED",
    "tglRencanaKontrol": "2021-04-13",
    "user": "sss"
  }
}
JSON,
                'request_spec' => <<<'JSON'
{
  "request": {
    "noKartu": "{nomor Kartu}",
    "kodeDokter": "{kode dokter}",
    "poliKontrol": "{poli kontrol}",
    "tglRencanaKontrol": "{tgl rencana kontrol, format: yyyy-MM-dd}",
    "user": "{user pembuat spri}"
  }
}
JSON,
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Ok" },
  "response": {
    "noSPRI": "0301R0110421K000002",
    "tglRencanaKontrol": "2021-04-20",
    "namaDokter": "Dr.Yahya Marpaung,SpB, FINACS",
    "noKartu": "0001116500714",
    "nama": "M AMRU",
    "kelamin": "Laki-Laki",
    "tglLahir": "1997-12-16",
    "namaDiagnosa": null
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-rk-update-spri',
                'code'         => '3.8.7',
                'title'        => 'Update SPRI',
                'method'       => 'PUT',
                'url'          => '{BASE URL}/{Service Name}/RencanaKontrol/UpdateSPRI',
                'summary'      => 'Memperbarui data Surat Perintah Rawat Inap (SPRI).',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'badges'       => ['New'],
                'request'      => <<<'JSON'
{
  "request": {
    "noSPRI": "0301R0110421K000116",
    "kodeDokter": "31537",
    "poliKontrol": "ANA",
    "tglRencanaKontrol": "2021-04-13",
    "user": "cobdda"
  }
}
JSON,
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Ok" },
  "response": {
    "noSPRI": "0301R0110421K000116",
    "tglRencanaKontrol": "2021-04-22",
    "namaDokter": "Dr.Yahya Marpaung,SpB, FINACS",
    "noKartu": "0001116500714",
    "nama": "M AMRU",
    "kelamin": "Laki-Laki",
    "tglLahir": "1997-12-16",
    "namaDiagnosa": null
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-rk-cari-sep',
                'code'         => '3.8.8',
                'title'        => 'Cari SEP',
                'method'       => 'GET',
                'url'          => '{BASE URL}/{Service Name}/RencanaKontrol/nosep/{parameter}',
                'summary'      => 'Melihat data SEP untuk keperluan rencana kontrol.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'badges'       => ['New', 'Perlu Dekripsi'],
                'params'       => [['name' => 'parameter', 'in' => 'path', 'desc' => 'Nomor SEP Peserta', 'example' => '0301R0010819V006059']],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "noSep": "0301R0010819V006059",
    "tglSep": "2019-10-17",
    "jnsPelayanan": "Rawat Jalan",
    "poli": "HDL - HEMODIALISA",
    "diagnosa": "Z49.1 - Extracorporeal dialysis",
    "peserta": {
      "noKartu": "0000018965349",
      "nama": "RASBEN",
      "tglLahir": "1957-11-10",
      "kelamin": "L",
      "hakKelas": "-"
    },
    "provUmum": { "kdProvider": "03100202", "nmProvider": "KAMPUNG TELENG" },
    "provPerujuk": {
      "kdProviderPerujuk": "03100202",
      "nmProviderPerujuk": "KAMPUNG TELENG",
      "asalRujukan": "1",
      "noRujukan": "031002020619P000413",
      "tglRujukan": "2019-10-17"
    }
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-rk-cari-surat',
                'code'         => '3.8.9',
                'title'        => 'Cari Nomor Surat Kontrol',
                'method'       => 'GET',
                'url'          => '{BASE URL}/{Service Name}/RencanaKontrol/noSuratKontrol/{parameter}',
                'summary'      => 'Melihat detail Surat Kontrol / SPRI beserta referensi SEP dan formPRB.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'badges'       => ['New', 'Perlu Dekripsi'],
                'params'       => [['name' => 'parameter', 'in' => 'path', 'desc' => 'Nomor Surat Kontrol Peserta', 'example' => '0301R0111125K000002']],
                'response'     => <<<'JSON'
{
  "response": {
    "noSuratKontrol": "0301R0111125K000002",
    "tglRencanaKontrol": "2025-11-25",
    "tglTerbit": "2025-11-18",
    "jnsKontrol": "2",
    "poliTujuan": "BED",
    "namaPoliTujuan": "BEDAH",
    "kodeDokter": "31348",
    "namaDokter": "CIiNatXXAXSkrIrPId,ManFs.SDDMe",
    "flagKontrol": "False",
    "kodeDokterPembuat": "31348",
    "namaDokterPembuat": "CIiNatXXAXSkrIrPId,ManFs.SDDMe",
    "namaJnsKontrol": "Kontrol",
    "sep": {
      "noSep": "0301R0110725V000006",
      "tglSep": "2025-07-30",
      "jnsPelayanan": "Rawat Jalan",
      "poli": "BED - BEDAH",
      "diagnosa": "E10 - Insulin-dependent diabetes mellitus",
      "peserta": {
        "noKartu": "0002482505324",
        "nama": "ARMSTIOFIALR",
        "tglLahir": "1983-09-07",
        "kelamin": "P",
        "hakKelas": "-"
      },
      "provUmum": { "kdProvider": "10210901", "nmProvider": "KERTASEMAYA" },
      "provPerujuk": {
        "kdProviderPerujuk": "0050B107",
        "nmProviderPerujuk": "Klinik Sehat Gajah Mada",
        "asalRujukan": "1",
        "noRujukan": "0050B1070924P000001",
        "tglRujukan": "2025-10-01"
      }
    },
    "formPRB": { "kdStatusPRB": null, "data": {} }
  },
  "metaData": { "code": "200", "message": "Sukses" }
}
JSON,
                'notes'        => [
                    'Ketika pembuatan SPRI (jnsKontrol = 1), tidak ada referensi nomor SEP asal sehingga field response.sep kosong/null. Jika surat kontrol (jnsKontrol = 2), field response.sep terisi.',
                ],
            ],
            [
                'id'           => 'vclaim-rk-list-nokartu',
                'code'         => '3.8.10',
                'title'        => 'Data Nomor Surat Kontrol Berdasarkan No Kartu',
                'method'       => 'GET',
                'url'          => '{BASE URL}/{Service Name}/RencanaKontrol/ListRencanaKontrol/Bulan/{parameter 1}/Tahun/{parameter 2}/Nokartu/{parameter 3}/filter/{parameter 4}',
                'summary'      => 'Data Rencana Kontrol berdasarkan Bulan, Tahun, dan Nomor Kartu peserta.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'badges'       => ['New', 'Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'parameter 1', 'in' => 'path', 'desc' => 'Bulan (contoh: Januari => 01)', 'example' => '01'],
                    ['name' => 'parameter 2', 'in' => 'path', 'desc' => 'Tahun (4 digit)', 'example' => '2022'],
                    ['name' => 'parameter 3', 'in' => 'path', 'desc' => 'Nomor Kartu', 'example' => '0002035874204'],
                    ['name' => 'parameter 4', 'in' => 'path', 'desc' => 'Filter — 1: tanggal entri, 2: tanggal rencana kontrol', 'example' => '2'],
                ],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "list": [
      {
        "noSuratKontrol": "0117R0770122K000004",
        "jnsPelayanan": "Rawat Inap",
        "jnsKontrol": "2",
        "namaJnsKontrol": "Surat Kontrol",
        "tglRencanaKontrol": "2022-01-06",
        "tglTerbitKontrol": "2022-01-05",
        "noSepAsalKontrol": "0117R0770122V000003",
        "poliAsal": "INT",
        "namaPoliAsal": "-",
        "poliTujuan": "INT",
        "namaPoliTujuan": "PENYAKIT DALAM",
        "tglSEP": "2022-01-04",
        "kodeDokter": "296676",
        "namaDokter": "ABD KADIR",
        "noKartu": "0002035874204",
        "nama": "ANI AZKIA",
        "terbitSEP": "Belum"
      }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-rk-list-tanggal',
                'code'         => '3.8.11',
                'title'        => 'Data Nomor Surat Kontrol',
                'method'       => 'GET',
                'url'          => '{BASE URL}/{Service Name}/RencanaKontrol/ListRencanaKontrol/tglAwal/{parameter 1}/tglAkhir/{parameter 2}/filter/{parameter 3}',
                'summary'      => 'Daftar Rencana Kontrol dalam rentang tanggal awal hingga tanggal akhir.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'badges'       => ['New', 'Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'parameter 1', 'in' => 'path', 'desc' => 'Tanggal awal, format yyyy-MM-dd', 'example' => '2021-03-01'],
                    ['name' => 'parameter 2', 'in' => 'path', 'desc' => 'Tanggal akhir, format yyyy-MM-dd', 'example' => '2021-03-31'],
                    ['name' => 'parameter 3', 'in' => 'path', 'desc' => 'Filter — 1: tanggal entri, 2: tanggal rencana kontrol', 'example' => '2'],
                ],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "list": [
      {
        "noSuratKontrol": "0301R0110321K000002",
        "jnsPelayanan": "Rawat Jalan",
        "jnsKontrol": "2",
        "namaJnsKontrol": "Surat Kontrol",
        "tglRencanaKontrol": "2021-03-18",
        "tglTerbitKontrol": "2021-03-16",
        "noSepAsalKontrol": "0301R0111018V000006",
        "poliAsal": "INT",
        "namaPoliAsal": "PENYAKIT DALAM",
        "poliTujuan": "INT",
        "namaPoliTujuan": "PENYAKIT DALAM",
        "tglSEP": "2021-03-16",
        "kodeDokter": "31479",
        "namaDokter": "Prof.dr.Yulius,SpPD, KGEH",
        "noKartu": "0001882053808",
        "nama": "mela handayani"
      }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-rk-list-poli',
                'code'         => '3.8.12',
                'title'        => 'Data Poli / Spesialistik',
                'method'       => 'GET',
                'url'          => '{BASE URL}/{Service Name}/RencanaKontrol/ListSpesialistik/JnsKontrol/{parameter 1}/nomor/{parameter 2}/TglRencanaKontrol/{parameter 3}',
                'summary'      => 'Daftar Poli/Spesialistik beserta kapasitas dan jumlah rencana kontrol.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'badges'       => ['New', 'Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'parameter 1', 'in' => 'path', 'desc' => 'Jenis kontrol — 1: SPRI, 2: Rencana Kontrol', 'example' => '2'],
                    ['name' => 'parameter 2', 'in' => 'path', 'desc' => 'Nomor — jika jenis 1 diisi nomor kartu; jika 2 diisi nomor SEP', 'example' => '0301R0111018V000006'],
                    ['name' => 'parameter 3', 'in' => 'path', 'desc' => 'Tanggal rencana kontrol, format yyyy-MM-dd', 'example' => '2021-03-20'],
                ],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "list": [
      { "kodePoli": "004", "namaPoli": "Alergi-Immunologi Klinik ", "kapasitas": "30", "jmlRencanaKontroldanRujukan": "0", "persentase": "0.00" },
      { "kodePoli": "005", "namaPoli": "Gastroenterologi-Hepatologi ", "kapasitas": "12", "jmlRencanaKontroldanRujukan": "0", "persentase": "0.00" },
      { "kodePoli": "008", "namaPoli": "Hematologi - Onkologi Medik ", "kapasitas": "24", "jmlRencanaKontroldanRujukan": "0", "persentase": "0.00" },
      { "kodePoli": "013", "namaPoli": "Reumatologi ", "kapasitas": "24", "jmlRencanaKontroldanRujukan": "0", "persentase": "0.00" },
      { "kodePoli": "015", "namaPoli": "Kardiovaskular ", "kapasitas": "24", "jmlRencanaKontroldanRujukan": "0", "persentase": "0.00" },
      { "kodePoli": "023", "namaPoli": "obstetri ginekologi sosial", "kapasitas": "12", "jmlRencanaKontroldanRujukan": "0", "persentase": "0.00" }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-rk-list-dokter',
                'code'         => '3.8.13',
                'title'        => 'Data Dokter (Jadwal Praktek)',
                'method'       => 'GET',
                'url'          => '{BASE URL}/{Service Name}/RencanaKontrol/JadwalPraktekDokter/JnsKontrol/{parameter 1}/KdPoli/{parameter 2}/TglRencanaKontrol/{parameter 3}',
                'summary'      => 'Jadwal praktek dokter pada poli tujuan untuk pembuatan SPRI/Rencana Kontrol.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'badges'       => ['New', 'Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'parameter 1', 'in' => 'path', 'desc' => 'Jenis kontrol — 1: SPRI, 2: Rencana Kontrol', 'example' => '2'],
                    ['name' => 'parameter 2', 'in' => 'path', 'desc' => 'Kode poli', 'example' => 'INT'],
                    ['name' => 'parameter 3', 'in' => 'path', 'desc' => 'Tanggal rencana kontrol, format yyyy-MM-dd', 'example' => '2021-03-20'],
                ],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "list": [
      { "kodeDokter": "31528", "namaDokter": "Dr.John Wick", "jadwalPraktek": "16:00 - 18:00", "kapasitas": "12" },
      { "kodeDokter": "31348", "namaDokter": "Dr. Luffy", "jadwalPraktek": "10:00 - 12:00", "kapasitas": "12" }
    ]
  }
}
JSON,
            ],
        ],
    ],
    [
        'id'        => 'rujukan',
        'code'      => '3.9',
        'title'     => 'Rujukan',
        'type'      => 'endpoints',
        'summary'   => 'Pencarian Rujukan (PCare & Rumah Sakit, 1 record & multi record), pembuatan Rujukan v1 & 2.0, Rujukan Khusus, Spesialistik, Sarana, Rujukan Keluar RS, serta Jumlah SEP Rujukan.',
        'endpoints' => [
            [
                'id'           => 'vclaim-rujukan-by-norujukan',
                'code'         => '3.9.1',
                'group_label'  => 'Cari Rujukan',
                'title'        => 'Rujukan Berdasarkan Nomor Rujukan (PCare & RS)',
                'method'       => 'GET',
                'url'          => '{BASE URL}/{Service Name}/Rujukan/{parameter}',
                'alt_urls'     => [
                    ['label' => 'PCare', 'url' => '{BASE URL}/{Service Name}/Rujukan/{parameter}'],
                    ['label' => 'Rumah Sakit', 'url' => '{BASE URL}/{Service Name}/Rujukan/RS/{parameter}'],
                ],
                'summary'      => 'Pencarian data rujukan berdasarkan Nomor Rujukan dari FKTP (PCare) atau FKRTL (Rumah Sakit).',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [['name' => 'parameter', 'in' => 'path', 'desc' => 'Nomor Rujukan', 'example' => '030107010217Y001465']],
                'response'     => [
                    [
                        'label' => 'Response (PCare)',
                        'json'  => <<<'JSON'
{
  "metaData": { "code": "200", "message": "OK" },
  "response": {
    "rujukan": {
      "diagnosa": { "kode": "N40", "nama": "Hyperplasia of prostate" },
      "keluhan": "kencing tidak puas",
      "noKunjungan": "030107010217Y001465",
      "pelayanan": { "kode": "2", "nama": "Rawat Jalan" },
      "peserta": {
        "cob": { "nmAsuransi": null, "noAsuransi": null, "tglTAT": null, "tglTMT": null },
        "hakKelas": { "keterangan": "KELAS I", "kode": "1" },
        "informasi": { "dinsos": null, "noSKTM": null, "prolanisPRB": null },
        "jenisPeserta": { "keterangan": "PENERIMA PENSIUN PNS", "kode": "15" },
        "mr": { "noMR": "298036", "noTelepon": null },
        "nama": "MUSDIWAR,BA",
        "nik": null,
        "noKartu": "0000416382632",
        "pisa": "2",
        "provUmum": { "kdProvider": "03010701", "nmProvider": "SITEBA" },
        "sex": "L",
        "statusPeserta": { "keterangan": "AKTIF", "kode": "0" },
        "tglCetakKartu": "2017-11-13",
        "tglLahir": "1938-08-31",
        "tglTAT": "2038-08-31",
        "tglTMT": "1996-08-20",
        "umur": { "umurSaatPelayanan": "78 tahun ,6 bulan ,6 hari", "umurSekarang": "79 tahun ,3 bulan ,18 hari" }
      },
      "poliRujukan": { "kode": "URO", "nama": "UROLOGI" },
      "provPerujuk": { "kode": "03010701", "nama": "SITEBA" },
      "tglKunjungan": "2017-02-25"
    }
  }
}
JSON,
                    ],
                    [
                        'label' => 'Response (Rumah Sakit)',
                        'json'  => <<<'JSON'
{
  "metaData": { "code": "200", "message": "OK" },
  "response": {
    "rujukan": {
      "diagnosa": { "kode": "I21.9", "nama": "Acute myocardial infarction, unspecified" },
      "keluhan": "",
      "noKunjungan": "0304R0050217A000079",
      "pelayanan": { "kode": "1", "nama": "Rawat Inap" },
      "peserta": {
        "hakKelas": { "keterangan": "KELAS III", "kode": "3" },
        "jenisPeserta": { "keterangan": "PBI (APBN)", "kode": "21" },
        "mr": { "noMR": "971430", "noTelepon": null },
        "nama": "MUHAMMAD JUSAR",
        "nik": "1106081301530001",
        "noKartu": "0105986780439",
        "pisa": "1",
        "provUmum": { "kdProvider": "03050301", "nmProvider": "BASO" },
        "sex": "L",
        "statusPeserta": { "keterangan": "AKTIF", "kode": "0" },
        "tglCetakKartu": "2017-11-13",
        "tglLahir": "1953-07-01",
        "tglTAT": "2053-07-01",
        "tglTMT": "2013-01-01",
        "umur": { "umurSaatPelayanan": "63 tahun ,7 bulan ,23 hari", "umurSekarang": "64 tahun ,4 bulan ,12 hari" }
      },
      "poliRujukan": { "kode": "", "nama": "" },
      "provPerujuk": { "kode": "0304R005", "nama": "RSI IBNU SINA" },
      "tglKunjungan": "2017-02-24"
    }
  }
}
JSON,
                    ],
                ],
            ],
            [
                'id'           => 'vclaim-rujukan-by-nokartu-single',
                'code'         => '3.9.2',
                'title'        => 'Rujukan Berdasarkan Nomor Kartu (1 Record)',
                'method'       => 'GET',
                'url'          => '{BASE URL}/{Service Name}/Rujukan/Peserta/{parameter}',
                'alt_urls'     => [
                    ['label' => 'PCare', 'url' => '{BASE URL}/{Service Name}/Rujukan/Peserta/{parameter}'],
                    ['label' => 'Rumah Sakit', 'url' => '{BASE URL}/{Service Name}/Rujukan/RS/Peserta/{parameter}'],
                ],
                'summary'      => 'Pencarian 1 record rujukan terakhir berdasarkan Nomor Kartu peserta (PCare atau RS).',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [['name' => 'parameter', 'in' => 'path', 'desc' => 'Nomor Kartu Peserta', 'example' => '0000416382632']],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "OK" },
  "response": {
    "rujukan": {
      "diagnosa": { "kode": "N40", "nama": "Hyperplasia of prostate" },
      "noKunjungan": "030107010217Y001465",
      "pelayanan": { "kode": "2", "nama": "Rawat Jalan" },
      "poliRujukan": { "kode": "URO", "nama": "UROLOGI" },
      "provPerujuk": { "kode": "03010701", "nama": "SITEBA" },
      "tglKunjungan": "2017-02-25"
    }
  }
}
JSON,
                'notes'        => ['Struktur response sama persis dengan §3.9.1 (response.rujukan berupa objek tunggal lengkap dengan objek peserta).'],
            ],
            [
                'id'           => 'vclaim-rujukan-by-nokartu-multi',
                'code'         => '3.9.3',
                'title'        => 'Rujukan Berdasarkan Nomor Kartu (Multi Record)',
                'method'       => 'GET',
                'url'          => '{BASE URL}/{Service Name}/Rujukan/List/Peserta/{parameter}',
                'alt_urls'     => [
                    ['label' => 'PCare', 'url' => '{BASE URL}/{Service Name}/Rujukan/List/Peserta/{parameter}'],
                    ['label' => 'Rumah Sakit', 'url' => '{BASE URL}/{Service Name}/Rujukan/RS/List/Peserta/{parameter}'],
                ],
                'summary'      => 'Pencarian daftar (array) rujukan aktif berdasarkan Nomor Kartu peserta (PCare atau RS).',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [['name' => 'parameter', 'in' => 'path', 'desc' => 'Nomor Kartu Peserta', 'example' => '0000416382632']],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "OK" },
  "response": {
    "rujukan": [
      {
        "diagnosa": { "kode": "N40", "nama": "Hyperplasia of prostate" },
        "noKunjungan": "030107010217Y001465",
        "pelayanan": { "kode": "2", "nama": "Rawat Jalan" },
        "poliRujukan": { "kode": "URO", "nama": "UROLOGI" },
        "provPerujuk": { "kode": "03010701", "nama": "SITEBA" },
        "tglKunjungan": "2017-02-25"
      }
    ]
  }
}
JSON,
                'notes'        => ['Sama dengan §3.9.1, namun response.rujukan berupa array [ { ... } ].'],
            ],
            [
                'id'           => 'vclaim-rujukan-insert',
                'code'         => '3.9.4',
                'group_label'  => 'Pembuatan Rujukan',
                'title'        => 'Insert Rujukan',
                'method'       => 'POST',
                'url'          => '{BASE URL}/{Service Name}/Rujukan/insert',
                'summary'      => 'Insert Rujukan keluar dari Rumah Sakit.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'request'      => <<<'JSON'
{
  "request": {
    "t_rujukan": {
      "noSep": "0301R0011017V000014",
      "tglRujukan": "2017-11-08",
      "ppkDirujuk": "0301R002",
      "jnsPelayanan": "1",
      "catatan": "test",
      "diagRujukan": "A00.1",
      "tipeRujukan": "1",
      "poliRujukan": "INT",
      "user": "Coba Ws"
    }
  }
}
JSON,
                'request_spec' => <<<'JSON'
{
  "request": {
    "t_rujukan": {
      "noSep": "{nomor sep}",
      "tglRujukan": "{tanggal rujukan format: yyyy-mm-dd}",
      "ppkDirujuk": "{faskes dirujuk -> data di referensi faskes}",
      "jnsPelayanan": "{jenis pelayanan -> 1.R.Inap 2.R.Jalan}",
      "catatan": "{catatan rujukan}",
      "diagRujukan": "{kode diagnosa rujukan -> data di referensi diagnosa}",
      "tipeRujukan": "{tipe rujukan -> 0.penuh, 1.Partial, 2.rujuk balik}",
      "poliRujukan": "{kode poli rujukan -> data di referensi poli}",
      "user": "{user pemakai}"
    }
  }
}
JSON,
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "OK" },
  "response": {
    "rujukan": {
      "AsalRujukan": { "kode": "0301R001", "nama": "RSUP DR M JAMIL PADANG" },
      "diagnosa": { "kode": "A00.1", "nama": "A00.1 - Cholera due to Vibrio cholerae 01, biovar eltor" },
      "noRujukan": "0301R0011117B001126",
      "peserta": {
        "asuransi": "-", "hakKelas": null, "jnsPeserta": "PNS PUSAT",
        "kelamin": "Laki-Laki", "nama": "ZIYADUL", "noKartu": "0000000110156",
        "noMr": "123456", "tglLahir": "2008-02-05"
      },
      "poliTujuan": { "kode": "INT", "nama": "Poli Penyakit Dalam" },
      "tglRujukan": "2017-11-08",
      "tujuanRujukan": { "kode": "0301R002", "nama": "RS JIWA ULU GADUT" }
    }
  }
}
JSON,
                'notes'        => ['Untuk tipe rujukan 1 (Partial), maka response adalah null.'],
            ],
            [
                'id'           => 'vclaim-rujukan-update',
                'code'         => '3.9.5',
                'title'        => 'Update Rujukan',
                'method'       => 'PUT',
                'url'          => '{BASE URL}/{Service Name}/Rujukan/update',
                'summary'      => 'Memperbarui data rujukan keluar.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'request'      => <<<'JSON'
{
  "request": {
    "t_rujukan": {
      "noRujukan": "0301R0011117B000014",
      "ppkDirujuk": "0301R002",
      "tipe": "0",
      "jnsPelayanan": "1",
      "catatan": "test 3",
      "diagRujukan": "A00.1",
      "tipeRujukan": "1",
      "poliRujukan": "INT",
      "user": "Coba Ws"
    }
  }
}
JSON,
                'response'     => <<<'JSON'
{ "metaData": { "code": "200", "message": "OK" }, "response": "0301R0011117B000014" }
JSON,
            ],
            [
                'id'           => 'vclaim-rujukan-delete',
                'code'         => '3.9.6',
                'title'        => 'Delete Rujukan',
                'method'       => 'DELETE',
                'url'          => '{BASE URL}/{Service Name}/Rujukan/delete',
                'summary'      => 'Menghapus data rujukan keluar.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'request'      => <<<'JSON'
{ "request": { "t_rujukan": { "noRujukan": "0301R0011117B000015", "user": "Coba Ws" } } }
JSON,
                'response'     => <<<'JSON'
{ "metaData": { "code": "200", "message": "OK" }, "response": "0301R0011117B000014" }
JSON,
            ],
            [
                'id'           => 'vclaim-rujukan-khusus-insert',
                'code'         => '3.9.7',
                'title'        => 'Insert Rujukan Khusus',
                'method'       => 'POST',
                'url'          => '{BASE URL}/{Service Name}/Rujukan/Khusus/insert',
                'summary'      => 'Pembuatan Rujukan Khusus (misal Hemodialisa, Thalasemia, dll.).',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'badges'       => ['New'],
                'request'      => <<<'JSON'
{
  "noRujukan": "0301U0331019P003283",
  "diagnosa": [ { "kode": "P;N18" }, { "kode": "S;N18.1" } ],
  "procedure": [ { "kode": "39.95" } ],
  "user": "Coba Ws"
}
JSON,
                'request_spec' => <<<'JSON'
{
  "noRujukan": "{norujukan}",
  "diagnosa": [ { "kode": "{primer/sekunder};{kodediagnosa}" } ],
  "procedure": [ { "kode": "{kodeprocedure}" } ],
  "user": "{user ws}"
}
JSON,
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "rujukan": {
      "norujukan": "0301U0331019P003283",
      "nokapst": "0000016553957",
      "nmpst": "MUZNI MUKHTAR",
      "diagppk": "Z49.1",
      "tglrujukan_awal": "2021-06-20",
      "tglrujukan_berakhir": "2021-09-17"
    }
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-rujukan-khusus-delete',
                'code'         => '3.9.8',
                'title'        => 'Delete Rujukan Khusus',
                'method'       => 'POST',
                'url'          => '{BASE URL}/{Service Name}/Rujukan/Khusus/delete',
                'summary'      => 'Menghapus Rujukan Khusus.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'badges'       => ['New'],
                'request'      => <<<'JSON'
{
  "request": {
    "t_rujukan": {
      "idRujukan": "98865",
      "noRujukan": "0301U0331019P003283",
      "user": "Coba Ws"
    }
  }
}
JSON,
                'response'     => <<<'JSON'
{ "metaData": { "code": "200", "message": "OK" }, "response": "98865" }
JSON,
            ],
            [
                'id'           => 'vclaim-rujukan-khusus-list',
                'code'         => '3.9.9',
                'title'        => 'List Rujukan Khusus',
                'method'       => 'GET',
                'url'          => '{BASE URL}/{Service Name}/Rujukan/Khusus/List/Bulan/{parameter 1}/Tahun/{parameter 2}',
                'summary'      => 'Daftar Rujukan Khusus per Bulan dan Tahun.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['New', 'Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'parameter 1', 'in' => 'path', 'desc' => 'Bulan (1-12)', 'example' => '3'],
                    ['name' => 'parameter 2', 'in' => 'path', 'desc' => 'Tahun (4 digit)', 'example' => '2021'],
                ],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "OK" },
  "response": {
    "rujukan": [
      {
        "idrujukan": "98866",
        "norujukan": "0301U0331019P003283",
        "nokapst": "0000016553957",
        "nmpst": "MUZNI MUKHTAR",
        "diagppk": "N18",
        "tglrujukan_awal": "2021-03-22",
        "tglrujukan_berakhir": "2021-06-19"
      }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-rujukan-20-insert',
                'code'         => '3.9.10',
                'title'        => 'Insert Rujukan 2.0',
                'method'       => 'POST',
                'url'          => '{BASE URL}/{Service Name}/Rujukan/2.0/insert',
                'summary'      => 'Insert Rujukan versi 2.0 dengan dukungan tglRencanaKunjungan.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'badges'       => ['New'],
                'request'      => <<<'JSON'
{
  "request": {
    "t_rujukan": {
      "noSep": "0301R0010321V000003",
      "tglRujukan": "2021-03-18",
      "tglRencanaKunjungan": "2021-03-19",
      "ppkDirujuk": "03010402",
      "jnsPelayanan": "1",
      "catatan": "test",
      "diagRujukan": "A15",
      "tipeRujukan": "2",
      "poliRujukan": "",
      "user": "Coba Ws"
    }
  }
}
JSON,
                'request_spec' => <<<'JSON'
{
  "request": {
    "t_rujukan": {
      "noSep": "{nomor sep}",
      "tglRujukan": "{tanggal rujukan, format: yyyy-MM-dd}",
      "tglRencanaKunjungan": "{tanggal rencana kunjungan, format: yyyy-MM-dd}",
      "ppkDirujuk": "{kode faskes, 8 digit}",
      "jnsPelayanan": "{1-> rawat inap, 2-> rawat jalan}",
      "catatan": "{catatan}",
      "diagRujukan": "{kode diagnosa}",
      "tipeRujukan": "{0->Penuh, 1->Partial, 2->balik PRB}",
      "poliRujukan": "{kosong untuk tipe rujukan 2, harus diisi jika 0 atau 1}",
      "user": "{user ws}"
    }
  }
}
JSON,
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "OK" },
  "response": {
    "rujukan": {
      "AsalRujukan": { "kode": "0301R001d", "nama": "RSUP DR M JAMIL PADANG" },
      "diagnosa": { "kode": "A15", "nama": "A15 - Respiratory tuberculosis, bacteriologically and histologically confirmed" },
      "noRujukan": "0301R0010321B000012",
      "peserta": {
        "asuransi": "-", "hakKelas": null, "jnsPeserta": "PBI (APBD)",
        "kelamin": "Laki-Laki", "nama": "FADLAN LISMI AZIZ",
        "noKartu": "0001329783085", "noMr": "00754610", "tglLahir": "2006-02-20"
      },
      "poliTujuan": { "kode": "", "nama": "" },
      "tglBerlakuKunjungan": "2021-06-16",
      "tglRencanaKunjungan": "2021-03-19",
      "tglRujukan": "2021-03-18",
      "tujuanRujukan": { "kode": "03010402", "nama": "PEGAMBIRAN" }
    }
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-rujukan-20-update',
                'code'         => '3.9.11',
                'title'        => 'Update Rujukan 2.0',
                'method'       => 'PUT',
                'url'          => '{BASE URL}/{Service Name}/Rujukan/2.0/Update',
                'summary'      => 'Update Rujukan versi 2.0.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'badges'       => ['New'],
                'request'      => <<<'JSON'
{
  "request": {
    "t_rujukan": {
      "noRujukan": "0301R0010321V000003",
      "tglRujukan": "2021-03-18",
      "tglRencanaKunjungan": "2021-03-19",
      "ppkDirujuk": "03010402",
      "jnsPelayanan": "1",
      "catatan": "test",
      "tipeRujukan": "2",
      "diagRujukan": "A15",
      "poliRujukan": "",
      "user": "Coba Ws"
    }
  }
}
JSON,
                'response'     => <<<'JSON'
{ "metaData": { "code": "200", "message": "OK" }, "response": "0301R0011117B000014" }
JSON,
                'notes'        => ['tipeRujukan: 0 Penuh, 1 Partial, 2 balik PRB. poliRujukan dikosongkan untuk tipe rujukan 2.'],
            ],
            [
                'id'           => 'vclaim-rujukan-spesialistik',
                'code'         => '3.9.12',
                'title'        => 'List Spesialistik Rujukan',
                'method'       => 'GET',
                'url'          => '{BASE URL}/{Service Name}/Rujukan/ListSpesialistik/PPKRujukan/{parameter 1}/TglRujukan/{parameter 2}',
                'summary'      => 'Data spesialistik beserta kapasitas dan jumlah rujukan pada PPK tujuan.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['New', 'Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'parameter 1', 'in' => 'path', 'desc' => 'Kode PPK Rujukan (8 digit)', 'example' => '0301R001'],
                    ['name' => 'parameter 2', 'in' => 'path', 'desc' => 'Tanggal rujukan, format yyyy-MM-dd', 'example' => '2021-03-18'],
                ],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Ok" },
  "response": {
    "list": [
      { "kodeSpesialis": "005", "namaSpesialis": "Gastroenterologi-Hepatologi ", "kapasitas": "0", "jumlahRujukan": "0", "persentase": "0,00" },
      { "kodeSpesialis": "006", "namaSpesialis": "Geriatri ", "kapasitas": "0", "jumlahRujukan": "0", "persentase": "0,00" },
      { "kodeSpesialis": "007", "namaSpesialis": "Ginjal-Hipertensi ", "kapasitas": "0", "jumlahRujukan": "0", "persentase": "0,00" },
      { "kodeSpesialis": "008", "namaSpesialis": "Hematologi - Onkologi Medik ", "kapasitas": "0", "jumlahRujukan": "0", "persentase": "0,00" },
      { "kodeSpesialis": "010", "namaSpesialis": "Endokrin-Metabolik-Diabetes", "kapasitas": "0", "jumlahRujukan": "0", "persentase": "0,00" },
      { "kodeSpesialis": "017", "namaSpesialis": "Bedah Onkologi ", "kapasitas": "0", "jumlahRujukan": "0", "persentase": "0,00" },
      { "kodeSpesialis": "018", "namaSpesialis": "Bedah Digestif ", "kapasitas": "0", "jumlahRujukan": "0", "persentase": "0,00" }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-rujukan-sarana',
                'code'         => '3.9.13',
                'title'        => 'List Sarana',
                'method'       => 'GET',
                'url'          => '{BASE URL}/{Service Name}/Rujukan/ListSarana/PPKRujukan/{parameter 1}',
                'summary'      => 'Data sarana medis yang tersedia pada PPK Rujukan.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['New', 'Perlu Dekripsi'],
                'params'       => [['name' => 'parameter 1', 'in' => 'path', 'desc' => 'Kode PPK Rujukan (8 digit)', 'example' => '0301R001']],
                'tables'       => [
                    [
                        'title'   => 'Daftar Kode Sarana',
                        'columns' => ['kodeSarana', 'namaSarana'],
                        'rows'    => [
                            ['1', 'Rekam Medik'], ['2', 'Laboratorium'], ['3', 'Radiologi'], ['4', 'CT Scan'],
                            ['12', 'CT Scan Kepala leher'], ['5', 'MRI/Magnetic Resonance Imaging'], ['25', 'Venografi'],
                            ['6', 'Hemodialisa'], ['7', 'Farmasi'], ['8', 'Pelayanan Darah'], ['10', 'Pemulasaran Jenasah'],
                            ['13', 'MRI Kepala leher'], ['15', 'USG (Doppler) daerah leher'], ['58', 'BNO IVP'],
                            ['9', 'Ambulan'], ['11', 'Radiografi konvensional'], ['14', 'Dakriosistografi (kelenjar air mata)'],
                        ],
                    ],
                ],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Ok" },
  "response": {
    "list": [
      { "kodeSarana": "1", "namaSarana": "Rekam Medik" },
      { "kodeSarana": "2", "namaSarana": "Laboratorium" },
      { "kodeSarana": "3", "namaSarana": "Radiologi" },
      { "kodeSarana": "6", "namaSarana": "Hemodialisa" }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-rujukan-keluar-list',
                'code'         => '3.9.14',
                'title'        => 'List Rujukan Keluar RS',
                'method'       => 'GET',
                'url'          => '{BASE URL}/{Service Name}/Rujukan/Keluar/List/tglMulai/{Parameter 1}/tglAkhir/{Parameter 2}',
                'summary'      => 'List Data Rujukan Keluar RS dalam rentang tanggal.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['New', 'Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Tanggal Mulai (yyyy-MM-dd)', 'example' => '2021-12-01'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Tanggal Akhir (yyyy-MM-dd)', 'example' => '2021-12-31'],
                ],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "list": [
      {
        "noRujukan": "1828R0011221B000001",
        "tglRujukan": "2021-12-06",
        "jnsPelayanan": "2",
        "noSep": "1828r0011221v000001",
        "noKartu": "0002035020396",
        "nama": "SUSANTI",
        "ppkDirujuk": "1820R001",
        "namaPpkDirujuk": "RSUD SAWERIGADING PALOPO"
      },
      {
        "noRujukan": "1828R0011221B000006",
        "tglRujukan": "2021-12-08",
        "jnsPelayanan": "2",
        "noSep": "1828R0011221V000013",
        "noKartu": "0002059334728",
        "nama": "MARINGAN HALOMOAN NAPITUPULU",
        "ppkDirujuk": "0345R001",
        "namaPpkDirujuk": "RSU INCO SOROWAKO"
      }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-rujukan-keluar-detail',
                'code'         => '3.9.15',
                'title'        => 'Data Rujukan Keluar RS Berdasarkan Nomor Rujukan',
                'method'       => 'GET',
                'url'          => '{BASE URL}/{Service Name}/Rujukan/Keluar/{Parameter 1}',
                'summary'      => 'Get Data Detail Rujukan Keluar RS Berdasarkan Nomor Rujukan.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['New', 'Perlu Dekripsi'],
                'params'       => [['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Nomor Rujukan', 'example' => '1828R0011221B000001']],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "rujukan": {
      "noRujukan": "1828R0011221B000001",
      "noSep": "1828r0011221v000001",
      "noKartu": "0002035020396",
      "nama": "SUSANTI",
      "kelasRawat": "3",
      "kelamin": "P",
      "tglLahir": "1988-04-08",
      "tglSep": "2021-12-06",
      "tglRujukan": "2021-12-06",
      "tglRencanaKunjungan": "2021-12-06",
      "ppkDirujuk": "1820R001",
      "namaPpkDirujuk": "RSUD SAWERIGADING PALOPO",
      "jnsPelayanan": "2",
      "catatan": "TES DEVELOPMENT",
      "diagRujukan": "C46.0",
      "namaDiagRujukan": "Kaposi's sarcoma of skin",
      "tipeRujukan": "0",
      "namaTipeRujukan": "Rujukan Penuh",
      "poliRujukan": "OBG",
      "namaPoliRujukan": "OBGYN"
    }
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-rujukan-jumlah-sep',
                'code'         => '3.9.16',
                'title'        => 'Data Jumlah SEP Rujukan',
                'method'       => 'GET',
                'url'          => '{BASE URL}/{Service Name}/Rujukan/JumlahSEP/{Parameter 1}/{Parameter 2}',
                'summary'      => 'Get Data Jumlah SEP yang terbentuk berdasarkan No Rujukan yang masuk ke RS.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['New', 'Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Jenis Rujukan — 1: FKTP, 2: FKRTL', 'example' => '1'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'No Rujukan', 'example' => '030107010217Y001465'],
                ],
                'response'     => <<<'JSON'
{ "metaData": { "code": "200", "message": "OK" }, "response": { "jumlahSEP": "1" } }
JSON,
            ],
        ],
    ],
    [
        'id'        => 'sep',
        'code'      => '3.10',
        'title'     => 'SEP — Surat Eligibilitas Peserta',
        'type'      => 'endpoints',
        'summary'   => '23 endpoint lengkap manajemen SEP: Pembuatan SEP v1.1 & v2.0, Suplesi Jasa Raharja, Pengajuan/Approval Backdate & Fingerprint, Update Tgl Pulang, Integrasi INA-CBG, SEP Internal, Finger Print, dan Random Question.',
        'endpoints' => [
            [
                'id'           => 'vclaim-sep-11-insert',
                'code'         => '3.10.1',
                'group_label'  => 'Pembuatan SEP',
                'title'        => 'Insert SEP (v1.1)',
                'method'       => 'POST',
                'url'          => '{BASE URL}/{Service Name}/SEP/1.1/insert',
                'summary'      => 'Insert SEP versi 1.1.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'request'      => <<<'JSON'
{
  "request": {
    "t_sep": {
      "noKartu": "0001112230666",
      "tglSep": "2017-10-18",
      "ppkPelayanan": "0301R001",
      "jnsPelayanan": "2",
      "klsRawat": "3",
      "noMR": "123456",
      "rujukan": {
        "asalRujukan": "1",
        "tglRujukan": "2017-10-17",
        "noRujukan": "1234567",
        "ppkRujukan": "00010001"
      },
      "catatan": "test",
      "diagAwal": "A00.1",
      "poli": { "tujuan": "INT", "eksekutif": "0" },
      "cob": { "cob": "0" },
      "katarak": { "katarak": "0" },
      "jaminan": {
        "lakaLantas": "0",
        "penjamin": {
          "penjamin": "1",
          "tglKejadian": "2018-08-06",
          "keterangan": "kll",
          "suplesi": {
            "suplesi": "0",
            "noSepSuplesi": "0301R0010718V000001",
            "lokasiLaka": { "kdPropinsi": "03", "kdKabupaten": "0050", "kdKecamatan": "0574" }
          }
        }
      },
      "skdp": { "noSurat": "000002", "kodeDPJP": "31661" },
      "noTelp": "081919999",
      "user": "Coba Ws"
    }
  }
}
JSON,
                'request_spec' => <<<'TEXT'
"noKartu"        : {nokartu BPJS}
"tglSep"         : {tanggal penerbitan sep format yyyy-mm-dd}
"ppkPelayanan"   : {kode faskes pemberi pelayanan}
"jnsPelayanan"   : {1. r.inap, 2. r.jalan}
"klsRawat"       : {1. kelas 1, 2. kelas 2, 3. kelas 3}
"noMR"           : {nomor medical record RS}
"rujukan"        : {asalRujukan: 1.Faskes 1 / 2.RS, tglRujukan, noRujukan, ppkRujukan}
"diagAwal"       : {diagnosa awal ICD10 -> referensi diagnosa}
"poli"           : {tujuan: kode poli, eksekutif: 0.Tidak / 1.Ya}
"cob.cob"        : {0.Tidak / 1.Ya}, "katarak.katarak": {0.Tidak / 1.Ya}
"jaminan"        : {lakaLantas: 0/1, penjamin: 1=Jasa Raharja 2=BPJS TK 3=TASPEN 4=ASABRI (delimiter koma jika >1)}
"skdp"           : {noSurat: Nomor Surat Kontrol, kodeDPJP: kode dokter DPJP}
"noTelp", "user" : {nomor telepon, user pembuat SEP}
TEXT,
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "sep": {
      "catatan": "test",
      "diagnosa": "A00.1 - Cholera due to Vibrio cholerae 01, biovar eltor",
      "jnsPelayanan": "R.Inap",
      "kelasRawat": "1",
      "noSep": "0301R0011117V000008",
      "penjamin": "-",
      "peserta": {
        "asuransi": "-", "hakKelas": "Kelas 1", "jnsPeserta": "PNS PUSAT",
        "kelamin": "Laki-Laki", "nama": "ZIYADUL", "noKartu": "0001112230666",
        "noMr": "123456", "tglLahir": "2008-02-05"
      },
      "informasi": { "Dinsos": null, "prolanisPRB": null, "noSKTM": null },
      "poli": "-",
      "poliEksekutif": "-",
      "tglSep": "2017-10-12"
    }
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-sep-11-update',
                'code'         => '3.10.2',
                'title'        => 'Update SEP (v1.1)',
                'method'       => 'PUT',
                'url'          => '{BASE URL}/{Service Name}/SEP/1.1/Update',
                'summary'      => 'Memperbarui data SEP versi 1.1.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'request'      => <<<'JSON'
{
  "request": {
    "t_sep": {
      "noSep": "0301R0011117V000008",
      "klsRawat": "1",
      "noMR": "123456",
      "rujukan": {
        "asalRujukan": "1",
        "tglRujukan": "2017-10-23",
        "noRujukan": "1234567",
        "ppkRujukan": "00010001"
      },
      "catatan": "test",
      "diagAwal": "B00.1",
      "poli": { "eksekutif": "0" },
      "cob": { "cob": "0" },
      "katarak": { "katarak": "1" },
      "skdp": { "noSurat": "12313123", "kodeDPJP": "39508" },
      "jaminan": {
        "lakaLantas": "1",
        "penjamin": {
          "penjamin": "1",
          "tglKejadian": "2018-08-06",
          "keterangan": "kll",
          "suplesi": {
            "suplesi": "0",
            "noSepSuplesi": "0301R0010718V000001",
            "lokasiLaka": { "kdPropinsi": "03", "kdKabupaten": "0050", "kdKecamatan": "0574" }
          }
        }
      },
      "noTelp": "081919999",
      "user": "Coba Ws"
    }
  }
}
JSON,
                'response'     => <<<'JSON'
{ "metaData": { "code": "200", "message": "Sukses" }, "response": "0301R0011117V000008" }
JSON,
            ],
            [
                'id'           => 'vclaim-sep-delete',
                'code'         => '3.10.3',
                'title'        => 'Hapus SEP',
                'method'       => 'DELETE',
                'url'          => '{BASE URL}/{Service Name}/SEP/Delete',
                'summary'      => 'Hapus Data SEP v1.1.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'request'      => <<<'JSON'
{ "request": { "t_sep": { "noSep": "0301R0011017V000007", "user": "Coba Ws" } } }
JSON,
                'response'     => <<<'JSON'
{ "metaData": { "code": "200", "message": "OK" }, "response": "0301R0011017V000007" }
JSON,
            ],
            [
                'id'           => 'vclaim-sep-cari',
                'code'         => '3.10.4',
                'title'        => 'Cari SEP',
                'method'       => 'GET',
                'url'          => '{BASE URL}/{Service Name}/SEP/{parameter}',
                'summary'      => 'Melihat data detail SEP Peserta berdasarkan Nomor SEP.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [['name' => 'parameter', 'in' => 'path', 'desc' => 'Nomor SEP Peserta', 'example' => '0301R0111125V000011']],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "assestmenPel": { "kode": "1", "nama": "Poli spesialis tidak tersedia pada hari sebelumnya" },
    "catatan": "testinsert RJ",
    "cob": "0",
    "diagnosa": "Insulin-dependent diabetes mellitus",
    "dpjp": { "kdDPJP": "31348", "nmDPJP": "CIiNatXXAXSkrIrPId,ManFs.SDDMe" },
    "eSEP": "False",
    "flagProcedure": { "kode": "0", "nama": "Prosedur tidak berkelanjutan" },
    "informasi": null,
    "jnsPelayanan": "Rawat Jalan",
    "katarak": "0",
    "kdPenunjang": { "kode": "0", "nama": "" },
    "kdStatusKecelakaan": "0",
    "kelasRawat": "Kelas 3",
    "klsRawat": { "klsRawatHak": "3", "klsRawatNaik": null, "pembiayaan": null, "penanggungJawab": null },
    "kontrol": { "kdDokter": null, "nmDokter": null, "noSurat": null },
    "lokasiKejadian": { "kdKab": null, "kdKec": null, "kdProp": null, "ketKejadian": null, "lokasi": null, "tglKejadian": null },
    "nmstatusKecelakaan": "Bukan Kecelakaan",
    "noRujukan": null,
    "noSep": "0301R0111125V000011",
    "penjamin": null,
    "peserta": {
      "asuransi": null, "hakKelas": "Kelas 3", "jnsPeserta": "MANDIRI",
      "kdStatusPRB": null, "kelamin": "P", "nama": "ARMSTIOFIALR",
      "noKartu": "0002482505324", "noMr": "MR0652",
      "potensiPRB": null, "statusPRB": null, "tglLahir": "1983-09-07"
    },
    "poli": "INSTALASI GAWAT DARURAT",
    "poliEksekutif": "0",
    "tglSep": "2025-11-25",
    "tujuanKunj": { "kode": "0", "nama": "Normal" }
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-sep-last-norujukan',
                'code'         => '3.10.5',
                'title'        => 'Cari SEP Terakhir berdasarkan Nomor Rujukan',
                'method'       => 'GET',
                'url'          => '{BASE URL}/{Service Name}/Rujukan/lastsep/norujukan/{parameter}',
                'summary'      => 'Melihat data detail SEP terakhir peserta berdasarkan nomor rujukan.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [['name' => 'parameter', 'in' => 'path', 'desc' => 'Nomor Rujukan', 'example' => '0050B1070223P000004']],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "noSep": "0301R0010323V000039",
    "tglSep": "2023-03-30",
    "jnsPelayanan": "Rawat Jalan",
    "kelasRawat": "Kelas 3",
    "diagnosa": "Respiratory tuberculosis, bacteriologically and histologically confirmed",
    "noRujukan": "0050B1070223P000004",
    "poli": "PENYAKIT DALAM",
    "poliEksekutif": "0",
    "catatan": "testinsert RJ",
    "dpjp": { "kdDPJP": "34050", "nmDPJP": "tapS,XXXryoShR..PaBDd" },
    "peserta": {
      "hakKelas": "Kelas 3", "jnsPeserta": "PBI (APBN)", "kelamin": "P",
      "nama": "ARSTNUU", "noKartu": "0002802875185", "noMr": "MR5185", "tglLahir": "1944-02-24"
    },
    "kontrol": { "kdDokter": "34050", "nmDokter": "tapS,XXXryoShR..PaBDd", "noSurat": "0301R0010323K000008" },
    "tujuanKunj": { "kode": "2", "nama": "Konsul Dokter" },
    "flagProcedure": { "kode": "0", "nama": "Prosedur tidak berkelanjutan" },
    "assestmenPel": { "kode": "1", "nama": "Poli spesialis tidak tersedia pada hari sebelumnya" },
    "eSEP": "True"
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-sep-20-insert',
                'code'         => '3.10.6',
                'title'        => 'Insert SEP 2.0',
                'method'       => 'POST',
                'url'          => '{BASE URL}/{Service Name}/SEP/2.0/insert',
                'summary'      => 'Insert SEP versi 2.0 dengan dukungan naik kelas rawat, tujuanKunj, flagProcedure, kdPenunjang, assesmentPel, dan dpjpLayan.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'badges'       => ['New'],
                'tables'       => [
                    [
                        'title'   => 'Keterangan Field Khusus SEP 2.0',
                        'columns' => ['Field', 'Keterangan'],
                        'rows'    => [
                            ['klsRawat.klsRawatHak', 'Sesuai kelas rawat peserta: 1. Kelas 1, 2. Kelas 2, 3. Kelas 3'],
                            ['klsRawat.klsRawatNaik', 'Diisi jika naik kelas: 1.VVIP, 2.VIP, 3.Kelas 1, 4.Kelas 2, 5.Kelas 3, 6.ICCU, 7.ICU, 8.Diatas Kelas 1'],
                            ['klsRawat.pembiayaan', '1. Pribadi, 2. Pemberi Kerja, 3. Asuransi Kesehatan Tambahan (jika naik kelas)'],
                            ['klsRawat.penanggungJawab', 'Contoh: jika pembiayaan 1 maka penanggungJawab = "Pribadi"'],
                            ['jaminan.lakaLantas', '0: Bukan KLL [BKLL], 1: KLL bukan KK [BKK], 2: KLL & KK, 3: KK'],
                            ['jaminan.noLP', 'No. Laporan Polisi (LP)'],
                            ['tujuanKunj', '0: Normal, 1: Prosedur, 2: Konsul Dokter'],
                            ['flagProcedure', '0: Prosedur Tidak Berkelanjutan, 1: Prosedur dan Terapi Berkelanjutan (diisi "" jika tujuanKunj = "0")'],
                            ['kdPenunjang', '1:Radioterapi, 2:Kemoterapi, 3:Rehab Medik, 4:Rehab Psikososial, 5:Transfusi, 6:Gigi, 7:Lab, 8:USG, 9:Farmasi, 10:Lain, 11:MRI, 12:HEMODIALISA'],
                            ['assesmentPel', '1:Poli spesialis tdk tersedia H-1, 2:Jam Poli berakhir H-1, 3:Dokter tdk praktek H-1, 4:Atas Instruksi RS, 5:Tujuan Kontrol'],
                            ['dpjpLayan', 'Kode dokter DPJP layan — tidak diisi jika jnsPelayanan = "1" (Rawat Inap)'],
                        ],
                    ],
                ],
                'request'      => <<<'JSON'
{
  "request": {
    "t_sep": {
      "noKartu": "0001105689835",
      "tglSep": "2021-07-30",
      "ppkPelayanan": "0301R011",
      "jnsPelayanan": "1",
      "klsRawat": {
        "klsRawatHak": "2",
        "klsRawatNaik": "1",
        "pembiayaan": "1",
        "penanggungJawab": "Pribadi"
      },
      "noMR": "MR9835",
      "rujukan": {
        "asalRujukan": "2",
        "tglRujukan": "2021-07-23",
        "noRujukan": "RJKMR9835001",
        "ppkRujukan": "0301R011"
      },
      "catatan": "testinsert RI",
      "diagAwal": "E10",
      "poli": { "tujuan": "", "eksekutif": "0" },
      "cob": { "cob": "0" },
      "katarak": { "katarak": "0" },
      "jaminan": {
        "lakaLantas": "0",
        "noLP": "12345",
        "penjamin": {
          "tglKejadian": "",
          "keterangan": "",
          "suplesi": {
            "suplesi": "0",
            "noSepSuplesi": "",
            "lokasiLaka": { "kdPropinsi": "", "kdKabupaten": "", "kdKecamatan": "" }
          }
        }
      },
      "tujuanKunj": "0",
      "flagProcedure": "",
      "kdPenunjang": "",
      "assesmentPel": "",
      "skdp": { "noSurat": "0301R0110721K000021", "kodeDPJP": "31574" },
      "dpjpLayan": "",
      "noTelp": "081111111101",
      "user": "Coba Ws"
    }
  }
}
JSON,
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "sep": {
      "assestmenPel": "1",
      "catatan": "testinsert RJ",
      "diagnosa": "A15 - Respiratory tuberculosis, bacteriologically and histologically confirmed",
      "flagProcedure": "",
      "informasi": { "dinsos": null, "eSEP": "True", "noSKTM": null, "prolanisPRB": null },
      "jnsPelayanan": "R.Jalan",
      "kdPenunjang": "",
      "kdPoli": "INT",
      "kelasRawat": "-",
      "noRujukan": "0050B1070223P000004",
      "noSep": "0301R0010323V000039",
      "penjamin": "-",
      "peserta": {
        "asuransi": "-", "hakKelas": "Kelas 3", "jnsPeserta": "PBI (APBN)",
        "kelamin": "Perempuan", "nama": "ARSTNUU", "noKartu": "0002802875185",
        "noMr": "MR5185", "tglLahir": "1944-02-24"
      },
      "poli": "PENYAKIT DALAM",
      "poliEksekutif": "Tidak",
      "tglSep": "2023-03-30",
      "tujuanKunj": "2"
    }
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-sep-20-update',
                'code'         => '3.10.7',
                'title'        => 'Update SEP 2.0',
                'method'       => 'PUT',
                'url'          => '{BASE URL}/{Service Name}/SEP/2.0/update',
                'summary'      => 'Memperbarui data SEP versi 2.0.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'badges'       => ['New'],
                'request'      => <<<'JSON'
{
  "request": {
    "t_sep": {
      "noSep": "0301R0110521V000037",
      "klsRawat": { "klsRawatHak": "3", "klsRawatNaik": "", "pembiayaan": "", "penanggungJawab": "" },
      "noMR": "00469120",
      "catatan": "",
      "diagAwal": "E10",
      "poli": { "tujuan": "IGD", "eksekutif": "0" },
      "cob": { "cob": "0" },
      "katarak": { "katarak": "0" },
      "jaminan": {
        "lakaLantas": "0",
        "penjamin": {
          "tglKejadian": "",
          "keterangan": "",
          "suplesi": {
            "suplesi": "0",
            "noSepSuplesi": "",
            "lokasiLaka": { "kdPropinsi": "", "kdKabupaten": "", "kdKecamatan": "" }
          }
        }
      },
      "dpjpLayan": "46",
      "noTelp": "08522038363",
      "user": "Cobaws"
    }
  }
}
JSON,
                'response'     => <<<'JSON'
{ "metaData": { "code": "200", "message": "Sukses" }, "response": "1101R0070420V000017" }
JSON,
            ],
            [
                'id'           => 'vclaim-sep-20-delete',
                'code'         => '3.10.8',
                'title'        => 'Delete SEP 2.0',
                'method'       => 'DELETE',
                'url'          => '{BASE URL}/{Service Name}/SEP/2.0/delete',
                'summary'      => 'Menghapus SEP versi 2.0.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'badges'       => ['New'],
                'request'      => <<<'JSON'
{ "request": { "t_sep": { "noSep": "0301R0011017V000007", "user": "Coba Ws" } } }
JSON,
                'response'     => <<<'JSON'
{ "metaData": { "code": "200", "message": "OK" }, "response": "0301R0011017V000007" }
JSON,
            ],
            [
                'id'           => 'vclaim-sep-suplesi-jr',
                'code'         => '3.10.9',
                'group_label'  => 'Potensi Suplesi Jasa Raharja',
                'title'        => 'Suplesi Jasa Raharja',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/sep/JasaRaharja/Suplesi/{Parameter 1}/tglPelayanan/{Parameter 2}',
                'summary'      => 'Pencarian data potensi SEP sebagai Suplesi Jasa Raharja.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'No. Kartu Peserta', 'example' => '0001105689835'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Tgl. Pelayanan/SEP (yyyy-mm-dd)', 'example' => '2018-08-08'],
                ],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "jaminan": [
      {
        "noRegister": "1234",
        "noSep": "0301R0110818V000008",
        "noSepAwal": "0301R0110818V000008",
        "noSuratJaminan": "-",
        "tglKejadian": "2018-08-06",
        "tglSep": "2018-08-08"
      },
      {
        "noRegister": "44222",
        "noSep": "0301R0110818V000018",
        "noSepAwal": "0301R0110818V000008",
        "noSuratJaminan": "-",
        "tglKejadian": "2018-08-06",
        "tglSep": "2018-08-08"
      }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-sep-kll-induk',
                'code'         => '3.10.10',
                'title'        => 'Data Induk Kecelakaan',
                'method'       => 'GET',
                'url'          => '{Base URL}/{Service Name}/sep/KllInduk/List/{Parameter 1}',
                'summary'      => 'Pencarian data SEP Induk Kecelakaan Lalu Lintas.',
                'content_type' => 'application/json; charset=utf-8',
                'format'       => 'JSON',
                'badges'       => ['New', 'Perlu Dekripsi'],
                'params'       => [['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'No. Kartu Peserta', 'example' => '0001105689835']],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Ok" },
  "response": {
    "list": [
      {
        "noSEP": "0301R0110421V000439",
        "tglKejadian": "2021-04-16",
        "ppkPelSEP": "0301R011",
        "kdProp": "14", "kdKab": "0200", "kdKec": "6122",
        "ketKejadian": "kll",
        "noSEPSuplesi": "0301R0110421V000435, 0301R0110421V000436, 0301R0110421V000437, 0301R0110421V000438"
      },
      {
        "noSEP": "1111R0010421V001672",
        "tglKejadian": "2021-04-14",
        "ppkPelSEP": "1111R001",
        "kdProp": "10", "kdKab": "0115", "kdKec": "1192",
        "ketKejadian": "KLL",
        "noSEPSuplesi": null
      }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-sep-pengajuan',
                'code'         => '3.10.11',
                'group_label'  => 'Approval Penjaminan SEP',
                'title'        => 'Pengajuan SEP',
                'method'       => 'POST',
                'url'          => '{BASE URL}/{Service Name}/Sep/pengajuanSEP',
                'summary'      => 'Pengajuan SEP Backdate atau Pengajuan Fingerprint.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'request'      => <<<'JSON'
{
  "request": {
    "t_sep": {
      "noKartu": "0001300759569",
      "tglSep": "2021-03-26",
      "jnsPelayanan": "1",
      "jnsPengajuan": "2",
      "keterangan": "Hari libur",
      "user": "Coba Ws"
    }
  }
}
JSON,
                'request_spec' => <<<'TEXT'
"noKartu"      : {nomor kartu BPJS}
"tglSep"       : {tanggal penerbitan sep format yyyy-mm-dd}
"jnsPelayanan" : {1. R.Inap, 2. R.Jalan}
"jnsPengajuan" : {1. pengajuan backdate, 2. pengajuan finger print}
"keterangan"   : {keterangan}
"user"         : {user pemakai}
TEXT,
                'response'     => <<<'JSON'
{ "metadata": { "code": "200", "message": "OK" }, "response": "0003814312013" }
JSON,
            ],
            [
                'id'           => 'vclaim-sep-approval',
                'code'         => '3.10.12',
                'title'        => 'Approval Pengajuan SEP',
                'method'       => 'POST',
                'url'          => '{BASE URL}/{Service Name}/Sep/aprovalSEP',
                'summary'      => 'Approval Pengajuan SEP (backdate / fingerprint).',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'request'      => [
                    [
                        'label' => 'Dengan jnsPengajuan',
                        'json'  => <<<'JSON'
{
  "request": {
    "t_sep": {
      "noKartu": "0003814312013",
      "tglSep": "2017-10-26",
      "jnsPelayanan": "1",
      "jnsPengajuan": "1",
      "keterangan": "Hari libur",
      "user": "Coba Ws"
    }
  }
}
JSON,
                    ],
                    [
                        'label' => 'Default Backdate (tanpa jnsPengajuan)',
                        'json'  => <<<'JSON'
{
  "request": {
    "t_sep": {
      "noKartu": "0003814312013",
      "tglSep": "2017-10-26",
      "jnsPelayanan": "1",
      "keterangan": "Hari libur",
      "user": "Coba Ws"
    }
  }
}
JSON,
                    ],
                ],
                'response'     => <<<'JSON'
{ "metadata": { "code": "200", "message": "OK" }, "response": "0003814312013" }
JSON,
                'notes'        => ['Tanpa parameter jnsPengajuan, maka default jnsPengajuan="1" (Approval SEP Backdate).'],
            ],
            [
                'id'           => 'vclaim-sep-persetujuan-list',
                'code'         => '3.10.13',
                'title'        => 'List Data Persetujuan SEP',
                'method'       => 'GET',
                'url'          => '{BASE URL}/{Service Name}/Sep/persetujuanSEP/list/bulan/{Parameter 1}/tahun/{Parameter 2}',
                'summary'      => 'Get List Data Persetujuan SEP per bulan dan tahun.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'badges'       => ['New', 'Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Bulan (1-12)', 'example' => '11'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Tahun', 'example' => '2021'],
                ],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "list": [
      {
        "noKartu": "0002039003212",
        "nama": "MARTA SENTANA",
        "tglsep": "2021-11-23",
        "jnspelayanan": "RJ",
        "persetujuan": "Pengajuan",
        "status": "Tgl.SEP Backdate"
      }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-sep-updtglplg',
                'code'         => '3.10.14',
                'group_label'  => 'Update Tgl Pulang SEP',
                'title'        => 'Update Tanggal Pulang',
                'method'       => 'PUT',
                'url'          => '{BASE URL}/{Service Name}/Sep/updtglplg',
                'summary'      => 'Update tanggal pulang SEP versi 1.1.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'request'      => <<<'JSON'
{
  "request": {
    "t_sep": {
      "noSep": "0301R00105160000569",
      "tglPlg": "2016-06-12 09:00:00",
      "ppkPelayanan": "0301R001"
    }
  }
}
JSON,
                'request_spec' => <<<'TEXT'
"noSep"        : {Nomor SEP}
"tglPlg"       : {Tanggal Pulang format yyyy-MM-dd hh:mm:ss}
"ppkPelayanan" : {PPK Pelayanan SEP}
TEXT,
                'response'     => <<<'JSON'
{ "metadata": { "code": "200", "message": "OK" }, "response": "0301R00105160000569" }
JSON,
            ],
            [
                'id'           => 'vclaim-sep-updtglplg-20',
                'code'         => '3.10.15',
                'title'        => 'Update Tanggal Pulang 2.0',
                'method'       => 'PUT',
                'url'          => '{BASE URL}/{Service Name}/SEP/2.0/updtglplg',
                'summary'      => 'Update tanggal pulang SEP 2.0 dengan status pulang & keterangan meninggal.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'badges'       => ['New'],
                'request'      => <<<'JSON'
{
  "request": {
    "t_sep": {
      "noSep": "0301R0110121V000829",
      "statusPulang": "4",
      "noSuratMeninggal": "325/K/KMT/X/2021",
      "tglMeninggal": "2021-02-10",
      "tglPulang": "2021-02-14",
      "noLPManual": "",
      "user": "coba"
    }
  }
}
JSON,
                'request_spec' => <<<'TEXT'
"statusPulang"     : {1: Atas Persetujuan Dokter, 3: Atas Permintaan Sendiri, 4: Meninggal, 5: Lain-lain}
"noSuratMeninggal" : {diisi jika statusPulang 4, selain itu kosong}
"tglMeninggal"     : {diisi jika statusPulang 4, selain itu kosong. format yyyy-MM-dd}
"tglPulang"        : {format yyyy-MM-dd}
"noLPManual"       : {diisi jika SEP-nya adalah KLL}
"user"             : {user}
TEXT,
                'response'     => <<<'JSON'
{ "metaData": { "code": "200", "message": "Ok" }, "response": null }
JSON,
            ],
            [
                'id'           => 'vclaim-sep-updtglplg-list',
                'code'         => '3.10.16',
                'title'        => 'List Data Update Tanggal Pulang',
                'method'       => 'GET',
                'url'          => '{BASE URL}/{Service Name}/Sep/updtglplg/list/bulan/{Parameter 1}/tahun/{Parameter 2}/{Parameter 3}',
                'summary'      => 'Get List Data Update Tanggal Pulang SEP.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'badges'       => ['New', 'Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'Parameter 1', 'in' => 'path', 'desc' => 'Bulan (1-12)', 'example' => '12'],
                    ['name' => 'Parameter 2', 'in' => 'path', 'desc' => 'Tahun', 'example' => '2021'],
                    ['name' => 'Parameter 3', 'in' => 'path', 'desc' => 'Filter (apabila dikosongkan menampilkan semua data pada bulan & tahun pilihan)', 'example' => ''],
                ],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Sukses" },
  "response": {
    "list": [
      {
        "noSep": "0138R0221221V000032",
        "noSepUpdating": "0112R0761221V000014",
        "jnsPelayanan": "1",
        "ppkTujuan": "0138R022",
        "noKartu": "0002047251712",
        "nama": "SURIP",
        "tglSep": "2021-12-13",
        "tglPulang": "2021-12-15",
        "status": "",
        "tglMeninggal": "",
        "noSurat": "",
        "keterangan": "3.1.Peserta NoKa 0002047251712 telah mendapat Pelayanan R.Inap pada tgl. 13/12/2021 dan belum dipulangkan di RS CITRA MEDIKA DEPOK Dgn No.SEP 0138R0221221V000032",
        "user": "AdminUtam"
      }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-sep-inacbg',
                'code'         => '3.10.17',
                'group_label'  => 'Integrasi SEP dan INA-CBG',
                'title'        => 'Integrasi SEP dengan INA-CBG',
                'method'       => 'GET',
                'url'          => '{BASE URL}/{Service Name}/sep/cbg/{parameter}',
                'summary'      => 'Pencarian No. SEP untuk Aplikasi INA-CBG 4.1.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'XML',
                'badges'       => ['XML'],
                'params'       => [['name' => 'parameter', 'in' => 'path', 'desc' => 'Nomor SEP', 'example' => '0301R00105160000569']],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "OK" },
  "response": {
    "pesertasep": {
      "kelamin": "P",
      "klsRawat": "3",
      "nama": "ANNA MIKRAD BA.",
      "noKartuBpjs": "0000001112958",
      "noMr": "0",
      "noRujukan": "222",
      "tglLahir": "1960-01-26",
      "tglPelayanan": "2016-09-22",
      "tktPelayanan": "2"
    }
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-sep-internal-get',
                'code'         => '3.10.18',
                'group_label'  => 'SEP Internal',
                'title'        => 'Data SEP Internal',
                'method'       => 'GET',
                'url'          => '{BASE URL}/{Service Name}/SEP/Internal/{parameter 1}',
                'summary'      => 'Melihat daftar rujukan SEP Internal dari nomor SEP utama.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'badges'       => ['New', 'Perlu Dekripsi'],
                'params'       => [['name' => 'parameter 1', 'in' => 'path', 'desc' => 'Nomor SEP (19 digit)', 'example' => '0905R0031020V000397']],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "OK" },
  "response": {
    "count": "3",
    "list": [
      {
        "tujuanrujuk": "SAR",
        "nmtujuanrujuk": "SARAF",
        "nmpoliasal": "PENYAKIT DALAM",
        "tglrujukinternal": "2020-11-19",
        "nosep": "0905R0031020V000397",
        "nosepref": "0905R0031120V004160",
        "ppkpelsep": "0905R003",
        "nokapst": "0000038761391",
        "tglsep": "2020-10-02",
        "nosurat": "0905R0031120N000922",
        "flaginternal": "0",
        "kdpoliasal": "0000038761391",
        "kdpolituj": "SAR",
        "kdpenunjang": "0",
        "nmpenunjang": null,
        "diagppk": "I15",
        "kddokter": "24271",
        "nmdokter": "dr. Nurhayana Lubis, Sp.S",
        "flagprosedur": null,
        "opsikonsul": "1",
        "flagsep": "False",
        "fuser": "0905R003_anhar",
        "fdate": "2020-11-19",
        "nmdiag": "Secondary hypertension"
      }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-sep-internal-delete',
                'code'         => '3.10.19',
                'title'        => 'Hapus SEP Internal',
                'method'       => 'DELETE',
                'url'          => '{BASE URL}/{Service Name}/SEP/Internal/delete',
                'summary'      => 'Menghapus SEP Internal.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'badges'       => ['New'],
                'request'      => <<<'JSON'
{
  "request": {
    "t_sep": {
      "noSep": "0301R0110421V000385",
      "noSurat": "0301R0110421N000088",
      "tglRujukanInternal": "2021-04-11",
      "kdPoliTuj": "PAR",
      "user": "Coba Ws"
    }
  }
}
JSON,
                'request_spec' => <<<'TEXT'
"noSep"              : {nosep}
"noSurat"            : {nosurat}
"tglRujukanInternal" : {format yyyy-MM-dd}
"kdPoliTuj"          : {kdPoli, 3 digit}
"user"               : {user}
TEXT,
                'response'     => <<<'JSON'
{ "metaData": { "code": "200", "message": "OK" }, "response": "0301R0011017V000007" }
JSON,
            ],
            [
                'id'           => 'vclaim-sep-fp-get',
                'code'         => '3.10.20',
                'group_label'  => 'Finger Print',
                'title'        => 'Get Finger Print',
                'method'       => 'GET',
                'url'          => '{BASE URL}/{Service Name}/SEP/FingerPrint/Peserta/{parameter1}/TglPelayanan/{parameter2}',
                'summary'      => 'Pencarian status validasi fingerprint peserta pada tanggal pelayanan.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'parameter1', 'in' => 'path', 'desc' => 'Nomor Kartu Peserta', 'example' => '0001244842648'],
                    ['name' => 'parameter2', 'in' => 'path', 'desc' => 'Tanggal Pelayanan (yyyy-MM-dd)', 'example' => '2020-01-21'],
                ],
                'response'     => [
                    [
                        'label' => 'Sudah Validasi (kode: 1)',
                        'json'  => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Ok" },
  "response": {
    "kode": "1",
    "status": "Peserta telah melakukan validasi finger print pada tanggal 2020-01-21"
  }
}
JSON,
                    ],
                    [
                        'label' => 'Belum Validasi (kode: 0)',
                        'json'  => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Ok" },
  "response": {
    "kode": "0",
    "status": "Peserta belum melakukan validasi finger print"
  }
}
JSON,
                    ],
                ],
            ],
            [
                'id'           => 'vclaim-sep-fp-list',
                'code'         => '3.10.21',
                'title'        => 'Get List Finger Print',
                'method'       => 'GET',
                'url'          => '{BASE URL}/{Service Name}/SEP/FingerPrint/List/Peserta/TglPelayanan/{parameter}',
                'summary'      => 'Daftar peserta yang telah melakukan validasi fingerprint pada tanggal pelayanan.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [['name' => 'parameter', 'in' => 'path', 'desc' => 'Tanggal Pelayanan (yyyy-MM-dd)', 'example' => '2020-01-21']],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Ok" },
  "response": {
    "list": [
      { "noKartu": "0001244842648", "noSEP": "0301R0110120V009210" },
      { "noKartu": "0001244856813", "noSEP": "0301R0110120V009041" },
      { "noKartu": "0001244957229", "noSEP": "0301R0110120V009213" }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-sep-random-question',
                'code'         => '3.10.22',
                'group_label'  => 'Random Question',
                'title'        => 'Get Random Question',
                'method'       => 'GET',
                'url'          => '{BASE URL}/{Service Name}/SEP/FingerPrint/randomquestion/faskesterdaftar/nokapst/{parameter1}/tglsep/{parameter2}',
                'summary'      => 'Menampilkan pilihan Random Question faskes terdaftar untuk verifikasi alternatif fingerprint.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'badges'       => ['Perlu Dekripsi'],
                'params'       => [
                    ['name' => 'parameter1', 'in' => 'path', 'desc' => 'Nomor Kartu Peserta', 'example' => '0002340532179'],
                    ['name' => 'parameter2', 'in' => 'path', 'desc' => 'Tanggal Pelayanan (yyyy-MM-dd)', 'example' => '2023-03-06'],
                ],
                'response'     => <<<'JSON'
{
  "metaData": { "code": "200", "message": "Ok" },
  "response": {
    "faskes": [
      { "kode": "0177B030", "nama": "Klinik Citra Madina" },
      { "kode": "21061801", "nama": "DAMAU" },
      { "kode": "01031201", "nama": "PEUKAN BADA" }
    ]
  }
}
JSON,
            ],
            [
                'id'           => 'vclaim-sep-random-answer',
                'code'         => '3.10.23',
                'title'        => 'Post Random Answer',
                'method'       => 'POST',
                'url'          => '{BASE URL}/{Service Name}/SEP/FingerPrint/randomanswer',
                'summary'      => 'Mengirimkan jawaban Random Question untuk validasi peserta.',
                'content_type' => 'Application/x-www-form-urlencoded',
                'format'       => 'JSON',
                'request'      => <<<'JSON'
{
  "request": {
    "t_sep": {
      "noKartu": "0002340532179",
      "tglSep": "2023-03-06",
      "jenPel": "1",
      "ppkPelSep": "0301R001",
      "tglLahir": "",
      "ppkPst": "09030300",
      "user": "user"
    }
  }
}
JSON,
                'response'     => <<<'JSON'
{ "metaData": { "code": "200", "message": "Sukses" }, "response": "False" }
JSON,
                'notes'        => ['response: "True" jika jawaban benar, "False" jika jawaban salah.'],
            ],
        ],
    ],
];
