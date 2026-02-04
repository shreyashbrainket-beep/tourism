<!DOCTYPE html>
<html>
<head>
    <title>My Website</title>

    {{-- CSS files --}}
    @include('includes.csslink')
</head>
<body>

    {{-- Header --}}
    @include('includes.header')

    {{-- Page Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('includes.footer')

    {{-- JS files --}}
    @include('includes.jslink')

</body>
</html>
