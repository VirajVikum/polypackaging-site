<?php

declare(strict_types=1);

$path = '/' . trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/', '/');
$path = $path === '/' ? '/' : rtrim($path, '/');
$httpMethod = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
$method = strtoupper((string) ($_POST['_method'] ?? $httpMethod));

if ($httpMethod === 'POST') {
    verify_csrf();
}

$matched = true;

switch (true) {
    case $method === 'GET' && $path === '/':
        controller_home();
        break;
    case $method === 'GET' && $path === '/aboutus':
        controller_about();
        break;
    case $method === 'GET' && $path === '/products':
        controller_products_index();
        break;
    case $method === 'GET' && $path === '/products/api/types':
        controller_api_product_types();
        break;
    case $method === 'GET' && $path === '/products/api/paginate':
        controller_api_product_paginate();
        break;
    case $method === 'GET' && preg_match('#^/products/([^/]+)$#', $path, $matches) === 1:
        controller_product_show(rawurldecode($matches[1]));
        break;
    case $method === 'GET' && $path === '/branches':
        controller_branches_index();
        break;
    case $method === 'GET' && $path === '/branches/api/list':
        controller_api_branches_list();
        break;
    case $method === 'GET' && preg_match('#^/branches/([^/]+)$#', $path, $matches) === 1:
        controller_branch_show(rawurldecode($matches[1]));
        break;
    case $method === 'GET' && $path === '/news-events':
        controller_news_events();
        break;
    case $method === 'GET' && $path === '/careers':
        controller_careers();
        break;
    case $method === 'GET' && $path === '/contact':
        controller_contact();
        break;
    case $method === 'GET' && $path === '/dashboard':
        controller_dashboard();
        break;

    case $method === 'GET' && $path === '/login':
        controller_login_form();
        break;
    case $method === 'POST' && $path === '/login':
        controller_login();
        break;
    case $method === 'POST' && $path === '/logout':
        controller_logout();
        break;
    case $method === 'GET' && $path === '/register':
        controller_register_form();
        break;
    case $method === 'POST' && $path === '/register':
        controller_register();
        break;
    case $method === 'GET' && $path === '/forgot-password':
        controller_forgot_password_form();
        break;
    case $method === 'POST' && $path === '/forgot-password':
        controller_forgot_password();
        break;
    case $method === 'GET' && preg_match('#^/reset-password/([^/]+)$#', $path, $matches) === 1:
        controller_reset_password_form(rawurldecode($matches[1]));
        break;
    case $method === 'POST' && $path === '/reset-password':
        controller_reset_password();
        break;
    case $method === 'GET' && $path === '/email/verify':
        controller_verify_email_form();
        break;
    case $method === 'POST' && $path === '/email/verification-notification':
        controller_send_verification_email();
        break;
    case $method === 'GET' && preg_match('#^/email/verify/(\d+)/([^/]+)$#', $path, $matches) === 1:
        controller_verify_email_link((int) $matches[1], rawurldecode($matches[2]));
        break;
    case $method === 'GET' && $path === '/user/confirm-password':
        controller_confirm_password_form();
        break;
    case $method === 'POST' && $path === '/user/confirm-password':
        controller_confirm_password();
        break;
    case $method === 'GET' && $path === '/two-factor-challenge':
        controller_two_factor_challenge_form();
        break;
    case $method === 'POST' && $path === '/two-factor-challenge':
        controller_two_factor_challenge();
        break;

    case $method === 'GET' && $path === '/settings':
        controller_settings_index();
        break;
    case $method === 'GET' && $path === '/settings/profile':
        controller_profile_form();
        break;
    case ($method === 'POST' || $method === 'PATCH') && $path === '/settings/profile':
        controller_profile_update();
        break;
    case ($method === 'POST' || $method === 'DELETE') && $path === '/settings/profile':
        controller_profile_destroy();
        break;
    case $method === 'GET' && $path === '/settings/security':
        controller_security_form();
        break;
    case ($method === 'POST' || $method === 'PUT') && $path === '/settings/password':
        controller_password_update();
        break;
    case $method === 'POST' && $path === '/two-factor/enable':
        controller_two_factor_enable();
        break;
    case $method === 'POST' && $path === '/two-factor/confirm':
        controller_two_factor_confirm();
        break;
    case $method === 'POST' && $path === '/two-factor/disable':
        controller_two_factor_disable();
        break;
    case $method === 'POST' && $path === '/two-factor/recovery-codes':
        controller_two_factor_recovery_codes();
        break;
    case $method === 'GET' && $path === '/settings/appearance':
        controller_appearance_form();
        break;
    case $method === 'POST' && $path === '/settings/appearance':
        controller_appearance_update();
        break;

    case $method === 'GET' && $path === '/admin':
        controller_admin_index();
        break;
    case $method === 'GET' && $path === '/admin/dashboard':
        controller_admin_dashboard();
        break;
    case $method === 'GET' && preg_match('#^/admin/(products|product-types|branches|news-events)$#', $path, $matches) === 1:
        controller_admin_resource_index($matches[1]);
        break;
    case $method === 'GET' && preg_match('#^/admin/(products|product-types|branches|news-events)/create$#', $path, $matches) === 1:
        controller_admin_resource_form($matches[1], null);
        break;
    case $method === 'POST' && preg_match('#^/admin/(products|product-types|branches|news-events)/store$#', $path, $matches) === 1:
        controller_admin_resource_store($matches[1]);
        break;
    case $method === 'GET' && preg_match('#^/admin/(products|product-types|branches|news-events)/(\d+)/edit$#', $path, $matches) === 1:
        controller_admin_resource_form($matches[1], (int) $matches[2]);
        break;
    case $method === 'POST' && preg_match('#^/admin/(products|product-types|branches|news-events)/(\d+)/update$#', $path, $matches) === 1:
        controller_admin_resource_update($matches[1], (int) $matches[2]);
        break;
    case $method === 'POST' && preg_match('#^/admin/(products|product-types|branches|news-events)/(\d+)/delete$#', $path, $matches) === 1:
        controller_admin_resource_delete($matches[1], (int) $matches[2]);
        break;

    case $method === 'GET' && preg_match('#^/admin/content/([a-z-]+)$#', $path, $matches) === 1:
        controller_admin_content_form($matches[1]);
        break;
    case $method === 'POST' && preg_match('#^/admin/content/([a-z-]+)$#', $path, $matches) === 1:
        controller_admin_content_save($matches[1]);
        break;

    case $method === 'GET' && $path === '/admin/users':
        controller_admin_users_index();
        break;
    case $method === 'GET' && $path === '/admin/users/create':
        controller_admin_users_form(null);
        break;
    case $method === 'POST' && $path === '/admin/users/store':
        controller_admin_users_create();
        break;
    case $method === 'GET' && preg_match('#^/admin/users/(\d+)/edit$#', $path, $matches) === 1:
        controller_admin_users_form((int) $matches[1]);
        break;
    case $method === 'POST' && preg_match('#^/admin/users/(\d+)/update$#', $path, $matches) === 1:
        controller_admin_users_update((int) $matches[1]);
        break;
    case $method === 'POST' && preg_match('#^/admin/users/(\d+)/delete$#', $path, $matches) === 1:
        controller_admin_users_delete((int) $matches[1]);
        break;

    default:
        $matched = false;
        break;
}

if (! $matched) {
    abort(404);
}
