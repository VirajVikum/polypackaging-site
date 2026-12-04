<?php

declare(strict_types=1);

/** @return array<string, array<string, mixed>> */
function admin_resources(): array
{
    return [
        'products' => [
            'label' => 'Products',
            'singular' => 'Product',
            'table' => 'products',
            'directory' => 'product-types',
            'fields' => [
                ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'required' => true],
                ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'help' => 'Leave blank to generate from the title.'],
                ['name' => 'product_type_id', 'label' => 'Product type', 'type' => 'select', 'required' => true],
                ['name' => 'description', 'label' => 'Short description', 'type' => 'textarea'],
                ['name' => 'long_description', 'label' => 'Long description', 'type' => 'textarea'],
                ['name' => 'category', 'label' => 'Category', 'type' => 'text'],
                ['name' => 'image', 'label' => 'Product image', 'type' => 'image'],
            ],
        ],
        'product-types' => [
            'label' => 'Product Types',
            'singular' => 'Product Type',
            'table' => 'product_types',
            'directory' => 'product-types',
            'fields' => [
                ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'required' => true],
                ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'help' => 'Leave blank to generate from the name.'],
                ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
            ],
        ],
        'branches' => [
            'label' => 'Branches',
            'singular' => 'Branch',
            'table' => 'branches',
            'directory' => 'branches',
            'fields' => [
                ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'required' => true],
                ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'help' => 'Leave blank to generate from the name.'],
                ['name' => 'address', 'label' => 'Address', 'type' => 'textarea'],
                ['name' => 'contact1', 'label' => 'Primary contact', 'type' => 'text'],
                ['name' => 'contact2', 'label' => 'Secondary contact', 'type' => 'text'],
                ['name' => 'email', 'label' => 'Email address', 'type' => 'email'],
                ['name' => 'latitude', 'label' => 'Latitude', 'type' => 'text'],
                ['name' => 'longitude', 'label' => 'Longitude', 'type' => 'text'],
                ['name' => 'image', 'label' => 'Branch image', 'type' => 'image'],
            ],
        ],
        'news-events' => [
            'label' => 'News & Events',
            'singular' => 'News/Event',
            'table' => 'news_events',
            'directory' => 'news-events',
            'fields' => [
                ['name' => 'year', 'label' => 'Year / Date', 'type' => 'text'],
                ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'required' => true],
                ['name' => 'body', 'label' => 'Details', 'type' => 'textarea'],
                ['name' => 'images', 'label' => 'Images', 'type' => 'images', 'max' => 5, 'maxBytes' => 3145728],
            ],
        ],
    ];
}

/** @return array<string, array<string, mixed>> */
function admin_content_pages(): array
{
    return [
        'home' => ['title' => 'Homepage', 'kind' => 'home'],
        'about' => ['title' => 'About Us', 'kind' => 'html', 'key' => 'about.html'],
        'news-events' => ['title' => 'News & Events', 'kind' => 'intro', 'introKey' => 'news_events.intro'],
        'careers' => ['title' => 'Careers', 'kind' => 'html', 'key' => 'careers.html', 'introKey' => 'careers.intro'],
        'contact' => ['title' => 'Contact Us', 'kind' => 'contact'],
        'settings' => ['title' => 'Site Settings', 'kind' => 'settings'],
    ];
}

function controller_admin_index(): void
{
    require_admin();
    redirect('/admin/dashboard');
}

function controller_admin_dashboard(): void
{
    require_admin();
    view('admin/dashboard', [
        'title' => 'Admin Dashboard',
        'counts' => [
            'Products' => (int) db()->query('SELECT COUNT(*) FROM products')->fetchColumn(),
            'Product types' => (int) db()->query('SELECT COUNT(*) FROM product_types')->fetchColumn(),
            'Branches' => (int) db()->query('SELECT COUNT(*) FROM branches')->fetchColumn(),
            'Users' => (int) db()->query('SELECT COUNT(*) FROM users')->fetchColumn(),
        ],
    ], 'admin');
}

