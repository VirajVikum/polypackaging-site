<?php

declare(strict_types=1);

/** @return array<string, mixed>|null */
function auth_user(): ?array
{
    if (array_key_exists('auth_user', $GLOBALS)) {
        return $GLOBALS['auth_user'];
    }

    $user = null;
    if (! empty($_SESSION['user_id'])) {
        $user = fetch_one('SELECT * FROM users WHERE id = ?', [$_SESSION['user_id']]);
    }

    if ($user === null && ! empty($_COOKIE['polypack_remember'])) {
        $user = fetch_one('SELECT * FROM users WHERE remember_token = ?', [$_COOKIE['polypack_remember']]);
        if ($user !== null) {
            login_with_user($user, true);
        }
    }

    $GLOBALS['auth_user'] = $user;

    return $user;
}

/** @param array<string, mixed>|null $user */
function set_auth_user_cache(?array $user): void
{
    $GLOBALS['auth_user'] = $user;
}

/** @param array<string, mixed> $user */
function login_with_user(array $user, bool $remember = false): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
    unset($_SESSION['pending_2fa_user_id'], $_SESSION['pending_2fa_remember']);

    if ($remember) {
        $token = bin2hex(random_bytes(32));
        execute_statement('UPDATE users SET remember_token = ? WHERE id = ?', [$token, $user['id']]);
        setcookie('polypack_remember', $token, [
            'expires' => time() + (60 * 60 * 24 * 30),
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        $user['remember_token'] = $token;
    }

    set_auth_user_cache($user);
}

function logout_user(): void
{
    $user = auth_user();
    if ($user !== null) {
        execute_statement('UPDATE users SET remember_token = NULL WHERE id = ?', [$user['id']]);
    }
    if (isset($_COOKIE['polypack_remember'])) {
        setcookie('polypack_remember', '', ['expires' => time() - 3600, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
    }
    unset($_SESSION['user_id'], $_SESSION['pending_2fa_user_id'], $_SESSION['pending_2fa_remember'], $_SESSION['password_confirmed_at']);
    session_regenerate_id(true);
    set_auth_user_cache(null);
}

/** @return array<string, mixed>|null */
function attempt_login(string $email, string $password): ?array
{
    $user = fetch_one('SELECT * FROM users WHERE email = ?', [mb_strtolower(trim($email))]);
    if ($user === null || ! password_verify($password, $user['password'])) {
        return null;
    }

    return $user;
}

function require_auth(): void
{
    if (auth_user() === null) {
        flash('Please log in to continue.', 'error');
        redirect('/login');
    }
}

function require_verified(): void
{
    require_auth();
    $user = auth_user();
    if (config('must_verify_email') && $user !== null && $user['email_verified_at'] === null) {
        flash('Please verify your email address to continue.', 'error');
        redirect('/email/verify');
    }
}

function is_admin(): bool
{
    $user = auth_user();

    return $user !== null && ($user['role'] ?? 'user') === 'admin';
}

function require_admin(): void
{
    require_auth();
    if (! is_admin()) {
        abort(403);
    }
}

function require_password_confirmed(): void
{
    require_auth();
    $confirmedAt = (int) ($_SESSION['password_confirmed_at'] ?? 0);
    if ($confirmedAt === 0 || $confirmedAt < time() - 10800) {
        $_SESSION['intended_url'] = $_SERVER['REQUEST_URI'];
        flash('Please confirm your password before continuing.', 'error');
        redirect('/user/confirm-password');
    }
}

function confirm_password(): void
{
    $_SESSION['password_confirmed_at'] = time();
}

/** @return array<string, string>|null */
function validate_registration(string $name, string $email, string $password, string $confirmation): ?array
{
    $errors = [];
    if (trim($name) === '') {
        $errors['name'] = 'The name field is required.';
    }
    if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    } elseif (fetch_one('SELECT id FROM users WHERE email = ?', [mb_strtolower(trim($email))]) !== null) {
        $errors['email'] = 'This email address is already registered.';
    }
    if (strlen($password) < 8) {
        $errors['password'] = 'The password must be at least 8 characters.';
    }
    if ($password !== $confirmation) {
        $errors['password_confirmation'] = 'The password confirmation does not match.';
    }

    return $errors === [] ? null : $errors;
}

/** @return array<string, mixed> */
function create_user(string $name, string $email, string $password): array
{
    execute_statement(
        'INSERT INTO users (name, email, password, created_at, updated_at) VALUES (?, ?, ?, ?, ?)',
        [trim($name), mb_strtolower(trim($email)), password_hash($password, PASSWORD_BCRYPT), now(), now()]
    );
    $id = (int) db()->lastInsertId();

    return fetch_one('SELECT * FROM users WHERE id = ?', [$id]);
}

/** @param array<string, mixed> $user */
function verification_hash(array $user): string
{
    return sha1($user['email'] . ($user['created_at'] ?? ''));
}

/** @param array<string, mixed> $user */
function send_verification_email(array $user): void
{
    $path = '/email/verify/' . $user['id'] . '/' . verification_hash($user);
    send_mail(
        $user['email'],
        'Verify your email address',
        'Please verify your email address by visiting the link below.',
        $path
    );
}

function verify_email_address(int $id, string $hash): bool
{
    $user = fetch_one('SELECT * FROM users WHERE id = ?', [$id]);
    if ($user === null || ! hash_equals(verification_hash($user), $hash)) {
        return false;
    }
    execute_statement('UPDATE users SET email_verified_at = ? WHERE id = ?', [now(), $id]);
    if (auth_user() !== null && (int) auth_user()['id'] === $id) {
        $user['email_verified_at'] = now();
        set_auth_user_cache($user);
    }

    return true;
}

function request_password_reset(string $email): bool
{
    $user = fetch_one('SELECT * FROM users WHERE email = ?', [mb_strtolower(trim($email))]);
    if ($user === null) {
        return false;
    }
    $token = bin2hex(random_bytes(32));
    execute_statement('DELETE FROM password_reset_tokens WHERE email = ?', [$user['email']]);
    execute_statement(
        'INSERT INTO password_reset_tokens (email, token, created_at) VALUES (?, ?, ?)',
        [$user['email'], hash('sha256', $token), now()]
    );
    send_mail(
        $user['email'],
        'Reset your password',
        'You are receiving this email because we received a password reset request for your account.',
        '/reset-password/' . $token . '?email=' . rawurlencode($user['email'])
    );

    return true;
}

function reset_user_password(string $email, string $token, string $password): bool
{
    $email = mb_strtolower(trim($email));
    $record = fetch_one('SELECT * FROM password_reset_tokens WHERE email = ?', [$email]);
    if ($record === null || ! hash_equals($record['token'], hash('sha256', $token))) {
        return false;
    }
    if (strtotime($record['created_at'] . ' UTC') < time() - 3600) {
        execute_statement('DELETE FROM password_reset_tokens WHERE email = ?', [$email]);

        return false;
    }
    execute_statement(
        'UPDATE users SET password = ?, remember_token = NULL, updated_at = ? WHERE email = ?',
        [password_hash($password, PASSWORD_BCRYPT), now(), $email]
    );
    execute_statement('DELETE FROM password_reset_tokens WHERE email = ?', [$email]);

    return true;
}

/**
 * @return array<string, string>|null
 */
function validate_new_password(string $password, string $confirmation): ?array
{
    $errors = [];
    if (strlen($password) < 8) {
        $errors['password'] = 'The password must be at least 8 characters.';
    }
    if ($password !== $confirmation) {
        $errors['password_confirmation'] = 'The password confirmation does not match.';
    }

    return $errors === [] ? null : $errors;
}

/** @param array<string, mixed> $user */
function two_factor_enabled(array $user): bool
{
    return ! empty($user['two_factor_secret']) && ! empty($user['two_factor_confirmed_at']);
}

/**
 * @return array{secret: string, codes: array<int, string>}
 */
function start_two_factor_setup(array $user): array
{
    $secret = generate_totp_secret();
    $codes = generate_recovery_codes();
    execute_statement(
        'UPDATE users SET two_factor_secret = ?, two_factor_recovery_codes = ?, two_factor_confirmed_at = NULL WHERE id = ?',
        [$secret, hash_recovery_codes($codes), $user['id']]
    );

    return ['secret' => $secret, 'codes' => $codes];
}

/** @param array<string, mixed> $user */
function confirm_two_factor_setup(array $user, string $code): bool
{
    if (empty($user['two_factor_secret']) || ! verify_totp($user['two_factor_secret'], $code)) {
        return false;
    }
    execute_statement('UPDATE users SET two_factor_confirmed_at = ? WHERE id = ?', [now(), $user['id']]);

    return true;
}

/** @param array<string, mixed> $user */
function disable_two_factor(array $user): void
{
    execute_statement(
        'UPDATE users SET two_factor_secret = NULL, two_factor_recovery_codes = NULL, two_factor_confirmed_at = NULL WHERE id = ?',
        [$user['id']]
    );
}

/**
 * @return array<int, string>
 */
function regenerate_recovery_codes(array $user): array
{
    $codes = generate_recovery_codes();
    execute_statement(
        'UPDATE users SET two_factor_recovery_codes = ? WHERE id = ?',
        [hash_recovery_codes($codes), $user['id']]
    );

    return $codes;
}

/** @param array<string, mixed> $user */
function verify_second_factor(array $user, string $code, bool $recovery = false): bool
{
    if ($recovery) {
        return consume_recovery_code($user, $code);
    }
    if (empty($user['two_factor_secret'])) {
        return false;
    }

    return verify_totp($user['two_factor_secret'], $code);
}
