@props(['title'])

<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | MyHadir</title>
    <script>document.documentElement.dataset.theme = localStorage.getItem('theme') || 'light';</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body {{ $attributes->class('min-h-screen bg-base-200') }}>
    {{ $slot }}
</body>
</html>
