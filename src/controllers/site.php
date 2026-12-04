<?php

declare(strict_types=1);

function controller_home(): void
{
    $types = fetch_all('SELECT id, name, slug, description FROM product_types ORDER BY id');
    $productTypes = [];

    foreach ($types as $type) {
        $products = fetch_all(
            'SELECT id, title, description, image, slug FROM products WHERE product_type_id = ? ORDER BY RANDOM() LIMIT 2',
            [$type['id']]
        );
        if ($products !== []) {
            $type['products'] = $products;
            $productTypes[] = $type;
        }
    }

    view('home', ['title' => 'Polypackaging Pvt Ltd', 'productTypes' => $productTypes]);
}

function controller_about(): void
{
    view('about', ['title' => 'About Us']);
}

function controller_products_index(): void
{
    $types = fetch_all('SELECT id, name, slug, description FROM product_types ORDER BY name');
    $requestedSlug = isset($_GET['type']) ? (string) $_GET['type'] : null;

    $selectedType = null;
    if ($requestedSlug !== null) {
        foreach ($types as $type) {
            if ($type['slug'] === $requestedSlug) {
                $selectedType = $type;
                break;
            }
        }
    } elseif ($types !== []) {
        $selectedType = $types[0];
    }

    $products = $selectedType === null
        ? []
        : fetch_all('SELECT * FROM products WHERE product_type_id = ? ORDER BY id', [$selectedType['id']]);

    view('products/index', [
        'title' => 'Our Products',
        'groupedProducts' => $types,
        'selectedType' => $selectedType,
        'selectedProducts' => $products,
    ]);
}

function controller_product_show(string $slug): void
{
    $product = fetch_one(
        'SELECT p.*, t.name AS type_name, t.slug AS type_slug, t.description AS type_description
         FROM products p LEFT JOIN product_types t ON t.id = p.product_type_id
         WHERE p.slug = ?',
        [$slug]
    );
    if ($product === null) {
        abort(404);
    }

    $related = fetch_all(
        'SELECT id, title, slug, image FROM products WHERE product_type_id = ? AND id != ? ORDER BY id LIMIT 6',
        [$product['product_type_id'], $product['id']]
    );

    view('products/show', [
        'title' => $product['title'],
        'product' => $product,
        'relatedProducts' => $related,
    ]);
}

function controller_branches_index(): void
{
    $branches = fetch_all('SELECT * FROM branches ORDER BY name');
    view('branches/index', ['title' => 'Our Branches', 'branches' => $branches]);
}

function controller_branch_show(string $slug): void
{
    $branch = fetch_one('SELECT * FROM branches WHERE slug = ?', [$slug]);
    if ($branch === null) {
        abort(404);
    }
    $otherBranches = fetch_all('SELECT * FROM branches WHERE id != ? ORDER BY name', [$branch['id']]);

    view('branches/show', [
        'title' => $branch['name'],
        'branch' => $branch,
        'otherBranches' => $otherBranches,
    ]);
}

function controller_news_events(): void
{
    $items = fetch_all('SELECT * FROM news_events ORDER BY id DESC');

    view('news-events', [
        'title' => 'News and Events',
        'items' => $items,
    ]);
}

function controller_careers(): void
{
    view('careers', ['title' => 'Careers']);
}

function controller_contact(): void
{
    view('contact', ['title' => 'Contact Us']);
}

function controller_dashboard(): void
{
    require_verified();
    view('dashboard', ['title' => 'Dashboard']);
}
