<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>EShopper - Bootstrap Shop Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    @include('website.include.css')
</head>

<body>

    @include('website.include.header')

    @yield('content')

    @include('website.include.footer')

    @include('website.include.js')



</body>

</html>