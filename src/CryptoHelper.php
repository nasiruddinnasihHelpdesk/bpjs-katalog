<?php
declare(strict_types=1);

namespace BpjsKatalog;

/**
 * Cryptography & Authentication helper for BPJS Kesehatan Web Services.
 * Implements HMAC-SHA256 Signature, PCare/i-Care Base64 Authorization,
 * AES-256-CBC + LZ-String Decryption/Encryption, and e-Rekam Medis GZip + AES-256-CBC.
 */
final class CryptoHelper
{
    public static function utcTimestamp(): string
    {
        return (string) time();
    }

    /**
     * Generate BPJS Trust Mark HMAC-SHA256 signature headers.
     *
     * @return array<string, mixed>
     */
    public static function generateSignature(
        string $consId,
        string $secretKey,
        ?string $timestamp = null,
        ?string $userKey = null,
        ?string $username = null,
        ?string $password = null,
        string $kdAplikasi = '095'
    ): array {
        $tStamp = ($timestamp !== null && trim($timestamp) !== '')
            ? trim($timestamp)
            : self::utcTimestamp();

        $salt = $consId . '&' . $tStamp;
        $rawHmac = hash_hmac('sha256', $salt, $secretKey, true);
        $encodedSignature = base64_encode($rawHmac);

        $headers = [
            'X-cons-id'   => $consId,
            'X-timestamp' => $tStamp,
            'X-signature' => $encodedSignature,
        ];

        if ($userKey !== null && trim($userKey) !== '') {
            $headers['user_key'] = trim($userKey);
        }

        $xAuth = null;
        if ($username !== null && trim($username) !== '' && $password !== null && $password !== '') {
            $xAuth = base64_encode(trim($username) . ':' . $password . ':' . trim($kdAplikasi));
            $headers['X-authorization'] = 'Basic ' . $xAuth;
        }

        return [
            'cons_id'            => $consId,
            'timestamp'          => $tStamp,
            'timestamp_utc_iso'  => gmdate('Y-m-d\TH:i:s\Z', (int) $tStamp),
            'salt'               => $salt,
            'signature'          => $encodedSignature,
            'signature_urlencoded' => rawurlencode($encodedSignature),
            'x_authorization'    => $xAuth,
            'decrypt_key'        => $consId . $secretKey . $tStamp,
            'headers'            => $headers,
        ];
    }

    /**
     * AES-256-CBC decrypt using SHA-256(key) as 32-byte key and first 16 bytes as IV.
     */
    public static function aesDecrypt(string $key, string $cipherBase64): ?string
    {
        $decoded = base64_decode(trim($cipherBase64), true);
        if ($decoded === false) {
            return null;
        }

        $keyHash = hex2bin(hash('sha256', $key));
        if ($keyHash === false) {
            return null;
        }
        $iv = substr($keyHash, 0, 16);

        $decrypted = openssl_decrypt($decoded, 'AES-256-CBC', $keyHash, OPENSSL_RAW_DATA, $iv);
        return ($decrypted === false) ? null : $decrypted;
    }

    /**
     * AES-256-CBC encrypt matching BPJS Kesehatan spec.
     */
    public static function aesEncrypt(string $key, string $plainText): string
    {
        $keyHash = hex2bin(hash('sha256', $key));
        $iv = substr($keyHash, 0, 16);

        $encrypted = openssl_encrypt($plainText, 'AES-256-CBC', $keyHash, OPENSSL_RAW_DATA, $iv);
        return base64_encode((string) $encrypted);
    }

