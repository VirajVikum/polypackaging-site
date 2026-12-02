<?php

declare(strict_types=1);

/**
 * TOTP (RFC 6238) helpers for two-factor authentication.
 */

function base32_encode(string $binary): string
{
    $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    $bits = '';
    foreach (str_split($binary) as $byte) {
        $bits .= str_pad(decbin(ord($byte)), 8, '0', STR_PAD_LEFT);
    }
    $output = '';
    foreach (str_split($bits, 5) as $chunk) {
        $output .= $alphabet[bindec(str_pad($chunk, 5, '0'))];
    }

    return $output;
}

function base32_decode(string $encoded): string
{
    $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    $encoded = strtoupper(preg_replace('/[^A-Z2-7]/i', '', $encoded) ?? '');
    $bits = '';
    foreach (str_split($encoded) as $character) {
        $position = strpos($alphabet, $character);
        if ($position === false) {
            continue;
        }
        $bits .= str_pad(decbin($position), 5, '0', STR_PAD_LEFT);
    }
    $output = '';
    foreach (str_split($bits, 8) as $chunk) {
        if (strlen($chunk) === 8) {
            $output .= chr(bindec($chunk));
        }
    }

    return $output;
}

function generate_totp_secret(): string
{
    return base32_encode(random_bytes(20));
}

function totp_code(string $secret, ?int $timestamp = null): string
{
    $timestamp ??= time();
    $counter = intdiv($timestamp, 30);
    $message = pack('N2', 0, $counter);
    $hash = hash_hmac('sha1', $message, base32_decode($secret), true);
    $offset = ord($hash[19]) & 0x0F;
    $value = ((ord($hash[$offset]) & 0x7F) << 24)
        | ((ord($hash[$offset + 1]) & 0xFF) << 16)
        | ((ord($hash[$offset + 2]) & 0xFF) << 8)
        | (ord($hash[$offset + 3]) & 0xFF);

    return str_pad((string) ($value % 1000000), 6, '0', STR_PAD_LEFT);
}

function verify_totp(string $secret, string $code): bool
{
    $code = preg_replace('/\D/', '', $code) ?? '';
    if (strlen($code) !== 6 || $secret === '') {
        return false;
    }
    for ($offset = -1; $offset <= 1; $offset++) {
        if (hash_equals(totp_code($secret, time() + ($offset * 30)), $code)) {
            return true;
        }
    }

    return false;
}

/** @return array<int, string> */
function generate_recovery_codes(int $count = 8): array
{
    $codes = [];
    for ($i = 0; $i < $count; $i++) {
        $codes[] = strtoupper(bin2hex(random_bytes(5)));
    }

    return $codes;
}

/** @param array<int, string> $codes */
function hash_recovery_codes(array $codes): string
{
    return json_encode(array_map(static fn (string $code): string => password_hash($code, PASSWORD_BCRYPT), $codes));
}

/** @return array<int, string>|null */
function recover_hashed_codes(?string $json): ?array
{
    if ($json === null || $json === '') {
        return null;
    }
    $decoded = json_decode($json, true);

    return is_array($decoded) ? $decoded : null;
}

/**
 * Verify a recovery code and remove it from the stored set.
 *
 * @param array<string, mixed> $user
 */
function consume_recovery_code(array $user, string $code): bool
{
    $codes = recover_hashed_codes($user['two_factor_recovery_codes'] ?? null);
    if ($codes === null) {
        return false;
    }
    foreach ($codes as $index => $hash) {
        if (password_verify(strtoupper(trim($code)), $hash)) {
            unset($codes[$index]);
            execute_statement(
                'UPDATE users SET two_factor_recovery_codes = ? WHERE id = ?',
                [json_encode(array_values($codes)), $user['id']]
            );

            return true;
        }
    }

    return false;
}

function otpauth_url(string $secret, string $email): string
{
    $label = rawurlencode(config('app_name') . ':' . $email);

    return 'otpauth://totp/' . $label . '?secret=' . rawurlencode($secret) . '&issuer=' . rawurlencode(config('app_name'));
}
