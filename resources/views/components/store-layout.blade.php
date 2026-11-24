@props([
    'title' => 'Zapatillas',
    'styles' => [],
    'scripts' => [],
    'nav' => [],
])
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>

    <link rel="icon" href="/favicon.ico">
    <link rel="stylesheet" href="/css/base.css">
    <?php foreach ($styles as $style): ?>
        <link rel="stylesheet" href="/css/{{ $style }}">
    <?php endforeach; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="/js/store-home.js" defer></script>
    <?php foreach ($scripts as $script): ?>
        <script src="/js/{{ $script }}" defer></script>
    <?php endforeach; ?>
</head>
<body class="store-body">

    @include('partials.store-header', $nav)

    <main class="store-main">
        {{ $slot }}
    </main>

    @include('partials.store-footer', $nav)

</body>
</html>
