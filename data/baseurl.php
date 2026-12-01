<?php
declare(strict_types=1);

return [
    'id'          => 'base-url',
    'section_num' => '1',
    'name'        => 'Base URL',
    'tagline'     => 'Base URL Web Service lingkungan Development & catatan umum integrasi.',
    'icon'        => 'globe',
    'accent'      => '#007A4D',
    'base_url'    => 'https://apijkn-dev.bpjs-kesehatan.go.id',
    'auth_type'   => 'hmac',
    'auth_label'  => 'HMAC-SHA256 / Base64 / Token',
    'pages'       => [
        [
            'id'      => 'development',
            'code'    => '1',
            'title'   => 'Base URL Web Service (Development)',
            'type'    => 'baseurl',
            'summary' => 'Daftar lengkap Base URL untuk seluruh layanan API BPJS Kesehatan Trust Mark pada lingkungan Development beserta ringkasan autentikasi & enkripsi.',
            'tables'  => [
                [
                    'title'   => 'Daftar Base URL Development',
                    'columns' => ['Layanan', 'Base URL', 'Mekanisme Autentikasi'],
                    'rows'    => [
                        ['VClaim', 'https://apijkn-dev.bpjs-kesehatan.go.id/vclaim-rest-dev', 'X-cons-id, X-timestamp, X-signature, user_key'],
                        ['Antrean RS', 'https://apijkn-dev.bpjs-kesehatan.go.id/antreanrs_dev', 'HMAC-SHA256 (WS BPJS) · x-token + x-username (WS RS)'],
                        ['Antrean FKTP', 'https://apijkn-dev.bpjs-kesehatan.go.id/antreanfktp_dev', 'HMAC-SHA256 (WS BPJS) · x-token + x-username (WS FKTP)'],
                        ['Apotek', 'https://apijkn-dev.bpjs-kesehatan.go.id/apotek-rest-dev', 'X-cons-id, X-timestamp, X-signature, user_key'],
                        ['PCare', 'https://apijkn-dev.bpjs-kesehatan.go.id/pcare-rest-dev', 'X-cons-id, X-timestamp, X-signature, X-authorization (Base64), user_key'],
                        ['iCare JKN', 'https://apijkn-dev.bpjs-kesehatan.go.id/ihs_dev', 'HMAC-SHA256 (+ X-authorization untuk FKTP), user_key'],
                        ['eRekamMedis', 'https://apijkn-dev.bpjs-kesehatan.go.id/erekammedis_dev', 'HMAC-SHA256 + GZip & AES-256-CBC untuk dataMR'],
                    ],
                ],
            ],
            'blocks' => [
                [
                    'kind'  => 'info',
                    'title' => 'Autentikasi & Header Umum',
                    'body'  => 'Sebagian besar WS BPJS memakai header X-cons-id, X-timestamp, X-signature (HMAC-SHA256), dan user_key. PCare & i-Care FKTP menambahkan X-authorization (Base64 dari username:password:kdAplikasi). WS Antrean yang dibuat RS/FKTP memakai x-token + x-username.',
                ],
                [
                    'kind'  => 'warning',
                    'title' => 'Enkripsi & Kompresi Response',
                    'body'  => 'Response VClaim, PCare, i-Care, dan sebagian Antrean dikembalikan dalam bentuk terkompresi (Lz-string) + terenkripsi (AES-256 CBC / SHA-256) dengan key consid + conspwd + timestamp request.',
                ],
                [
                    'kind'  => 'tip',
                    'title' => 'Metadata Code Standar',
                    'body'  => 'Umumnya 200 = Sukses, 201 = Gagal atau Created (tergantung service). Pada WS Antrean, kode 202 menandakan Pasien Baru sehingga Mobile JKN akan memanggil endpoint Info Pasien Baru.',
                ],
            ],
            'endpoints' => [],
        ],
    ],
];