function controller_admin_resource_index(string $resource): void
{
    require_admin();
    $config = admin_resources()[$resource] ?? null;
    if ($config === null) {
        abort(404);
    }

    $items = fetch_all($resource === 'products'
        ? 'SELECT p.*, t.name AS product_type_name FROM products p LEFT JOIN product_types t ON t.id = p.product_type_id ORDER BY p.title'
        : 'SELECT * FROM ' . $config['table'] . ' ORDER BY id DESC');

    view('admin/resource-index', [
        'title' => $config['label'],
        'resource' => $resource,
        'config' => $config,
        'items' => $items,
        'intro' => $resource === 'news-events' ? (string) site_content('news_events.intro') : null,
    ], 'admin');
}

function controller_admin_resource_form(string $resource, ?int $id): void
{
    require_admin();
    $config = admin_resources()[$resource] ?? null;
    if ($config === null) {
        abort(404);
    }

    $item = $id === null ? [] : fetch_one('SELECT * FROM ' . $config['table'] . ' WHERE id = ?', [$id]);
    if ($id !== null && $item === null) {
        abort(404);
    }

    view('admin/resource-form', [
        'title' => ($id === null ? 'Create ' : 'Edit ') . $config['singular'],
        'resource' => $resource,
        'config' => $config,
        'item' => $item ?? [],
        'id' => $id,
        'productTypes' => fetch_all('SELECT id, name FROM product_types ORDER BY name'),
    ], 'admin');
}

