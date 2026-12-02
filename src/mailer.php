<?php

declare(strict_types=1);

/**
 * Lightweight mail helper. Messages are always written to data/mail.log so the
 * local development environment has a permanent record. Set mail_enabled to
 * true in config.php to also send real mail through PHP's mail() function.
 */
function send_mail(string $to, string $subject, string $body, ?string $actionUrl = null): bool
{
    $entry = '[' . now() . '] To: ' . $to . ' | Subject: ' . $subject . PHP_EOL . $body . PHP_EOL;
    if ($actionUrl !== null) {
        $entry .= 'Link: ' . config('app_url') . $actionUrl . PHP_EOL;
    }
    $entry .= str_repeat('-', 60) . PHP_EOL;
    file_put_contents(dirname(__DIR__) . '/data/mail.log', $entry, FILE_APPEND | LOCK_EX);

    if (config('mail_enabled')) {
        $headers = 'From: ' . config('support_email') . "\r\n" . 'Reply-To: ' . config('support_email') . "\r\n";
        @mail($to, $subject, $body . ($actionUrl ? "\n\n" . config('app_url') . $actionUrl : ''), $headers);
    }

    if (config('debug') && $actionUrl !== null) {
        $_SESSION['debug_mail_link'] = ['url' => $actionUrl, 'label' => $subject];
    }

    return true;
}

/** @return array{url: string, label: string}|null */
function pull_debug_mail_link(): ?array
{
    $link = $_SESSION['debug_mail_link'] ?? null;
    unset($_SESSION['debug_mail_link']);

    return $link;
}
