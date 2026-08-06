<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Auteur</title>
    <!-- Script Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body class="bg-gray-100 min-h-screen flex flex-col justify-between">

    <?php require_once 'menu.php'; ?>
   

    <main class="flex-grow flex items-center justify-center p-6">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl border border-gray-100 p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">Ajouter un Auteur</h2>

            <form class="space-y-4" action="auteur.php" method="POST" >
                
                

                <!-- Nom -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nom</label>
                    <div class="relative">
                        <i class="fa-regular fa-user absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                        <input type="text" name="nom" placeholder="Votre nom" class="w-full pl-9 pr-3 py-2 text-xs border border-gray-200 rounded-lg focus:outline-none focus:border-blue-500" required />
                    </div>
                </div>

                <!-- Prénom -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Prénom</label>
                    <div class="relative">
                        <i class="fa-regular fa-user absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                        <input type="text" name="prenom" placeholder="Votre prénom" class="w-full pl-9 pr-3 py-2 text-xs border border-gray-200 rounded-lg focus:outline-none focus:border-blue-500" required />
                    </div>
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Email</label>
                    <div class="relative">
                        <i class="fa-regular fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                        <input type="email" name="email" placeholder="exemple@mail.com" class="w-full pl-9 pr-3 py-2 text-xs border border-gray-200 rounded-lg focus:outline-none focus:border-blue-500" required />
                    </div>
                </div>

                <!-- Téléphone -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Téléphone</label>
                    <div class="relative">
                        <i class="fa-solid fa-phone absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                        <input type="text" name="tel" placeholder="+221 7********" class="w-full pl-9 pr-3 py-2 text-xs border border-gray-200 rounded-lg focus:outline-none focus:border-blue-500" required />
                    </div>
                </div>

                <!-- Photo -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Photo de l'auteur</label>
                    <div class="relative">
                        <i class="fa-regular fa-image absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                        <input type="file" name="photo" accept="image/*" class="w-full pl-9 pr-3 py-1.5 text-xs text-gray-500 border border-gray-200 rounded-lg focus:outline-none focus:border-blue-500 file:mr-3 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" />
                    </div>
                </div>
                
                <!-- Bouton d'envoi -->
                <button  name="ajout_auteurs" type="submit" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-medium text-xs rounded-lg transition shadow-sm mt-3">
                    Enregistrer l'auteur
                </button>
            </form>
        </div>
    </main>

</body>
</html>