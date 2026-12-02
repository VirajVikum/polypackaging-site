<?php

declare(strict_types=1);

function controller_api_product_types(): void
{
    $types = fetch_all('SELECT id, name, slug FROM product_types ORDER BY name');
    $result = [];

    foreach ($types as $type) {
        $first = fetch_one('SELECT slug FROM products WHERE product_type_id = ? ORDER BY id LIMIT 1', [$type['id']]);
        $result[] = [
            'id' => (int) $type['id'],
            'name' => $type['name'],
            'slug' => $type['slug'],
            'firstProductSlug' => $first['slug'] ?? null,
        ];
    }

    json_response($result);
}

function controller_api_product_paginate(): void
{
    $page = max(1, (int) ($_GET['page'] ?? 1));
    $perPage = 12;
    $total = (int) fetch_one('SELECT COUNT(*) AS count FROM products')['count'];
    $lastPage = max(1, (int) ceil($total / $perPage));
    $page = min($page, $lastPage);
    $products = fetch_all(
        'SELECT * FROM products ORDER BY id LIMIT ? OFFSET ?',
        [$perPage, ($page - 1) * $perPage]
    );

    json_response([
        'data' => $products,
        'current_page' => $page,
        'last_page' => $lastPage,
        'per_page' => $perPage,
        'total' => $total,
        'from' => $total === 0 ? null : (($page - 1) * $perPage) + 1,
        'to' => $total === 0 ? null : min($page * $perPage, $total),
    ]);
}

function controller_api_branches_list(): void
{
    $branches = fetch_all(
        'SELECT id, name, slug, address, contact1, email, image FROM branches ORDER BY name'
    );
    $branches = array_map(static function (array $branch): array {
        $branch['id'] = (int) $branch['id'];

        return $branch;
    }, $branches);

    json_response($branches);
}