/** @return array{0: array<string, string>, 1: array<string, string>} */
function admin_collect_resource_data(array $config): array
{
    $data = [];
    $errors = [];

    foreach ($config['fields'] as $field) {
        $name = (string) $field['name'];
        $value = trim((string) ($_POST[$name] ?? ''));
        $type = (string) $field['type'];

        if ($type === 'image') {
            $uploaded = handle_image_upload(
                uploaded_file($_FILES[$name] ?? []),
                (string) $config['directory'],
                $value
            );
            $data[$name] = $uploaded ?? $value;
            continue;
        }

        if ($type === 'images') {
            $max = (int) ($field['max'] ?? 5);
            $maxBytes = (int) ($field['maxBytes'] ?? MAX_UPLOAD_BYTES);
            $existing = json_decode((string) ($_POST[$name . '_existing'] ?? '[]'), true);
            $existing = is_array($existing) ? array_values(array_filter($existing, static fn ($v) => is_string($v) && $v !== '')) : [];
            $remove = $_POST[$name . '_remove'] ?? [];
            $remove = is_array($remove) ? $remove : [];
            $kept = array_values(array_filter($existing, static fn ($path) => ! in_array($path, $remove, true)));

            $uploads = uploaded_files_array($_FILES[$name] ?? []);
            foreach ($uploads as $upload) {
                if ((int) ($upload['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                    continue;
                }
                if (count($kept) >= $max) {
                    $errors[$name] = 'You can upload up to ' . $max . ' images.';
                    break;
                }
                $saved = handle_image_upload($upload, (string) $config['directory'], null, $maxBytes);
                if ($saved !== null && $saved !== '') {
                    $kept[] = $saved;
                }
            }

            $data[$name] = json_encode(array_slice($kept, 0, $max), JSON_UNESCAPED_SLASHES);
            continue;
        }

        if (($field['required'] ?? false) && $value === '') {
            $errors[$name] = 'The ' . strtolower((string) $field['label']) . ' field is required.';
        }
        $data[$name] = $value;
    }

    if (isset($data['slug'])) {
        $source = $data['slug'] !== '' ? $data['slug'] : ($data['name'] ?? $data['title'] ?? '');
        $data['slug'] = unique_slug((string) $config['table'], $source, admin_current_id());
    }

    if (isset($data['email']) && $data['email'] !== '' && ! filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }
    if (isset($data['product_type_id'])) {
        $exists = fetch_one('SELECT id FROM product_types WHERE id = ?', [$data['product_type_id']]);
        if ($exists === null) {
            $errors['product_type_id'] = 'Please choose a valid product type.';
        }
    }

    return [$data, $errors];
}

function admin_current_id(): ?int
{
    $matches = [];
    if (preg_match('#/admin/(?:products|product-types|branches|news-events)/(\d+)#', $_SERVER['REQUEST_URI'] ?? '', $matches) === 1) {
        return (int) $matches[1];
    }

    return null;
}

function controller_admin_resource_store(string $resource): void
{
    require_admin();
    $config = admin_resources()[$resource] ?? null;
    if ($config === null) {
        abort(404);
    }

    [$data, $errors] = admin_collect_resource_data($config);
    if ($errors !== []) {
        flash_errors($errors);
        back();
    }

    $data['created_at'] = now();
    $data['updated_at'] = now();
    $columns = array_keys($data);
    $placeholders = array_fill(0, count($columns), '?');
    execute_statement(
        'INSERT INTO ' . $config['table'] . ' (' . implode(', ', $columns) . ') VALUES (' . implode(', ', $placeholders) . ')',
        array_values($data)
    );

    flash($config['singular'] . ' created.');
    redirect('/admin/' . $resource);
}

function controller_admin_resource_update(string $resource, int $id): void
{
    require_admin();
    $config = admin_resources()[$resource] ?? null;
    if ($config === null) {
        abort(404);
    }
    if (fetch_one('SELECT id FROM ' . $config['table'] . ' WHERE id = ?', [$id]) === null) {
        abort(404);
    }

    [$data, $errors] = admin_collect_resource_data($config);
    if ($errors !== []) {
        flash_errors($errors);
        back();
    }

    $data['updated_at'] = now();
    $assignments = [];
    foreach (array_keys($data) as $column) {
        $assignments[] = $column . ' = ?';
    }
    $parameters = array_values($data);
    $parameters[] = $id;
    execute_statement('UPDATE ' . $config['table'] . ' SET ' . implode(', ', $assignments) . ' WHERE id = ?', $parameters);

    flash($config['singular'] . ' updated.');
    back();
}

function controller_admin_resource_delete(string $resource, int $id): void
{
    require_admin();
    $config = admin_resources()[$resource] ?? null;
    if ($config === null) {
        abort(404);
    }

    execute_statement('DELETE FROM ' . $config['table'] . ' WHERE id = ?', [$id]);
    flash($config['singular'] . ' deleted.');
    back();
}

function controller_admin_content_form(string $page): void
{
    require_admin();
    $pages = admin_content_pages();
    if (! isset($pages[$page])) {
        abort(404);
    }

    $config = $pages[$page];
    $viewName = $config['kind'] === 'home' ? 'admin/content-home' : 'admin/content';
    view($viewName, [
        'title' => $config['title'],
        'page' => $page,
        'config' => $config,
        'content' => $config['kind'] === 'html' ? (string) site_content($config['key']) : null,
        'intro' => isset($config['introKey']) ? (string) site_content($config['introKey']) : site_setting('contact.intro'),
        'appName' => site_setting('site.app_name', config('app_name')),
        'supportEmail' => site_setting('site.support_email'),
        'supportPhone' => site_setting('site.support_phone'),
        'whoWeAre' => (string) site_content('home.who_we_are'),
        'sliders' => site_json('home.slider_images'),
        'testimonials' => site_json('home.testimonials'),
        'clients' => site_json('home.client_images'),
    ], 'admin');
}

function controller_admin_content_save(string $page): void
{
    require_admin();
    $config = admin_content_pages()[$page] ?? null;
    if ($config === null) {
        abort(404);
    }

    if ($config['kind'] === 'html') {
        if (isset($config['introKey'])) {
            set_site_content($config['introKey'], trim((string) ($_POST['intro'] ?? '')));
            flash($config['title'] . ' intro updated. Page HTML is file-managed.');
            back();
        }

        flash($config['title'] . ' HTML is file-managed and cannot be updated from the admin panel.', 'error');
        back();
    }

    if ($config['kind'] === 'intro') {
        if (isset($config['introKey'])) {
            set_site_content($config['introKey'], trim((string) ($_POST['intro'] ?? '')));
        }
        flash($config['title'] . ' intro updated.');
        back();
    }

    if ($config['kind'] === 'contact') {
        set_site_content('contact.intro', trim((string) ($_POST['intro'] ?? '')));
        set_site_content('site.support_email', trim((string) ($_POST['support_email'] ?? '')));
        set_site_content('site.support_phone', trim((string) ($_POST['support_phone'] ?? '')));
        flash('Contact page updated.');
        back();
    }

    if ($config['kind'] === 'settings') {
        set_site_content('site.app_name', trim((string) ($_POST['app_name'] ?? '')));
        set_site_content('site.support_email', trim((string) ($_POST['support_email'] ?? '')));
        set_site_content('site.support_phone', trim((string) ($_POST['support_phone'] ?? '')));
        flash('Site settings updated.');
        back();
    }

    if ($config['kind'] !== 'home') {
        abort(404);
    }

    $sliders = [];
    $sliderFiles = $_FILES['slider_files'] ?? [];
    foreach ($_POST['sliders'] ?? [] as $index => $row) {
        $source = handle_image_upload(keyed_upload($sliderFiles, (string) $index), 'main-slider', trim((string) ($row['src'] ?? '')));
        $text = trim((string) ($row['text'] ?? ''));
        if (($source === null || $source === '') && $text === '') {
            continue;
        }
        $sliders[] = [
            'src' => $source ?? '',
            'alt' => trim((string) ($row['alt'] ?? '')),
            'text' => $text,
        ];
    }
    if ($sliders === []) {
        flash_errors(['sliders' => 'Add at least one slider image.']);
        back();
    }

    $testimonials = [];
    foreach ($_POST['testimonials'] ?? [] as $row) {
        $text = trim((string) ($row['text'] ?? ''));
        $name = trim((string) ($row['name'] ?? ''));
        if ($text === '' && $name === '') {
            continue;
        }
        $testimonials[] = [
            'text' => $text,
            'name' => $name,
            'role' => (string) ($row['role'] ?? ''),
            'company' => (string) ($row['company'] ?? ''),
            'companyClass' => (string) ($row['companyClass'] ?? ''),
        ];
    }

    $clients = [];
    $clientFiles = $_FILES['client_files'] ?? [];
    foreach ($_POST['clients'] ?? [] as $index => $row) {
        $source = handle_image_upload(keyed_upload($clientFiles, (string) $index), 'clients', trim((string) ($row['image'] ?? '')));
        if ($source !== null && $source !== '') {
            $clients[] = $source;
        }
    }

    set_site_content('home.who_we_are', trim((string) ($_POST['who_we_are'] ?? '')));
    set_site_content('home.slider_images', $sliders);
    set_site_content('home.testimonials', $testimonials);
    set_site_content('home.client_images', $clients);
    flash('Homepage content updated.');
    back();
}

function controller_admin_users_index(): void
{
    require_admin();
    view('admin/users/index', [
        'title' => 'Users',
        'users' => fetch_all('SELECT * FROM users ORDER BY id'),
        'currentUserId' => (int) auth_user()['id'],
    ], 'admin');
}

function controller_admin_users_form(?int $id): void
{
    require_admin();
    $user = $id === null ? [] : fetch_one('SELECT * FROM users WHERE id = ?', [$id]);
    if ($id !== null && $user === null) {
        abort(404);
    }

    view('admin/users/form', [
        'title' => $id === null ? 'Create user' : 'Edit user',
        'user' => $user ?? [],
        'id' => $id,
    ], 'admin');
}

function controller_admin_users_create(): void
{
    require_admin();
    [$data, $errors] = admin_collect_user_data(null);
    if ($errors !== []) {
        flash_errors($errors);
        back();
    }

    $verified = isset($_POST['email_verified']) ? now() : null;
    execute_statement(
        'INSERT INTO users (name, email, password, role, email_verified_at, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?)',
        [$data['name'], $data['email'], password_hash($data['password'], PASSWORD_BCRYPT), $data['role'], $verified, now(), now()]
    );

    if ($verified === null && config('must_verify_email')) {
        $created = fetch_one('SELECT * FROM users WHERE email = ?', [$data['email']]);
        if ($created !== null) {
            send_verification_email($created);
        }
    }

    flash('User created.');
    redirect('/admin/users');
}

function controller_admin_users_update(int $id): void
{
    require_admin();
    $user = fetch_one('SELECT * FROM users WHERE id = ?', [$id]);
    if ($user === null) {
        abort(404);
    }

    [$data, $errors] = admin_collect_user_data($id);
    if ($errors !== []) {
        flash_errors($errors);
        back();
    }

    if ($user['role'] === 'admin' && $data['role'] !== 'admin' && admin_count('admin', $id) === 0) {
        flash_errors(['role' => 'You cannot demote the last administrator.']);
        back();
    }

    $verified = isset($_POST['email_verified']) ? ($user['email_verified_at'] ?? now()) : null;
    $parameters = [$data['name'], $data['email'], $data['role'], $verified, now()];
    $sql = 'UPDATE users SET name = ?, email = ?, role = ?, email_verified_at = ?, updated_at = ?';
    if ($data['password'] !== '') {
        $sql .= ', password = ?';
        $parameters[] = password_hash($data['password'], PASSWORD_BCRYPT);
    }
    $sql .= ' WHERE id = ?';
    $parameters[] = $id;
    execute_statement($sql, $parameters);

    if ((int) auth_user()['id'] === $id) {
        $updated = fetch_one('SELECT * FROM users WHERE id = ?', [$id]);
        if ($updated !== null) {
            set_auth_user_cache($updated);
        }
    }

    flash('User updated.');
    back();
}

function controller_admin_users_delete(int $id): void
{
    require_admin();
    if ((int) auth_user()['id'] === $id) {
        flash_errors(['delete' => 'You cannot delete your own account.']);
        back();
    }

    $user = fetch_one('SELECT * FROM users WHERE id = ?', [$id]);
    if ($user === null) {
        abort(404);
    }
    if ($user['role'] === 'admin' && admin_count('admin', $id) === 0) {
        flash_errors(['delete' => 'You cannot delete the last administrator.']);
        back();
    }

    execute_statement('DELETE FROM password_reset_tokens WHERE email = ?', [$user['email']]);
    execute_statement('DELETE FROM users WHERE id = ?', [$id]);
    flash('User deleted.');
    back();
}

/** @return array{0: array<string, string>, 1: array<string, string>} */
function admin_collect_user_data(?int $id): array
{
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
    $role = (string) ($_POST['role'] ?? 'user');
    $password = (string) ($_POST['password'] ?? '');
    $confirmation = (string) ($_POST['password_confirmation'] ?? '');
    $errors = [];

    if ($name === '') {
        $errors['name'] = 'The name field is required.';
    }
    if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    } else {
        $sql = 'SELECT id FROM users WHERE email = ?';
        $parameters = [$email];
        if ($id !== null) {
            $sql .= ' AND id != ?';
            $parameters[] = $id;
        }
        if (fetch_one($sql, $parameters) !== null) {
            $errors['email'] = 'This email address is already registered.';
        }
    }
    if (! in_array($role, ['user', 'admin'], true)) {
        $errors['role'] = 'Please choose a valid role.';
    }
    if (($id === null || $password !== '') && strlen($password) < 8) {
        $errors['password'] = 'The password must be at least 8 characters.';
    }
    if ($password !== $confirmation && ($id === null || $password !== '')) {
        $errors['password_confirmation'] = 'The password confirmation does not match.';
    }

    return [['name' => $name, 'email' => $email, 'role' => $role, 'password' => $password], $errors];
}

function admin_count(string $role, ?int $excludeId = null): int
{
    $sql = 'SELECT COUNT(*) FROM users WHERE role = ?';
    $parameters = [$role];
    if ($excludeId !== null) {
        $sql .= ' AND id != ?';
        $parameters[] = $excludeId;
    }
    $statement = db()->prepare($sql);
    $statement->execute($parameters);

    return (int) $statement->fetchColumn();
}
