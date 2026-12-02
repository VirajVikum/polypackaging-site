<?php

declare(strict_types=1);

function controller_login_form(): void
{
    if (auth_user() !== null) {
        redirect('/dashboard');
    }
    view('auth/login', [
        'title' => 'Log in',
        'layout' => 'auth',
        'layoutTitle' => 'Log in to your account',
        'layoutDescription' => 'Enter your email and password below to log in',
        'status' => isset($_GET['status']) ? (string) $_GET['status'] : null,
        'canResetPassword' => true,
        'canRegister' => true,
    ], 'auth');
}

function controller_login(): void
{
    $email = (string) ($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $remember = isset($_POST['remember']);

    $user = attempt_login($email, $password);
    if ($user === null) {
        flash_errors(['email' => 'These credentials do not match our records.']);
        back();
    }

    if (two_factor_enabled($user)) {
        $_SESSION['pending_2fa_user_id'] = (int) $user['id'];
        $_SESSION['pending_2fa_remember'] = $remember;
        redirect('/two-factor-challenge');
    }

    login_with_user($user, $remember);
    redirect(pending_redirect());
}

function pending_redirect(): string
{
    $intended = $_SESSION['intended_url'] ?? null;
    unset($_SESSION['intended_url']);

    return is_string($intended) && str_starts_with($intended, '/') ? $intended : '/dashboard';
}

function controller_logout(): void
{
    logout_user();
    redirect('/');
}

function controller_register_form(): void
{
    if (auth_user() !== null) {
        redirect('/dashboard');
    }
    view('auth/register', [
        'title' => 'Register',
        'layout' => 'auth',
        'layoutTitle' => 'Create an account',
        'layoutDescription' => 'Enter your details below to create your account',
    ], 'auth');
}

function controller_register(): void
{
    $name = (string) ($_POST['name'] ?? '');
    $email = (string) ($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $confirmation = (string) ($_POST['password_confirmation'] ?? '');

    $errors = validate_registration($name, $email, $password, $confirmation);
    if ($errors !== null) {
        flash_errors($errors);
        back();
    }

    $user = create_user($name, $email, $password);
    if (config('must_verify_email')) {
        send_verification_email($user);
        login_with_user($user);
        flash('Please check your email to verify your address.');
        redirect('/email/verify');
    }

    login_with_user($user);
    redirect('/dashboard');
}

function controller_forgot_password_form(): void
{
    view('auth/forgot-password', [
        'title' => 'Forgot password',
        'layout' => 'auth',
        'layoutTitle' => 'Forgot password',
        'layoutDescription' => 'Enter your email to receive a password reset link',
        'status' => isset($_GET['status']) ? (string) $_GET['status'] : null,
    ], 'auth');
}

function controller_forgot_password(): void
{
    $email = (string) ($_POST['email'] ?? '');
    if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash_errors(['email' => 'Please enter a valid email address.']);
        back();
    }

    request_password_reset($email);
    flash('If that email address exists, a password reset link has been sent.', 'success');
    back();
}

function controller_reset_password_form(string $token): void
{
    view('auth/reset-password', [
        'title' => 'Reset password',
        'layout' => 'auth',
        'layoutTitle' => 'Reset password',
        'layoutDescription' => 'Please enter your new password below',
        'token' => $token,
        'email' => (string) ($_GET['email'] ?? ''),
    ], 'auth');
}

function controller_reset_password(): void
{
    $email = (string) ($_POST['email'] ?? '');
    $token = (string) ($_POST['token'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $confirmation = (string) ($_POST['password_confirmation'] ?? '');

    $errors = validate_new_password($password, $confirmation);
    if ($errors !== null) {
        flash_errors($errors);
        back();
    }
    if (! reset_user_password($email, $token, $password)) {
        flash_errors(['email' => 'The password reset link is invalid or has expired.']);
        back();
    }

    redirect('/login?status=password-reset');
}

function controller_verify_email_form(): void
{
    require_auth();
    view('auth/verify-email', [
        'title' => 'Verify email',
        'layout' => 'auth',
        'layoutTitle' => 'Verify email',
        'layoutDescription' => 'Please verify your email address by clicking on the link we just emailed to you.',
        'status' => isset($_GET['status']) ? (string) $_GET['status'] : null,
    ], 'auth');
}

function controller_send_verification_email(): void
{
    require_auth();
    $user = auth_user();
    if ($user !== null) {
        send_verification_email($user);
    }
    flash('A new verification link has been sent to your email address.');
    back();
}

function controller_verify_email_link(int $id, string $hash): void
{
    if (! verify_email_address($id, $hash)) {
        redirect('/email/verify?status=invalid-link');
    }
    redirect(auth_user() === null ? '/login?status=email-verified' : '/dashboard?status=email-verified');
}

function controller_confirm_password_form(): void
{
    require_auth();
    view('auth/confirm-password', [
        'title' => 'Confirm password',
        'layout' => 'auth',
        'layoutTitle' => 'Confirm your password',
        'layoutDescription' => 'This is a secure area of the application. Please confirm your password before continuing.',
    ], 'auth');
}

function controller_confirm_password(): void
{
    require_auth();
    $user = auth_user();
    $password = (string) ($_POST['password'] ?? '');
    if ($user === null || ! password_verify($password, $user['password'])) {
        flash_errors(['password' => 'The provided password is incorrect.']);
        back();
    }
    confirm_password();
    redirect(pending_redirect());
}

function controller_two_factor_challenge_form(): void
{
    if (empty($_SESSION['pending_2fa_user_id'])) {
        redirect('/login');
    }
    view('auth/two-factor-challenge', [
        'title' => 'Two-factor authentication',
        'layout' => 'auth',
        'layoutTitle' => 'Authentication code',
        'layoutDescription' => 'Enter the authentication code provided by your authenticator application.',
    ], 'auth');
}

function controller_two_factor_challenge(): void
{
    $userId = $_SESSION['pending_2fa_user_id'] ?? null;
    if ($userId === null) {
        redirect('/login');
    }
    $user = fetch_one('SELECT * FROM users WHERE id = ?', [$userId]);
    if ($user === null) {
        unset($_SESSION['pending_2fa_user_id']);
        redirect('/login');
    }

    $recovery = isset($_POST['recovery_code']);
    $code = $recovery ? (string) ($_POST['recovery_code'] ?? '') : (string) ($_POST['code'] ?? '');

    if (! verify_second_factor($user, $code, $recovery)) {
        flash_errors([$recovery ? 'recovery_code' : 'code' => 'The provided code is invalid.']);
        back();
    }

    login_with_user($user, (bool) ($_SESSION['pending_2fa_remember'] ?? false));
    redirect(pending_redirect());
}
