<?php

declare(strict_types=1);

/** @param mixed $value */
function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function config(string $key, $default = null)
{
    return $GLOBALS['config'][$key] ?? $default;
}

function asset(string $path): string
{
    return '/' . ltrim($path, '/');
}

/**
 * Read an editable content value, falling back to the bundled default.
 *
 * HTML page content is file-managed and always read from defaults.
 *
 * @return mixed
 */
function site_content(string $key)
{
    if (! isset($GLOBALS['site_content_cache'])) {
        $GLOBALS['site_content_cache'] = [];
    }

    if (! array_key_exists($key, $GLOBALS['site_content_cache'])) {
        if (str_ends_with($key, '.html')) {
            $GLOBALS['site_content_cache'][$key] = $GLOBALS['content_defaults'][$key] ?? null;
        } else {
            $row = fetch_one('SELECT value FROM site_content WHERE key = ?', [$key]);
            $GLOBALS['site_content_cache'][$key] = $row === null
                ? ($GLOBALS['content_defaults'][$key] ?? null)
                : $row['value'];
        }
    }

    return $GLOBALS['site_content_cache'][$key];
}

/** @return mixed */
function site_json(string $key)
{
    $value = site_content($key);
    if (is_array($value)) {
        return $value;
    }

    $decoded = json_decode((string) $value, true);

    return is_array($decoded) ? $decoded : [];
}

function site_setting(string $key, string $fallback = ''): string
{
    $value = site_content($key);

    return is_scalar($value) && (string) $value !== '' ? (string) $value : $fallback;
}

/** @param mixed $value */
function set_site_content(string $key, $value): void
{
    $stored = is_array($value) ? json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : (string) $value;
    execute_statement(
        'INSERT INTO site_content (key, value, updated_at) VALUES (?, ?, ?)
         ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = excluded.updated_at',
        [$key, $stored, now()]
    );
    unset($GLOBALS['site_content_cache'][$key]);
}

function client_image_url(?string $path): string
{
    $path = trim((string) $path);
    if ($path === '') {
        return '/favicon.svg';
    }
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
        return $path;
    }

    return '/images/clients/' . $path;
}

function image_url(?string $path): string
{
    $path = trim((string) $path);
    if ($path === '') {
        return '/favicon.svg';
    }
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
        return $path;
    }

    return '/' . ltrim($path, '/');
}

function slugify(string $value): string
{
    $value = preg_replace('/[^a-zA-Z0-9]+/', '-', $value) ?? '';

    return trim(strtolower($value), '-');
}

function unique_slug(string $table, string $slug, ?int $ignoreId = null): string
{
    $base = slugify($slug);
    if ($base === '') {
        $base = 'item';
    }
    $slug = $base;
    $suffix = 2;

    while (true) {
        $sql = 'SELECT id FROM ' . $table . ' WHERE slug = ?';
        $parameters = [$slug];
        if ($ignoreId !== null) {
            $sql .= ' AND id != ?';
            $parameters[] = $ignoreId;
        }
        if (fetch_one($sql, $parameters) === null) {
            return $slug;
        }
        $slug = $base . '-' . $suffix;
        $suffix++;
    }
}

function redirect(string $path): never
{
    header('Location: ' . (str_starts_with($path, 'http') ? $path : '/' . ltrim($path, '/')));
    exit;
}

function back(): never
{
    $referer = $_SERVER['HTTP_REFERER'] ?? '/';
    header('Location: ' . $referer);
    exit;
}

function flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function flash_errors(array $errors): void
{
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $_POST;
    unset($_SESSION['old']['_token'], $_SESSION['old']['_method']);
}

/** @return array<string, mixed> */
function pull_flash(): array
{
    $flash = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);

    return $flash;
}

/** @return array<string, string> */
function pull_errors(): array
{
    $errors = $_SESSION['errors'] ?? [];
    unset($_SESSION['errors']);

    return $errors;
}

function clear_old(): void
{
    unset($_SESSION['old']);
}

function old(string $key, string $default = ''): string
{
    return e($_SESSION['old'][$key] ?? $default);
}

function field_error(string $key): string
{
    $errors = $_SESSION['errors'] ?? [];

    return e($errors[$key] ?? '');
}

function csrf_token(): string
{
    if (empty($_SESSION['_token'])) {
        $_SESSION['_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (! is_string($token) || ! hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        require dirname(__DIR__) . '/views/errors/419.php';
        exit;
    }
}

function method_field(string $method): string
{
    return '<input type="hidden" name="_method" value="' . e($method) . '">';
}

function abort(int $code): never
{
    http_response_code($code);
    require dirname(__DIR__) . '/views/errors/' . $code . '.php';
    exit;
}

/** @param mixed $data */
function json_response($data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Render a view inside a layout.
 *
 * @param array<string, mixed> $data
 */
function view(string $name, array $data = [], ?string $layout = 'public'): void
{
    extract($data, EXTR_SKIP);
    $title = $title ?? config('app_name');

    ob_start();
    require dirname(__DIR__) . '/views/' . $name . '.php';
    $content = ob_get_clean();

    if ($layout === null) {
        echo $content;
        clear_old();

        return;
    }

    require dirname(__DIR__) . '/views/layouts/' . $layout . '.php';
    clear_old();
}

/** @param array<string, mixed> $data */
function partial(string $name, array $data = []): string
{
    extract($data, EXTR_SKIP);
    ob_start();
    require dirname(__DIR__) . '/views/' . $name . '.php';

    return ob_get_clean();
}
