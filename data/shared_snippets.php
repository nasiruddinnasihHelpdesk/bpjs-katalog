<?php
declare(strict_types=1);

return [
    'signature_code_tabs' => [
        [
            'lang'   => 'PHP',
            'syntax' => 'php',
            'code'   => <<<'CODE'
<?php
$data = "testtesttest";
$secretKey = "secretkey";

// Computes the timestamp
date_default_timezone_set('UTC');
$tStamp = strval(time() - strtotime('1970-01-01 00:00:00'));

// Computes the signature by hashing the salt with the secret key as the key
$signature = hash_hmac('sha256', $data . "&" . $tStamp, $secretKey, true);

// base64 encode
$encodedSignature = base64_encode($signature);

// urlencode (opsional)
// $encodedSignature = urlencode($encodedSignature);

echo "X-cons-id: " . $data . "\n";
echo "X-timestamp: " . $tStamp . "\n";
echo "X-signature: " . $encodedSignature . "\n";
?>
CODE,
        ],
        [
            'lang'   => 'Java',
            'syntax' => 'java',
            'code'   => <<<'CODE'
import java.io.ByteArrayOutputStream;
import java.io.IOException;
import java.io.UnsupportedEncodingException;
import java.net.URLEncoder;
import java.security.GeneralSecurityException;
import javax.crypto.Mac;
import javax.crypto.spec.SecretKeySpec;
import org.springframework.security.crypto.codec.Base64;

public class BpjsApi {
    public static void main(String[] args) throws GeneralSecurityException, IOException {
        String secretKey = "secretKey";
        String salt = "0123456789";
        String generateHmacSHA256Signature = generateHmacSHA256Signature(salt, secretKey);
        System.out.println("Signature: " + generateHmacSHA256Signature);
        String urlEncodedSign = URLEncoder.encode(generateHmacSHA256Signature, "UTF-8");
        System.out.println("Url encoded value: " + urlEncodedSign);
    }

    public static String generateHmacSHA256Signature(String data, String key) throws GeneralSecurityException {
        byte[] hmacData = null;
        try {
            SecretKeySpec secretKey = new SecretKeySpec(key.getBytes("UTF-8"), "HmacSHA256");
            Mac mac = Mac.getInstance("HmacSHA256");
            mac.init(secretKey);
            hmacData = mac.doFinal(data.getBytes("UTF-8"));
            return new Base64Encoder().encode(hmacData);
        } catch (UnsupportedEncodingException e) {
            throw new GeneralSecurityException(e);
        }
    }
}
CODE,
        ],
        [
            'lang'   => 'C#',
            'syntax' => 'csharp',
            'code'   => <<<'CODE'
namespace BpjsIntegration
{
    class Program
    {
        static void Main()
        {
            var data = "testtesttest";
            var secretKey = "secretkey";

            // Initialize the keyed hash object using the secret key as the key
            HMACSHA256 hashObject = new HMACSHA256(Encoding.UTF8.GetBytes(secretKey));

            // Computes the signature by hashing the salt with the secret key as the key
            var signature = hashObject.ComputeHash(Encoding.UTF8.GetBytes(data));

            // Base 64 Encode
            var encodedSignature = Convert.ToBase64String(signature);

            // URLEncode
            // encodedSignature = System.Web.HttpUtility.UrlEncode(encodedSignature);

            Console.WriteLine("Voila! A signature: " + encodedSignature);
            Console.ReadKey();
        }
    }
}
CODE,
        ],
        [
            'lang'   => 'VB.Net',
            'syntax' => 'vbnet',
            'code'   => <<<'CODE'
Imports System.Security.Cryptography
Imports System.Text

Namespace BpjsIntegration
    Class Program
        Private Shared Sub Main()
            Dim data = "testtesttest"
            Dim secretKey = "secretkey"

            ' Initialize the keyed hash object using the secret key as the key
            Dim hashObject As New HMACSHA256(Encoding.UTF8.GetBytes(secretKey))

            ' Computes the signature by hashing the salt with the secret key as the key
            Dim signature = hashObject.ComputeHash(Encoding.UTF8.GetBytes(data))

            ' Base 64 Encode
            Dim encodedSignature = Convert.ToBase64String(signature)

            ' URLEncode
            ' encodedSignature = System.Web.HttpUtility.UrlEncode(encodedSignature)

            Console.WriteLine("Voila! A signature: " & encodedSignature)
            Console.ReadKey()
        End Sub
    End Class
End Namespace
CODE,
        ],
        [
            'lang'   => 'Python',
            'syntax' => 'python',
            'code'   => <<<'CODE'
import hashlib
import random
import base64
import urllib
import hmac

data = "testtesttest"
secretkey = "secretkey"

# Computes the signature by hashing the data with the secret key as the key
signature = hmac.new(secretkey.encode('utf-8'), msg=data.encode('utf-8'), digestmod=hashlib.sha256).digest()

# base64 encode...
encodedSignature = base64.b64encode(signature).decode('utf-8')

print("Voila! A signature: " + encodedSignature)
CODE,
        ],
        [
            'lang'   => 'Ruby',
            'syntax' => 'ruby',
            'code'   => <<<'CODE'
# Required Libraries
require 'openssl'
require 'base64'
require 'uri'

data = "testtesttest"
secret_key = "secretkey"

# Computes the signature by hashing the salt with the secret key as the key
hash = OpenSSL::HMAC.digest('sha256', secret_key, data)

# base64 encode...
encoded_signature = Base64.strict_encode64(hash)
puts "X-signature: #{encoded_signature}"
CODE,
        ],
        [
            'lang'   => 'Cocoa (iOS/Mac)',
            'syntax' => 'objc',
            'code'   => <<<'CODE'
-(NSUInteger)GenerateSalt
{
    // random number (change the modulus to the length you'd like)
    NSUInteger r = arc4random() % 100000;
    return r;
}

-(NSString *)GenerateSignatureUsingSalt:(NSUInteger)salt
{
    NSString *key = SECRET_KEY;  // define your Secret Key string
    NSString *data = [NSString stringWithFormat:@"%lu", (unsigned long)salt];
    const char *cKey = [key cStringUsingEncoding:NSUTF8StringEncoding];
    const char *cData = [data cStringUsingEncoding:NSUTF8StringEncoding];
    unsigned char cHMAC[CC_SHA256_DIGEST_LENGTH];

    // Hash the salt with the secret key
    CCHmac(kCCHmacAlgSHA256, cKey, strlen(cKey), cData, strlen(cData), cHMAC);

    // Create a data structure
    NSData *HMAC = [[NSData alloc] initWithBytes:cHMAC length:sizeof(cHMAC)];

    // Base64-encode the signature
    NSString *hash = [HMAC base64EncodedStringWithOptions:0];
    return hash;
}
CODE,
        ],
    ],

    'decrypt_code_tabs' => [
        [
            'lang'   => 'PHP',
            'syntax' => 'php',
            'code'   => <<<'CODE'
<?php
require_once 'vendor/autoload.php';

// function decrypt
function stringDecrypt($key, $string){
    $encrypt_method = 'AES-256-CBC';

    // hash
    $key_hash = hex2bin(hash('sha256', $key));

    // iv - encrypt method AES-256-CBC expects 16 bytes
    $iv = substr(hex2bin(hash('sha256', $key)), 0, 16);

    $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key_hash, OPENSSL_RAW_DATA, $iv);
    return $output;
}

// function lzstring decompress
// download libraries lzstring : https://github.com/nullpunkt/lz-string-php
function decompress($string){
    return \LZCompressor\LZString::decompressFromEncodedURIComponent($string);
}
?>
CODE,
        ],
        [
            'lang'   => 'Java',
            'syntax' => 'java',
            'code'   => <<<'CODE'
import java.nio.charset.StandardCharsets;
import java.security.InvalidAlgorithmParameterException;
import java.security.InvalidKeyException;
import java.security.MessageDigest;
import java.security.NoSuchAlgorithmException;
import java.util.Base64;
import javax.crypto.BadPaddingException;
import javax.crypto.Cipher;
import javax.crypto.IllegalBlockSizeException;
import javax.crypto.NoSuchPaddingException;
import javax.crypto.spec.IvParameterSpec;
import javax.crypto.spec.SecretKeySpec;
import id.go.bpjskesehatan.arsws.entitas.AesKeySpec;

public class Enc {
    public static final String ALGORITHM = "AES/CBC/PKCS5Padding";

    public static AesKeySpec generateKey(String key)
            throws NoSuchPaddingException, NoSuchAlgorithmException,
            InvalidAlgorithmParameterException, InvalidKeyException,
            BadPaddingException, IllegalBlockSizeException {
        MessageDigest digest = MessageDigest.getInstance("SHA-256");
        byte[] _hashKey = digest.digest(key.getBytes(StandardCharsets.UTF_8));
        byte[] _hashIv = new byte[16];
        for (int i = 0; i < 16; i++) {
            _hashIv[i] = _hashKey[i];
        }
        AesKeySpec aesKeySpec = new AesKeySpec();
        SecretKeySpec _key = new SecretKeySpec(_hashKey, "AES");
        IvParameterSpec _iv = new IvParameterSpec(_hashIv);
        aesKeySpec.setKey(_key);
        aesKeySpec.setIv(_iv);
        return aesKeySpec;
    }

    public static String decrypt(String cipherText, SecretKeySpec key, IvParameterSpec iv)
            throws NoSuchPaddingException, NoSuchAlgorithmException,
            InvalidAlgorithmParameterException, InvalidKeyException,
            BadPaddingException, IllegalBlockSizeException {
        Cipher cipher = Cipher.getInstance(ALGORITHM);
        cipher.init(Cipher.DECRYPT_MODE, key, iv);
        byte[] plainText = cipher.doFinal(Base64.getDecoder().decode(cipherText));
        return new String(plainText);
    }

    // Step 2: LZ-String decompress
    // String respon = LZString.decompressFromEncodedURIComponent(lzString);
}
CODE,
        ],
        [
            'lang'   => 'C#',
            'syntax' => 'csharp',
            'code'   => <<<'CODE'
namespace BpjsIntegration
{
    class Program
    {
        public string Decrypt(string key, string data)
        {
            string decData = null;
            byte[][] keys = GetHashKeys(key);
            try {
                decData = DecryptStringFromBytes_Aes(data, keys[0], keys[1]);
            }
            catch (CryptographicException) { }
            catch (ArgumentNullException) { }
            return decData;
        }

        private static string DecryptStringFromBytes_Aes(string cipherTextString, byte[] Key, byte[] IV)
        {
            byte[] cipherText = Convert.FromBase64String(cipherTextString);
            if (cipherText == null || cipherText.Length <= 0) throw new ArgumentNullException("cipherText");
            if (Key == null || Key.Length <= 0) throw new ArgumentNullException("Key");
            if (IV == null || IV.Length <= 0) throw new ArgumentNullException("IV");

            string plaintext = null;
            using (Aes aesAlg = Aes.Create())
            {
                aesAlg.Key = Key;
                aesAlg.IV = IV;
                ICryptoTransform decryptor = aesAlg.CreateDecryptor(aesAlg.Key, aesAlg.IV);
                using (MemoryStream msDecrypt = new MemoryStream(cipherText))
                using (CryptoStream csDecrypt = new CryptoStream(msDecrypt, decryptor, CryptoStreamMode.Read))
                using (StreamReader srDecrypt = new StreamReader(csDecrypt))
                {
                    plaintext = srDecrypt.ReadToEnd();
                }
            }
            return plaintext;
        }

        private byte[][] GetHashKeys(string key)
        {
            byte[][] result = new byte[2][];
            Encoding enc = Encoding.UTF8;
            SHA256 sha2 = new SHA256CryptoServiceProvider();
            byte[] hashKey = sha2.ComputeHash(enc.GetBytes(key));
            byte[] hashIV = sha2.ComputeHash(enc.GetBytes(key));
            Array.Resize(ref hashIV, 16);
            result[0] = hashKey;
            result[1] = hashIV;
            return result;
        }

        // Decrypted & Decompressed:
        // string LZDecrypted = _security.Decrypt(key, textenc);
        // string result = LZString.decompressFromEncodedURIComponent(LZDecrypted);
    }
}
CODE,
        ],
        [
            'lang'   => 'Python',
            'syntax' => 'python',
            'code'   => <<<'CODE'
import hashlib
from Crypto.Cipher import AES
from Crypto.Util.Padding import pad, unpad
import base64
import lzstring

def decrypt(key, txt_enc):
    x = lzstring.LZString()
    key_hash = hashlib.sha256(key.encode('utf-8')).digest()
    mode = AES.MODE_CBC

    # decrypt
    decryptor = AES.new(key_hash[0:32], mode, IV=key_hash[0:16])
    plain = unpad(decryptor.decrypt(base64.b64decode(txt_enc)), AES.block_size)
    decompress = x.decompressFromEncodedURIComponent(plain.decode('utf-8'))
    return decompress
CODE,
        ],
    ],
];
