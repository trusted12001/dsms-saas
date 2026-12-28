@php($identity = \App\Support\Organization::settings())
<!DOCTYPE html>
<html lang="en" data-theme="{{ $identity->theme }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('layouts.theme-tokens')
    @yield('page-styles')
</head>
@yield('body')
</html>
