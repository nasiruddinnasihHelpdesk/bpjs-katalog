<?php
declare(strict_types=1);

require_once __DIR__ . '/src/LZString.php';
require_once __DIR__ . '/src/CryptoHelper.php';
require_once __DIR__ . '/src/CatalogRepository.php';

use BpjsKatalog\CatalogRepository;
use BpjsKatalog\CryptoHelper;

header('X-Content-Type-Options: nosniff');

$action = (string) ($_GET['action'] ?? $_POST['action'] ?? '');
$repo = new CatalogRepository(__DIR__ . '/data');

/**
 * Helper to output JSON response and exit.
 *
 * @param array<string, mixed> $payload
 */
function respondJson(array $payload, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Parse JSON request body or fallback to $_POST.
 *
 * @return array<string, mixed>
 */
function readInput(): array
{
    $raw = file_get_contents('php://input');
    if (is_string($raw) && trim($raw) !== '') {
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            return $decoded;
        }
    }
    return $_POST;
}

switch ($action) {
    case 'stats':
        respondJson([
            'ok'    => true,
            'stats' => $repo->getStats(),
        ]);

    case 'search':
        $q = (string) ($_GET['q'] ?? '');
        $method = isset($_GET['method']) && $_GET['method'] !== '' ? (string) $_GET['method'] : null;
        $group = isset($_GET['group']) && $_GET['group'] !== '' ? (string) $_GET['group'] : null;
        respondJson([
            'ok'      => true,
            'query'   => $q,
            'results' => $repo->search($q, $method, $group, 50),
        ]);

    case 'export_postman':
        $groupId = isset($_GET['group']) && $_GET['group'] !== '' ? (string) $_GET['group'] : null;
        $collection = $repo->exportPostmanCollection($groupId);
        $slug = $groupId ? preg_replace('/[^a-z0-9\-_]/i', '', $groupId) : 'all';
        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename="bpjs-trustmark-' . $slug . '-postman-v2.1.json"');
        echo json_encode($collection, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        exit;

    case 'generate_signature':
        $in = readInput();
        $consId = trim((string) ($in['cons_id'] ?? ''));
        $secretKey = (string) ($in['secret_key'] ?? '');
        $timestamp = isset($in['timestamp']) ? (string) $in['timestamp'] : null;
        $userKey = isset($in['user_key']) ? (string) $in['user_key'] : null;
        $username = isset($in['username']) ? (string) $in['username'] : null;
        $password = isset($in['password']) ? (string) $in['password'] : null;
        $kdAplikasi = trim((string) ($in['kd_aplikasi'] ?? '095')) ?: '095';

        if ($consId === '' || $secretKey === '') {
            respondJson(['ok' => false, 'error' => 'Consumer ID dan Consumer Secret wajib diisi.'], 422);
        }

        $result = CryptoHelper::generateSignature(
            $consId,
            $secretKey,
            $timestamp,
            $userKey,
            $username,
            $password,
            $kdAplikasi
        );

        respondJson(['ok' => true, 'data' => $result]);

    case 'decrypt':
        $in = readInput();
        $cipher = trim((string) ($in['cipher'] ?? ''));
        $customKey = trim((string) ($in['custom_key'] ?? ''));
        $consId = trim((string) ($in['cons_id'] ?? ''));
        $secretKey = (string) ($in['secret_key'] ?? '');
        $timestamp = trim((string) ($in['timestamp'] ?? ''));

        $key = $customKey !== '' ? $customKey : ($consId . $secretKey . $timestamp);
        if ($key === '' || $cipher === '') {
            respondJson(['ok' => false, 'error' => 'Key (Cons-ID + Secret + Timestamp) dan teks terenkripsi wajib diisi.'], 422);
        }

        $res = CryptoHelper::decryptResponse($key, $cipher);
        respondJson($res, $res['ok'] ? 200 : 400);

    case 'encrypt_demo':
        $in = readInput();
        $plain = (string) ($in['plaintext'] ?? '');
        $consId = trim((string) ($in['cons_id'] ?? '12345'));
        $secretKey = (string) ($in['secret_key'] ?? 'secretkey');
        $timestamp = trim((string) ($in['timestamp'] ?? '')) ?: CryptoHelper::utcTimestamp();

        if ($plain === '') {
            $plain = json_encode([
                'peserta' => [
                    'noKartu' => '0011336526592',
                    'nama'    => 'TRI M',
                    'statusPeserta' => ['kode' => '0', 'keterangan' => 'AKTIF'],
                    'hakKelas'      => ['kode' => '1', 'keterangan' => 'KELAS I'],
                ],
            ], JSON_UNESCAPED_SLASHES);
        }

        $key = $consId . $secretKey . $timestamp;
        $enc = CryptoHelper::encryptResponse($key, (string) $plain);

        respondJson([
            'ok'        => true,
            'cons_id'   => $consId,
            'secret_key' => $secretKey,
            'timestamp' => $timestamp,
            'key_used'  => $key,
            'data'      => $enc,
        ]);

    case 'datamg_encrypt':
        $in = readInput();
        $consId = trim((string) ($in['cons_id'] ?? ''));
        $secretKey = (string) ($in['secret_key'] ?? '');
        $kodeRs = trim((string) ($in['kode_rs'] ?? ''));
        $payload = (string) ($in['payload'] ?? '');
        $mode = (string) ($in['mode'] ?? 'gzip');

        if ($consId === '' || $secretKey === '' || $kodeRs === '' || trim($payload) === '') {
            respondJson(['ok' => false, 'error' => 'Cons-ID, Secret Key, Kode RS, dan JSON HL7 FHIR wajib diisi.'], 422);
        }

        $res = CryptoHelper::encryptMedicalRecord($consId, $secretKey, $kodeRs, $payload, $mode);
        respondJson($res, $res['ok'] ? 200 : 400);

    case 'datamg_decrypt':
        $in = readInput();
        $consId = trim((string) ($in['cons_id'] ?? ''));
        $secretKey = (string) ($in['secret_key'] ?? '');
        $kodeRs = trim((string) ($in['kode_rs'] ?? ''));
        $dataMR = trim((string) ($in['data_mr'] ?? ''));

        if ($consId === '' || $secretKey === '' || $kodeRs === '' || $dataMR === '') {
            respondJson(['ok' => false, 'error' => 'Cons-ID, Secret Key, Kode RS, dan string dataMR wajib diisi.'], 422);
        }

        $res = CryptoHelper::decryptMedicalRecord($consId, $secretKey, $kodeRs, $dataMR);
        respondJson($res, $res['ok'] ? 200 : 400);

    case 'try_endpoint':
        $in = readInput();
        $mode = (string) ($in['mode'] ?? 'simulate');
        $endpointId = trim((string) ($in['endpoint_id'] ?? ''));
        $url = trim((string) ($in['url'] ?? ''));
        $method = strtoupper(trim((string) ($in['method'] ?? 'GET')));
        $contentType = trim((string) ($in['content_type'] ?? 'application/json; charset=utf-8'));
        $body = (string) ($in['body'] ?? '');

        $consId = trim((string) ($in['cons_id'] ?? '743627386'));
        $secretKey = (string) ($in['secret_key'] ?? 'demo-secret-key');
        $userKey = trim((string) ($in['user_key'] ?? 'demo-user-key'));
        $username = trim((string) ($in['username'] ?? ''));
        $password = (string) ($in['password'] ?? '');
        $kdAplikasi = trim((string) ($in['kd_aplikasi'] ?? '095')) ?: '095';
        $xToken = trim((string) ($in['x_token'] ?? ''));
        $xUsername = trim((string) ($in['x_username'] ?? ''));

        $authData = CryptoHelper::generateSignature(
            $consId !== '' ? $consId : '743627386',
            $secretKey !== '' ? $secretKey : 'demo-secret-key',
            null,
            $userKey,
            $username !== '' ? $username : null,
            $password !== '' ? $password : null,
            $kdAplikasi
        );

        $sentHeaders = $authData['headers'];
        $sentHeaders['Content-Type'] = $contentType;
        if ($xToken !== '') {
            $sentHeaders['x-token'] = $xToken;
        }
        if ($xUsername !== '') {
            $sentHeaders['x-username'] = $xUsername;
        }

        // Simulation mode (works offline, demonstrates real BPJS signature & AES+LZ-String wire encryption!)
        if ($mode !== 'live') {
            $found = $endpointId !== '' ? $repo->findEndpoint($endpointId) : null;
            $sampleRaw = '{"metaData":{"code":"200","message":"Sukses"},"response":{"status":"Simulated OK"}}';
            $needsDecrypt = false;
            if ($found !== null) {
                $ep = $found['endpoint'];
                $needsDecrypt = in_array('Perlu Dekripsi', $ep['badges'] ?? [], true);
                if (!empty($ep['response'])) {
                    $sampleRaw = is_array($ep['response'])
                        ? (string) ($ep['response'][0]['json'] ?? $sampleRaw)
                        : (string) $ep['response'];
                }
            }

            $decodedSample = json_decode($sampleRaw, true);
            $wireEnvelope = null;
            if ($needsDecrypt && is_array($decodedSample) && isset($decodedSample['response']) && is_array($decodedSample['response'])) {
                $innerJson = (string) json_encode($decodedSample['response'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                $encryptedWire = CryptoHelper::encryptResponse($authData['decrypt_key'], $innerJson);
                $wireEnvelope = [
                    'metaData' => $decodedSample['metaData'] ?? $decodedSample['metadata'] ?? ['code' => '200', 'message' => 'OK'],
                    'response' => $encryptedWire['cipher_base64'],
                ];
            }

            respondJson([
                'ok'               => true,
                'mode'             => 'simulate',
                'http_status'      => 200,
                'latency_ms'       => random_int(28, 84),
                'request'          => [
                    'method'  => $method,
                    'url'     => $url,
                    'headers' => $sentHeaders,
                    'body'    => $body,
                ],
                'encrypted_wire'   => $wireEnvelope !== null
                    ? json_encode($wireEnvelope, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
                    : null,
                'decrypted_key'    => $needsDecrypt ? $authData['decrypt_key'] : null,
                'response_pretty'  => is_array($decodedSample)
                    ? json_encode($decodedSample, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
                    : $sampleRaw,
            ]);
        }

        // Live HTTP Proxy via PHP cURL (restricted to valid external HTTPS/HTTP targets; blocks loopback/link-local SSRF)
        if ($url === '' || !filter_var($url, FILTER_VALIDATE_URL)) {
            respondJson(['ok' => false, 'error' => 'URL target tidak valid.'], 422);
        }

        $parsed = parse_url($url);
        $scheme = strtolower((string) ($parsed['scheme'] ?? ''));
        $host = strtolower((string) ($parsed['host'] ?? ''));
        if (!in_array($scheme, ['https', 'http'], true) || $host === '') {
            respondJson(['ok' => false, 'error' => 'Hanya protokol HTTP/HTTPS yang diperbolehkan.'], 422);
        }
        if (in_array($host, ['localhost', '127.0.0.1', '::1', '0.0.0.0', '169.254.169.254'], true)) {
            respondJson(['ok' => false, 'error' => 'Alamat loopback/internal diblokir demi keamanan.'], 403);
        }

        $curlHeaders = [];
        foreach ($sentHeaders as $k => $v) {
            $curlHeaders[] = $k . ': ' . $v;
        }

        $ch = curl_init($url);
        if ($ch === false) {
            respondJson(['ok' => false, 'error' => 'Gagal menginisialisasi cURL.'], 500);
        }

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST  => $method,
            CURLOPT_HTTPHEADER     => $curlHeaders,
            CURLOPT_TIMEOUT        => 20,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        if (in_array($method, ['POST', 'PUT', 'DELETE', 'PATCH'], true) && $body !== '') {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        }

        $t0 = microtime(true);
        $rawResp = curl_exec($ch);
        $latencyMs = (int) round((microtime(true) - $t0) * 1000);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        if ($rawResp === false) {
            respondJson([
                'ok'         => false,
                'mode'       => 'live',
                'latency_ms' => $latencyMs,
                'error'      => 'Gagal terhubung ke server BPJS: ' . $curlErr,
                'request'    => [
                    'method'  => $method,
                    'url'     => $url,
                    'headers' => $sentHeaders,
                ],
            ], 502);
        }

        $decoded = json_decode((string) $rawResp, true);
        $autoDecrypted = null;
        if (is_array($decoded) && isset($decoded['response']) && is_string($decoded['response']) && strlen($decoded['response']) > 20) {
            $tryDec = CryptoHelper::decryptResponse($authData['decrypt_key'], $decoded['response']);
            if ($tryDec['ok'] && !empty($tryDec['plaintext'])) {
                $innerDecoded = json_decode((string) $tryDec['plaintext'], true);
                $autoDecrypted = $decoded;
                $autoDecrypted['response'] = (json_last_error() === JSON_ERROR_NONE) ? $innerDecoded : $tryDec['plaintext'];
            }
        }

        respondJson([
            'ok'              => true,
            'mode'            => 'live',
            'http_status'     => $httpCode,
            'latency_ms'      => $latencyMs,
            'request'         => [
                'method'  => $method,
                'url'     => $url,
                'headers' => $sentHeaders,
            ],
            'encrypted_wire'  => $autoDecrypted !== null
                ? json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
                : null,
            'decrypted_key'   => $autoDecrypted !== null ? $authData['decrypt_key'] : null,
            'response_pretty' => $autoDecrypted !== null
                ? json_encode($autoDecrypted, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
                : (is_array($decoded)
                    ? json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
                    : (string) $rawResp),
        ]);

    default:
        respondJson([
            'ok'      => false,
            'error'   => 'Action tidak dikenal.',
            'actions' => ['stats', 'search', 'export_postman', 'generate_signature', 'decrypt', 'encrypt_demo', 'datamg_encrypt', 'datamg_decrypt', 'try_endpoint'],
        ], 400);
}
