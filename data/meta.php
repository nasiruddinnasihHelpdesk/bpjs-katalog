<?php
declare(strict_types=1);

return [
    'title'       => 'Katalog Web Service BPJS Kesehatan — Trust Mark',
    'short_title' => 'BPJS Trust Mark',
    'subtitle'    => 'Rangkuman lengkap seluruh katalog Web Service pada aplikasi BPJS Kesehatan Trust Mark (dvlp.bpjs-kesehatan.go.id:8888/trust-mark), mencakup 50 halaman katalog dari 8 kelompok layanan.',
    'source_host' => 'dvlp.bpjs-kesehatan.go.id:8888/trust-mark',
    'updated_at'  => '19 Agustus 2026',
    'environment' => 'Development',
    'base_urls'   => [
        [
            'service'   => 'VClaim',
            'group_id'  => 'vclaim',
            'url'       => 'https://apijkn-dev.bpjs-kesehatan.go.id/vclaim-rest-dev',
            'auth'      => 'HMAC-SHA256 + user_key',
            'encrypted' => true,
        ],
        [
            'service'   => 'Antrean RS',
            'group_id'  => 'antrean-rs',
            'url'       => 'https://apijkn-dev.bpjs-kesehatan.go.id/antreanrs_dev',
            'auth'      => 'HMAC-SHA256 / x-token (WS RS)',
            'encrypted' => true,
        ],
        [
            'service'   => 'Antrean FKTP',
            'group_id'  => 'antrean-fktp',
            'url'       => 'https://apijkn-dev.bpjs-kesehatan.go.id/antreanfktp_dev',
            'auth'      => 'HMAC-SHA256 / x-token (WS FKTP)',
            'encrypted' => true,
        ],
        [
            'service'   => 'Apotek',
            'group_id'  => 'apotek',
            'url'       => 'https://apijkn-dev.bpjs-kesehatan.go.id/apotek-rest-dev',
            'auth'      => 'HMAC-SHA256 + user_key',
            'encrypted' => true,
        ],
        [
            'service'   => 'PCare',
            'group_id'  => 'pcare',
            'url'       => 'https://apijkn-dev.bpjs-kesehatan.go.id/pcare-rest-dev',
            'auth'      => 'HMAC-SHA256 + X-authorization (Base64) + user_key',
            'encrypted' => true,
        ],
        [
            'service'   => 'iCare JKN',
            'group_id'  => 'icare',
            'url'       => 'https://apijkn-dev.bpjs-kesehatan.go.id/ihs_dev',
            'auth'      => 'HMAC-SHA256 (+ X-authorization utk FKTP) + user_key',
            'encrypted' => true,
        ],
        [
            'service'   => 'eRekamMedis',
            'group_id'  => 'icare',
            'url'       => 'https://apijkn-dev.bpjs-kesehatan.go.id/erekammedis_dev',
            'auth'      => 'HMAC-SHA256 + GZip & AES-256-CBC (dataMR)',
            'encrypted' => true,
        ],
    ],
    'general_notes' => [
        [
            'title' => 'Autentikasi',
            'icon'  => 'shield',
            'text'  => 'Sebagian besar WS BPJS memakai header X-cons-id, X-timestamp, X-signature (HMAC-SHA256), dan user_key. PCare & i-Care FKTP menambahkan X-authorization (Base64). WS Antrean yang dibuat RS/FKTP memakai x-token + x-username.',
        ],
        [
            'title' => 'Enkripsi Response',
            'icon'  => 'lock',
            'text'  => 'Response VClaim, PCare, i-Care, dan sebagian Antrean dikembalikan dalam bentuk terkompresi (Lz-string) + terenkripsi (AES-256 CBC / SHA-256) dengan key consid + conspwd + timestamp request.',
        ],
        [
            'title' => 'Metadata Code',
            'icon'  => 'code',
            'text'  => 'Umumnya 200 = Sukses, 201 = Gagal atau Created (tergantung service). Pada WS Antrean, 202 = Pasien Baru (memicu Mobile JKN memanggil WS Info Pasien Baru).',
        ],
        [
            'title' => 'Placeholder URL',
            'icon'  => 'link',
            'text'  => 'Placeholder {Base URL} dan {Service Name} mengikuti tabel Base URL Development di §1. Gunakan toggle "Resolve URL" di header katalog untuk melihat URL lengkap siap pakai.',
        ],
    ],
];
