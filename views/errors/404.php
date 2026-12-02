<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Page not found - <?= e(config('app_name')) ?></title>
    <link rel="stylesheet" href="/assets/css/app.css">
    <link rel="stylesheet" href="/assets/css/custom.css">
</head>
<body class="font-sans antialiased bg-background text-foreground">
<div class="flex min-h-svh flex-col items-center justify-center gap-4 p-6 text-center">
    <h1 class="text-5xl font-extrabold text-red-600">404</h1>
    <p class="text-lg">The page you are looking for could not be found.</p>
    <a href="/" class="rounded-full bg-red-600 px-6 py-3 font-semibold text-white hover:bg-red-700">Back to home</a>
</div>
</body>
</html>
