<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <!-- BARRE DE NAVIGATION -->
    <div class=" h-20 flex justify-between items-center px-10  bg-sky-950 top-3 z-50 shadow-lg  flex-col sm:flex-row">
        <!-- Logo -->
        <div class="w-14 h-14 rounded-full bg-blue-500 flex items-center justify-center">
            <h1 class="font-bold text-2xl text-white">CS</h1>
        </div>
        <!-- Menu -->
        <!-- <nav class="w-full max-w-md"> -->
            <nav class="w-full max-w-md">
            <ul class="flex justify-between items-center text-white font-medium">
                <li class="hover:text-blue-400 cursor-pointer">Livres</li>
                <li class="hover:text-blue-400 cursor-pointer">Categorie</li>
                <li class="hover:text-blue-400 cursor-pointer">Auteurs</li>
            </ul>
        </nav>
    </div>
</body>
</html>