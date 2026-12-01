<?php
declare(strict_types=1);

$part1 = require __DIR__ . '/pcare_part1.php';
$part2 = require __DIR__ . '/pcare_part2.php';

return [
    'id'          => 'pcare',
    'section_num' => '6',
    'name'        => 'PCare (FKTP)',
    'tagline'     => 'Bridging Puskesmas/Klinik: Pendaftaran, Kunjungan, Obat, Tindakan, MCU, Prolanis, Rujukan & Skrining.',
    'icon'        => 'stethoscope',
    'accent'      => '#0D9488',
    'base_url'    => 'https://apijkn-dev.bpjs-kesehatan.go.id/pcare-rest-dev',
    'auth_type'   => 'hmac_pcare',
    'auth_label'  => 'HMAC-SHA256 + X-authorization',
    'pages'       => array_merge($part1, $part2),
];
