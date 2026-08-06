<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navigation</title>
    <!-- Tailwind CSS CDN Officiel -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <!-- BARRE DE NAVIGATION -->
    <header class="h-20 flex justify-between items-center px-10 bg-sky-950 sticky top-0 z-50 shadow-lg flex-col sm:flex-row">
        <!-- Logo -->
        <a href="index.php" class="w-14 h-14 rounded-full bg-blue-500 flex items-center justify-center font-bold text-2xl text-white hover:opacity-90 transition">
            CS
        </a>
        
        <!-- Menu avec liens reliés -->
        <nav class="w-full max-w-md mt-2 sm:mt-0">
            <ul class="flex justify-around items-center text-white font-medium">
                <li>
                    <a href="index.php" class="hover:text-blue-400 transition">Livres</a>
                </li>
                <li>
                    <a href="categorie.php" class="hover:text-blue-400 transition">Catégories</a>
                </li>
                <li>
                    <a href="auteur.php" class="hover:text-blue-400 transition">Auteurs</a>
                </li>
            </ul>
        </nav>
    </header>
</body>
</html>