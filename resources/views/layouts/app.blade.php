<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student QR System</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gray-950 text-white">

<div class="max-w-7xl mx-auto px-6 py-10">

    @if(session('success'))

        <div class="bg-green-500 p-4 rounded-xl mb-6">
            {{ session('success') }}
        </div>

    @endif

    @yield('content')

</div>

</body>
</html>