<?php
declare(strict_types=1);

namespace BpjsKatalog;

/**
 * Pure-PHP LZ-String implementation (compatible with JS lz-string & nullpunkt/lz-string-php).
 * Supports compressToEncodedURIComponent & decompressFromEncodedURIComponent for BPJS Kesehatan APIs.
 */
final class LZString
{
    private const KEY_STR_URI_SAFE = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789+-$';

    /** @var array<string, int>|null */
    private static ?array $uriReverseMap = null;

    private static function getBaseValue(string $char): int
    {
        if (self::$uriReverseMap === null) {
            self::$uriReverseMap = [];
            $len = strlen(self::KEY_STR_URI_SAFE);
            for ($i = 0; $i < $len; $i++) {
                self::$uriReverseMap[self::KEY_STR_URI_SAFE[$i]] = $i;
            }
        }
        return self::$uriReverseMap[$char] ?? 0;
    }

    private static function utf16CharCodeAt(string $utf16, int $index): int
    {
        $offset = $index * 2;
        return (ord($utf16[$offset]) << 8) | ord($utf16[$offset + 1]);
    }

    private static function fromCharCode(int $code): string
    {
        return chr(($code >> 8) & 0xFF) . chr($code & 0xFF);
    }

    public static function compressToEncodedURIComponent(?string $input): string
    {
        if ($input === null) {
            return '';
        }
        $keyStr = self::KEY_STR_URI_SAFE;
        return self::compress($input, 6, static function (int $a) use ($keyStr): string {
            return $keyStr[$a];
        });
    }

    public static function decompressFromEncodedURIComponent(?string $input): ?string
    {
        if ($input === null) {
            return '';
        }
        if ($input === '') {
            return null;
        }
        $input = str_replace(' ', '+', $input);
        $length = strlen($input);
        return self::decompress($length, 32, static function (int $index) use ($input): int {
            return self::getBaseValue($input[$index]);
        });
    }

    private static function compress(string $uncompressed, int $bitsPerChar, callable $getCharFromInt): string
    {
        if ($uncompressed === '') {
            return '';
        }

        $utf16 = mb_convert_encoding($uncompressed, 'UTF-16BE', 'UTF-8');
        $len = intdiv(strlen($utf16), 2);

        $contextDictionary = [];
        $contextDictionaryToCreate = [];
        $contextC = '';
        $contextWC = '';
        $contextW = '';
        $contextEnlargeIn = 2;
        $contextDictSize = 3;
        $contextNumBits = 2;
        $contextData = [];
        $contextDataVal = 0;
        $contextDataPosition = 0;

        $writeBits = static function (int $value, int $numBits) use (
            &$contextData,
            &$contextDataVal,
            &$contextDataPosition,
            $bitsPerChar,
            $getCharFromInt
        ): void {
            for ($i = 0; $i < $numBits; $i++) {
                $contextDataVal = ($contextDataVal << 1) | ($value & 1);
                if ($contextDataPosition === $bitsPerChar - 1) {
                    $contextDataPosition = 0;
                    $contextData[] = $getCharFromInt($contextDataVal);
                    $contextDataVal = 0;
                } else {
                    $contextDataPosition++;
                }
                $value >>= 1;
            }
        };

        for ($ii = 0; $ii < $len; $ii++) {
            $contextC = substr($utf16, $ii * 2, 2);
            if (!array_key_exists($contextC, $contextDictionary)) {
                $contextDictionary[$contextC] = $contextDictSize++;
                $contextDictionaryToCreate[$contextC] = true;
            }

            $contextWC = $contextW . $contextC;
            if (array_key_exists($contextWC, $contextDictionary)) {
                $contextW = $contextWC;
            } else {
                if (array_key_exists($contextW, $contextDictionaryToCreate)) {
                    $charCode = self::utf16CharCodeAt($contextW, 0);
                    if ($charCode < 256) {
                        $writeBits(0, $contextNumBits);
                        $writeBits($charCode, 8);
                    } else {
                        $writeBits(1, $contextNumBits);
                        $writeBits($charCode, 16);
                    }
                    $contextEnlargeIn--;
                    if ($contextEnlargeIn === 0) {
                        $contextEnlargeIn = 1 << $contextNumBits;
                        $contextNumBits++;
                    }
                    unset($contextDictionaryToCreate[$contextW]);
                } else {
                    $writeBits($contextDictionary[$contextW], $contextNumBits);
                }

                $contextEnlargeIn--;
                if ($contextEnlargeIn === 0) {
                    $contextEnlargeIn = 1 << $contextNumBits;
                    $contextNumBits++;
                }

                $contextDictionary[$contextWC] = $contextDictSize++;
                $contextW = $contextC;
            }
        }

        if ($contextW !== '') {
            if (array_key_exists($contextW, $contextDictionaryToCreate)) {
                $charCode = self::utf16CharCodeAt($contextW, 0);
                if ($charCode < 256) {
                    $writeBits(0, $contextNumBits);
                    $writeBits($charCode, 8);
                } else {
                    $writeBits(1, $contextNumBits);
                    $writeBits($charCode, 16);
                }
                $contextEnlargeIn--;
                if ($contextEnlargeIn === 0) {
                    $contextEnlargeIn = 1 << $contextNumBits;
                    $contextNumBits++;
                }
                unset($contextDictionaryToCreate[$contextW]);
            } else {
                $writeBits($contextDictionary[$contextW], $contextNumBits);
            }
            $contextEnlargeIn--;
            if ($contextEnlargeIn === 0) {
                $contextEnlargeIn = 1 << $contextNumBits;
                $contextNumBits++;
            }
        }

        // End of stream marker (2)
        $writeBits(2, $contextNumBits);

        // Flush remaining bits
        while (true) {
            $contextDataVal <<= 1;
            if ($contextDataPosition === $bitsPerChar - 1) {
                $contextData[] = $getCharFromInt($contextDataVal);
                break;
            }
            $contextDataPosition++;
        }

        return implode('', $contextData);
    }

