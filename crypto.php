<?php
/**
 * Application-level encryption.
 *
 * - Sensitive free-text answers are encrypted before they are stored in MySQL.
 * - Backups are encrypted with an authenticated cipher before they are written.
 * - Keys live in storage/ (blocked from the web) or in APP_KEY / BACKUP_KEY.
 *
 * AES-256-GCM is used because it detects tampering as well as hiding content.
 */

function cryptoStorageDir(): string
{
    $dir = __DIR__ . '/storage';
    if (!is_dir($dir)) {
        @mkdir($dir, 0700, true);
    }
    return $dir;
}

/** Read a 32-byte key from an environment variable. */
function cryptoKeyFromEnv(string $name): ?string
{
    $raw = getenv($name);
    if ($raw === false || trim((string) $raw) === '') {
        return null;
    }
    $raw = trim((string) $raw);
    $decoded = base64_decode($raw, true);
    if ($decoded !== false && strlen($decoded) === 32) {
        return $decoded;
    }
    return hash('sha256', $raw, true);
}

/** Load or create a key file with restrictive permissions. */
function cryptoKeyFile(string $filename): ?string
{
    $file = cryptoStorageDir() . '/' . $filename;

    if (is_file($file)) {
        $raw = trim((string) @file_get_contents($file));
        if ($raw !== '') {
            $decoded = base64_decode($raw, true);
            return ($decoded !== false && strlen($decoded) === 32)
                ? $decoded
                : hash('sha256', $raw, true);
        }
    }

    try {
        $raw = base64_encode(random_bytes(32));
        if (@file_put_contents($file, $raw . PHP_EOL, LOCK_EX) === false) {
            return null;
        }
        @chmod($file, 0600);
        return base64_decode($raw, true) ?: null;
    } catch (Throwable $e) {
        return null;
    }
}

function cryptoAppKey(): ?string
{
    static $loaded = false;
    static $key = null;
    if ($loaded) {
        return $key;
    }
    $loaded = true;

    $key = cryptoKeyFromEnv('APP_KEY');
    if ($key === null) {
        $key = cryptoKeyFile('app.key');
    }
    if ($key === null) {
        error_log('My Career Dream: no APP_KEY available; sensitive text cannot be encrypted.');
    }
    return $key;
}

function cryptoBackupKey(): ?string
{
    static $loaded = false;
    static $key = null;
    if ($loaded) {
        return $key;
    }
    $loaded = true;

    $key = cryptoKeyFromEnv('BACKUP_KEY');
    if ($key === null) {
        $key = cryptoKeyFile('backup.key');
    }
    if ($key === null) {
        $key = cryptoAppKey();
    }
    return $key;
}

/** Encrypt raw bytes. Returns MAGIC + IV + tag + ciphertext, or null. */
function cryptoEncrypt(string $plain, ?string $key = null): ?string
{
    if ($key === null || $key === '') {
        return null;
    }
    $iv = random_bytes(12);
    $tag = '';
    $cipher = openssl_encrypt($plain, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag, '', 16);
    if ($cipher === false || strlen($tag) !== 16) {
        return null;
    }
    return 'MCD1' . $iv . $tag . $cipher;
}

/** Decrypt raw bytes produced by cryptoEncrypt(). Returns null on failure. */
function cryptoDecrypt(string $payload, ?string $key = null): ?string
{
    if ($key === null || $key === '' || strncmp($payload, 'MCD1', 4) !== 0) {
        return null;
    }
    if (strlen($payload) < 4 + 12 + 16 + 1) {
        return null;
    }
    $iv = substr($payload, 4, 12);
    $tag = substr($payload, 16, 16);
    $cipher = substr($payload, 32);
    $plain = openssl_decrypt($cipher, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);
    return $plain === false ? null : $plain;
}

/* -------------------------------------------------------------------------
 * Sensitive learner answers
 * ---------------------------------------------------------------------- */

const PII_PREFIX = 'enc:v1:';

function piiIsEncrypted(?string $value): bool
{
    return is_string($value) && str_starts_with($value, PII_PREFIX);
}

/** Encrypt a value for storage. Legacy plain text is returned unchanged. */
function piiEncrypt(?string $value): ?string
{
    if ($value === null) {
        return null;
    }
    $value = (string) $value;
    if ($value === '' || piiIsEncrypted($value)) {
        return $value;
    }
    $key = cryptoAppKey();
    if ($key === null) {
        return $value;
    }
    $payload = cryptoEncrypt($value, $key);
    return $payload === null ? $value : PII_PREFIX . base64_encode($payload);
}

/** Decrypt a stored value. Plain text is returned unchanged. */
function piiDecrypt(?string $value): ?string
{
    if ($value === null) {
        return null;
    }
    $value = (string) $value;
    if (!piiIsEncrypted($value)) {
        return $value;
    }

    $key = cryptoAppKey();
    if ($key === null) {
        return '[Encrypted content cannot be read: the encryption key is missing]';
    }
    $raw = base64_decode(substr($value, strlen(PII_PREFIX)), true);
    if ($raw === false) {
        return '[Encrypted content could not be read]';
    }
    $plain = cryptoDecrypt($raw, $key);
    return $plain === null ? '[Encrypted content could not be read]' : $plain;
}

/** Short, non-reversible fingerprint for the admin security page. */
function cryptoKeyFingerprint(?string $key): string
{
    return $key === null ? 'not configured' : substr(hash('sha256', $key), 0, 12);
}

/** True when openssl supports the cipher used above. */
function cryptoAvailable(): bool
{
    return extension_loaded('openssl')
        && in_array('aes-256-gcm', openssl_get_cipher_methods(), true);
}
