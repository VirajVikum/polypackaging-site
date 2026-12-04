<?php

declare(strict_types=1);

/**
 * SQLite connection and small query helpers used throughout the application.
 */

function db(): PDO
{
    static $connection = null;

    if ($connection === null) {
        $connection = new PDO('sqlite:' . dirname(__DIR__) . '/data/database.sqlite', null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $connection->exec('PRAGMA foreign_keys = ON');
        $connection->exec('PRAGMA journal_mode = WAL');
        ensure_schema($connection);
    }

    return $connection;
}

function ensure_schema(PDO $connection): void
{
    $connection->exec(<<<'SQL'
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            email_verified_at TEXT,
            password TEXT NOT NULL,
            two_factor_secret TEXT,
            two_factor_recovery_codes TEXT,
            two_factor_confirmed_at TEXT,
            remember_token TEXT,
            role TEXT NOT NULL DEFAULT 'user',
            created_at TEXT,
            updated_at TEXT
        );
        CREATE TABLE IF NOT EXISTS password_reset_tokens (
            email TEXT PRIMARY KEY,
            token TEXT NOT NULL,
            created_at TEXT
        );
        CREATE TABLE IF NOT EXISTS product_types (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            description TEXT,
            slug TEXT NOT NULL UNIQUE,
            created_at TEXT,
            updated_at TEXT
        );
        CREATE TABLE IF NOT EXISTS products (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            description TEXT,
            long_description TEXT,
            image TEXT,
            slug TEXT NOT NULL UNIQUE,
            category TEXT,
            created_at TEXT,
            updated_at TEXT,
            product_type_id INTEGER NOT NULL REFERENCES product_types(id) ON DELETE CASCADE
        );
        CREATE TABLE IF NOT EXISTS branches (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            slug TEXT NOT NULL UNIQUE,
            address TEXT,
            contact1 TEXT,
            contact2 TEXT,
            email TEXT,
            image TEXT,
            created_at TEXT,
            updated_at TEXT,
            latitude TEXT,
            longitude TEXT
        );
        CREATE TABLE IF NOT EXISTS news_events (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            year TEXT,
            title TEXT NOT NULL,
            body TEXT,
            images TEXT,
            created_at TEXT,
            updated_at TEXT
        );
        CREATE TABLE IF NOT EXISTS site_content (
            key TEXT PRIMARY KEY,
            value TEXT NOT NULL,
            updated_at TEXT
        );
        CREATE INDEX IF NOT EXISTS idx_products_type ON products(product_type_id);
        SQL);

    if (! column_exists($connection, 'users', 'role')) {
        $connection->exec("ALTER TABLE users ADD COLUMN role TEXT NOT NULL DEFAULT 'user'");
    }
    if (! column_exists($connection, 'news_events', 'images')) {
        $connection->exec('ALTER TABLE news_events ADD COLUMN images TEXT');
    }

    seed_site_content($connection);
    seed_news_events($connection);

    $adminCount = (int) $connection->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
    if ($adminCount === 0) {
        $connection->exec("UPDATE users SET role = 'admin' WHERE email = 'test@example.com'");
    }
}

function column_exists(PDO $connection, string $table, string $column): bool
{
    $statement = $connection->prepare('PRAGMA table_info(' . $table . ')');
    $statement->execute();

    foreach ($statement->fetchAll() as $row) {
        if ($row['name'] === $column) {
            return true;
        }
    }

    return false;
}

function seed_site_content(PDO $connection): void
{
    $defaults = require __DIR__ . '/content-defaults.php';
    $statement = $connection->prepare('INSERT OR IGNORE INTO site_content (key, value, updated_at) VALUES (?, ?, ?)');
    $timestamp = now();

    foreach ($defaults as $key => $value) {
        $stored = is_array($value) ? json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : (string) $value;
        $statement->execute([$key, $stored, $timestamp]);
    }
}

function seed_news_events(PDO $connection): void
{
    $count = (int) $connection->query('SELECT COUNT(*) FROM news_events')->fetchColumn();
    if ($count > 0) {
        return;
    }

    $timestamp = date('Y-m-d H:i:s');
    $statement = $connection->prepare('INSERT INTO news_events (year, title, body, created_at, updated_at) VALUES (?, ?, ?, ?, ?)');
    $items = [
        ['2026', 'New flexible packaging solutions', 'Explore our latest food-safe and eco-friendly packaging options designed for a wide range of industries.'],
        ['2026', 'Commitment to sustainability', 'Our recycling initiatives continue to help clients reduce waste while keeping their products protected.'],
    ];

    foreach ($items as $item) {
        $statement->execute([$item[0], $item[1], $item[2], $timestamp, $timestamp]);
    }
}

/**
 * @return array<int, array<string, mixed>>
 */
function fetch_all(string $sql, array $parameters = []): array
{
    $statement = db()->prepare($sql);
    $statement->execute($parameters);

    return $statement->fetchAll();
}

/**
 * @return array<string, mixed>|null
 */
function fetch_one(string $sql, array $parameters = []): ?array
{
    $statement = db()->prepare($sql);
    $statement->execute($parameters);
    $row = $statement->fetch();

    return $row === false ? null : $row;
}

function execute_statement(string $sql, array $parameters = []): PDOStatement
{
    $statement = db()->prepare($sql);
    $statement->execute($parameters);

    return $statement;
}

function now(): string
{
    return date('Y-m-d H:i:s');
}
