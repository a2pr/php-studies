<html>
<head>
    @vite(['resources/css/app.css', 'resources/css/custom.css'])
    @vite(['resources/js/app.js'])

</head>
<body>

@include('common.header')
Hello laravel
<a class="green-heading" href="/about">about</a>
<a href="/contact">contact</a>
<a href="/about/andres">about andres</a>
<x-alert msg="user is added" type="info"></x-alert>
<x-alert msg="this user is already exist" type="warning"></x-alert>
<x-alert msg="user not found" type="error"></x-alert>
@include('common.inner', ['name'=> 'student'])

</body>
</html>