    private static function decompress(int $length, int $resetValue, callable $getNextValue): ?string
    {
        $dictionary = [0 => '', 1 => '', 2 => ''];
        $enlargeIn = 4;
        $dictSize = 4;
        $numBits = 3;
        $result = [];

        $dataVal = $getNextValue(0);
        $dataPosition = $resetValue;
        $dataIndex = 1;

        $readBits = static function (int $maxPower) use (
            &$dataVal,
            &$dataPosition,
            &$dataIndex,
            $resetValue,
            $getNextValue,
            $length
        ): int {
            $bits = 0;
            $power = 1;
            while ($power !== $maxPower) {
                $resb = $dataVal & $dataPosition;
                $dataPosition >>= 1;
                if ($dataPosition === 0) {
                    $dataPosition = $resetValue;
                    $dataVal = ($dataIndex < $length) ? $getNextValue($dataIndex++) : 0;
                }
                $bits |= ($resb > 0 ? 1 : 0) * $power;
                $power <<= 1;
            }
            return $bits;
        };

        $next = $readBits(4);
        switch ($next) {
            case 0:
                $c = self::fromCharCode($readBits(256));
                break;
            case 1:
                $c = self::fromCharCode($readBits(65536));
                break;
            case 2:
                return '';
            default:
                return null;
        }

        $dictionary[3] = $c;
        $w = $c;
        $result[] = $c;

        while (true) {
            if ($dataIndex > $length) {
                return '';
            }

            $cCode = $readBits(1 << $numBits);
            switch ($cCode) {
                case 0:
                    $dictionary[$dictSize++] = self::fromCharCode($readBits(256));
                    $cCode = $dictSize - 1;
                    $enlargeIn--;
                    break;
                case 1:
                    $dictionary[$dictSize++] = self::fromCharCode($readBits(65536));
                    $cCode = $dictSize - 1;
                    $enlargeIn--;
                    break;
                case 2:
                    $utf16Result = implode('', $result);
                    return mb_convert_encoding($utf16Result, 'UTF-8', 'UTF-16BE');
            }

            if ($enlargeIn === 0) {
                $enlargeIn = 1 << $numBits;
                $numBits++;
            }

            if (isset($dictionary[$cCode])) {
                $entry = $dictionary[$cCode];
            } elseif ($cCode === $dictSize) {
                $entry = $w . substr($w, 0, 2);
            } else {
                return null;
            }

            $result[] = $entry;
            $dictionary[$dictSize++] = $w . substr($entry, 0, 2);
            $enlargeIn--;
            $w = $entry;

            if ($enlargeIn === 0) {
                $enlargeIn = 1 << $numBits;
                $numBits++;
            }
        }
    }
}
