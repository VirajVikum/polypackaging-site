<?php

declare(strict_types=1);

function controller_settings_index(): void
{
    redirect('/settings/profile');
}

function controller_profile_form(): void
{
    require_auth();
    view('settings/profile', [
        'title' => 'Profile settings',
        'layout' => 'settings',
        'user' => auth_user(),
        'mustVerifyEmail' => (bool) config('must_verify_email'),
        'status' => isset($_GET['status']) ? (string) $_GET['status'] : null,
    ], 'settings');
}

function controller_profile_update(): void
{
    require_auth();
    $user = auth_user();
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
    $errors = [];

    if ($name === '') {
        $errors['name'] = 'The name field is required.';
    }
    if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    } else {
        $duplicate = fetch_one('SELECT id FROM users WHERE email = ? AND id != ?', [$email, $user['id']]);
        if ($duplicate !== null) {
            $errors['email'] = 'This email address is already registered.';
        }
    }
    if ($errors !== []) {
        flash_errors($errors);
        back();
    }

    $emailChanged = $email !== $user['email'];
    execute_statement(
        'UPDATE users SET name = ?, email = ?, email_verified_at = ?, updated_at = ? WHERE id = ?',
        [$name, $email, $emailChanged && config('must_verify_email') ? null : $user['email_verified_at'], now(), $user['id']]
    );

    $updated = fetch_one('SELECT * FROM users WHERE id = ?', [$user['id']]);
    set_auth_user_cache($updated);
    if ($emailChanged && config('must_verify_email')) {
        send_verification_email($updated);
    }

    flash('Profile information updated.');
    back();
}

function controller_profile_destroy(): void
{
    require_verified();
    $user = auth_user();
    $password = (string) ($_POST['password'] ?? '');
    if ($user === null || ! password_verify($password, $user['password'])) {
        flash_errors(['password' => 'The provided password is incorrect.']);
        back();
    }

    execute_statement('DELETE FROM password_reset_tokens WHERE email = ?', [$user['email']]);
    execute_statement('DELETE FROM users WHERE id = ?', [$user['id']]);
    logout_user();
    redirect('/?status=account-deleted');
}

function controller_security_form(): void
{
    require_verified();
    $user = auth_user();
    view('settings/security', [
        'title' => 'Security settings',
        'layout' => 'settings',
        'user' => $user,
        'twoFactorEnabled' => two_factor_enabled($user),
        'canManageTwoFactor' => true,
        'requiresConfirmation' => true,
        'setup' => $_SESSION['two_factor_setup'] ?? null,
        'recoveryCodes' => $_SESSION['recovery_codes'] ?? null,
    ], 'settings');
    unset($_SESSION['two_factor_setup'], $_SESSION['recovery_codes']);
}

function controller_password_update(): void
{
    require_auth();
    $user = auth_user();
    $current = (string) ($_POST['current_password'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $confirmation = (string) ($_POST['password_confirmation'] ?? '');
    $errors = [];

    if ($user === null || ! password_verify($current, $user['password'])) {
        $errors['current_password'] = 'The provided password is incorrect.';
    }
    $passwordErrors = validate_new_password($password, $confirmation);
    if ($passwordErrors !== null) {
        $errors = array_merge($errors, $passwordErrors);
    }
    if ($errors !== []) {
        flash_errors($errors);
        back();
    }

    execute_statement('UPDATE users SET password = ?, updated_at = ? WHERE id = ?', [password_hash($password, PASSWORD_BCRYPT), now(), $user['id']]);
    confirm_password();
    flash('Your password has been updated.');
    back();
}

function controller_two_factor_enable(): void
{
    require_password_confirmed();
    $user = auth_user();
    if ($user === null) {
        redirect('/settings/security');
    }
    if (two_factor_enabled($user)) {
        flash('Two-factor authentication is already enabled.', 'error');
        back();
    }

    $setup = start_two_factor_setup($user);
    $_SESSION['two_factor_setup'] = $setup;
    flash('Scan the QR code with your authenticator app, then enter a code to confirm.');
    back();
}

function controller_two_factor_confirm(): void
{
    require_password_confirmed();
    $user = auth_user();
    $code = (string) ($_POST['code'] ?? '');
    if ($user === null || ! confirm_two_factor_setup($user, $code)) {
        flash_errors(['code' => 'The provided code is invalid.']);
        back();
    }

    $_SESSION['recovery_codes'] = $_SESSION['two_factor_setup']['codes'] ?? [];
    unset($_SESSION['two_factor_setup']);
    flash('Two-factor authentication enabled. Store your recovery codes somewhere safe.');
    back();
}

function controller_two_factor_disable(): void
{
    require_password_confirmed();
    $user = auth_user();
    $password = (string) ($_POST['password'] ?? '');
    if ($user === null || ! password_verify($password, $user['password'])) {
        flash_errors(['password' => 'The provided password is incorrect.']);
        back();
    }

    disable_two_factor($user);
    flash('Two-factor authentication disabled.');
    back();
}

function controller_two_factor_recovery_codes(): void
{
    require_password_confirmed();
    $user = auth_user();
    if ($user === null) {
        redirect('/settings/security');
    }
    $_SESSION['recovery_codes'] = regenerate_recovery_codes($user);
    flash('Here are your new recovery codes. The previous codes no longer work.');
    back();
}

function controller_appearance_form(): void
{
    require_auth();
    view('settings/appearance', ['title' => 'Appearance settings', 'layout' => 'settings'], 'settings');
}

function controller_appearance_update(): void
{
    require_auth();
    $appearance = (string) ($_POST['appearance'] ?? 'system');
    if (! in_array($appearance, ['light', 'dark', 'system'], true)) {
        $appearance = 'system';
    }
    $_SESSION['appearance'] = $appearance;
    setcookie('polypack_appearance', $appearance, [
        'expires' => time() + (60 * 60 * 24 * 365),
        'path' => '/',
        'httponly' => false,
        'samesite' => 'Lax',
    ]);
    flash('Appearance updated.');
    back();
}
