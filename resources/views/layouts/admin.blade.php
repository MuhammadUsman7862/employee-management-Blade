<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - Employee Management System</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

    <div class="app">

        @include('partials.sidebar')

        <div class="main">

            @include('partials.header')

            <main class="content">
                @include('partials.messages')
                @yield('content')
            </main>

            @include('partials.footer')

        </div>

    </div>

    <script>
        document.getElementById('menuToggle').addEventListener('click', function () {
            document.getElementById('sidebar').classList.toggle('open');
        });
    </script>

</body>
</html>