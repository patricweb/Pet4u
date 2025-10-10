<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    @vite('resources/css/app.css')
    @livewireStyles
</head>
<body>
    @livewire('topbar')
    @livewire('header')
    @livewire('nav')
    <main>
        @yield("main")
    </main>
    @livewire('footer')
    @livewireScripts
</body>
</html>