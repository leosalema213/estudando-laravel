<!DOCTYPE html>
<html lang="en">

<head>
    @include('home.head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    @include('home.nav')
    @include('home.main')
    @include('home.footerjs')
</body>

</html>