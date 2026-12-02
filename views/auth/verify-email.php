<?php if (($status ?? null) === 'verification-link-sent'): ?>
    <div class="mb-4 text-center text-sm font-medium text-green-600">A new verification link has been sent to the email address you provided during registration.</div>
<?php elseif (($status ?? null) === 'invalid-link'): ?>
    <div class="mb-4 text-center text-sm font-medium text-red-600">This verification link is invalid or has expired.</div>
<?php elseif (($status ?? null) === 'email-verified'): ?>
    <div class="mb-4 text-center text-sm font-medium text-green-600">Your email address has been verified.</div>
<?php endif; ?>
<form method="post" action="/email/verification-notification" class="space-y-6 text-center">
    <?= csrf_field() ?>
    <button type="submit" class="btn btn-secondary">Resend verification email</button>
    <div><a href="/logout" class="auth-link mx-auto block text-sm" onclick="event.preventDefault(); document.getElementById('verify-logout-form').submit();">Log out</a></div>
</form>
<form id="verify-logout-form" method="post" action="/logout" class="hidden"><?= csrf_field() ?></form>
