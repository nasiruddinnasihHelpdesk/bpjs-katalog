<?php
declare(strict_types=1);

$part1 = require __DIR__ . '/vclaim_part1.php';
$part2 = require __DIR__ . '/vclaim_part2.php';

return [
    'id'          => 'vclaim',
    'section_num' => '3',
    'name'        => 'VClaim (FKRTL)',
    'tagline'     => 'Bridging SEP, Rujukan, Rencana Kontrol/SPRI, PRB, LPK, Monitoring, dan Referensi Rumah Sakit.',
    'icon'        => 'hospital',
    'accent'      => '#0066B3',
    'base_url'    => 'https://apijkn-dev.bpjs-kesehatan.go.id/vclaim-rest-dev',
    'auth_type'   => 'hmac',
    'auth_label'  => 'HMAC-SHA256 + AES/LZ-String',
    'pages'       => array_merge($part1, $part2),
];
