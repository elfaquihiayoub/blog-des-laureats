<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Somme avec Service</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center">

    <main class="bg-white p-8 rounded-xl shadow-md text-center">
        <h1 class="text-2xl font-bold mb-4">Calculatrice Service</h1>

        <p class="text-lg">
            {{ $x }} + {{ $y }} =
            <strong class="text-green-600">{{ $somme }}</strong>
        </p>
    </main>

</body>
</html>