    /**
     * Full BPJS response decryptor: AES-256-CBC -> LZ-String decompressFromEncodedURIComponent.
     *
     * @return array<string, mixed>
     */
    public static function decryptResponse(string $key, string $cipherBase64): array
    {
        $aesPlain = self::aesDecrypt($key, $cipherBase64);
        if ($aesPlain === null) {
            return [
                'ok'    => false,
                'error' => 'Dekripsi AES-256-CBC gagal. Periksa kembali Cons-ID, Secret Key, Timestamp, dan string cipher Base64.',
            ];
        }

        $decompressed = LZString::decompressFromEncodedURIComponent($aesPlain);
        if ($decompressed === null || $decompressed === '') {
            // Fallback: return AES plaintext directly if payload was not LZ-String compressed
            $decodedJson = json_decode($aesPlain, true);
            return [
                'ok'           => true,
                'stage'        => 'aes_only',
                'lz_raw'       => $aesPlain,
                'plaintext'    => $aesPlain,
                'is_json'      => json_last_error() === JSON_ERROR_NONE,
                'pretty_json'  => json_last_error() === JSON_ERROR_NONE
                    ? json_encode($decodedJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
                    : null,
                'note'         => 'Dekripsi AES berhasil, namun dekompresi LZ-String kosong — menampilkan hasil dekripsi AES langsung.',
            ];
        }

        $decodedJson = json_decode($decompressed, true);
        $isJson = json_last_error() === JSON_ERROR_NONE;

        return [
            'ok'          => true,
            'stage'       => 'aes_and_lzstring',
            'lz_raw'      => $aesPlain,
            'plaintext'   => $decompressed,
            'is_json'     => $isJson,
            'pretty_json' => $isJson
                ? json_encode($decodedJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
                : null,
        ];
    }

    /**
     * Compress with LZ-String + encrypt with AES-256-CBC (useful for testing & simulation).
     *
     * @return array<string, string>
     */
    public static function encryptResponse(string $key, string $plainText): array
    {
        $compressed = LZString::compressToEncodedURIComponent($plainText);
        $cipher = self::aesEncrypt($key, $compressed);

        return [
            'lz_compressed' => $compressed,
            'cipher_base64' => $cipher,
        ];
    }

    /**
     * e-Rekam Medis dataMR generator: GZip compress -> AES-256-CBC encrypt with key = consid + secretkey + koders.
     *
     * @return array<string, mixed>
     */
    public static function encryptMedicalRecord(string $consId, string $secretKey, string $kodeRs, string $jsonPayload, string $mode = 'gzip'): array
    {
        $key = $consId . $secretKey . $kodeRs;
        $compressed = ($mode === 'gzcompress')
            ? gzcompress($jsonPayload, 9)
            : gzencode($jsonPayload, 9);

        if ($compressed === false) {
            return ['ok' => false, 'error' => 'Gagal melakukan kompresi GZip.'];
        }

        $cipher = self::aesEncrypt($key, $compressed);

        return [
            'ok'               => true,
            'key_formula'      => 'consid + secretkey + koders',
            'compression_mode' => $mode,
            'original_bytes'   => strlen($jsonPayload),
            'compressed_bytes' => strlen($compressed),
            'ratio_percent'    => strlen($jsonPayload) > 0
                ? round((1 - strlen($compressed) / strlen($jsonPayload)) * 100, 1)
                : 0,
            'dataMR'           => $cipher,
        ];
    }

    /**
     * e-Rekam Medis dataMR decryptor: AES-256-CBC decrypt -> GZip decompress.
     *
     * @return array<string, mixed>
     */
    public static function decryptMedicalRecord(string $consId, string $secretKey, string $kodeRs, string $dataMR): array
    {
        $key = $consId . $secretKey . $kodeRs;
        $raw = self::aesDecrypt($key, $dataMR);
        if ($raw === null) {
            return ['ok' => false, 'error' => 'Dekripsi AES-256-CBC gagal. Periksa Cons-ID, Secret Key, dan Kode RS.'];
        }

        $unpacked = @gzdecode($raw);
        if ($unpacked === false) {
            $unpacked = @gzuncompress($raw);
        }
        if ($unpacked === false) {
            return ['ok' => false, 'error' => 'Dekripsi AES berhasil, tetapi dekompresi GZip gagal.'];
        }

        $decoded = json_decode($unpacked, true);
        $isJson = json_last_error() === JSON_ERROR_NONE;

        return [
            'ok'          => true,
            'plaintext'   => $unpacked,
            'is_json'     => $isJson,
            'pretty_json' => $isJson
                ? json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
                : null,
        ];
    }
}
