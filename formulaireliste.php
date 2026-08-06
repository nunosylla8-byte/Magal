<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ApproVision - Ajouter un Livre</title>
    <!-- Tailwind CSS CDN Standard -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body class="bg-gray-100 min-h-screen flex flex-col justify-between">

    <!-- Inclusion du menu à l'INTÉRIEUR du body -->
    <?php require_once 'menu.php'; ?>
    <?php require_once 'ensemble.php'; ?>

    <!-- Zone principale centrée -->
    <main class="flex-grow flex items-center justify-center p-6">
        
        <!-- CARTE PRINCIPALE -->
        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl border border-gray-100 p-8">
            
            <!-- Titre -->
            <div class="mb-6 text-center">
                <h2 class="text-2xl font-bold text-gray-900">Ajouter un Livre</h2>
            </div>

            <!-- Formulaire (Sans la hauteur fixe h-100) -->
            <form class="space-y-4" action="index.php" method="POST">
                
               

                <!-- Champ Titre -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Titre du livre</label>
                    <div class="relative">
                        <i class="fa-solid fa-book absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                        <input type="text" name="titre" placeholder="Le titre du livre" class="w-full pl-9 pr-3 py-2 text-xs border border-gray-200 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition"  />
                    </div>
                </div>

                <!-- Select Auteur -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Auteur</label>
                    <div class="relative">
                        <i class="fa-solid fa-user absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                        <select name="auteur_id" class="w-full pl-9 pr-3 py-2 text-xs border border-gray-200 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition bg-white" >
                            <option value="">Sélectionner un auteur</option>
                            <?php foreach ($Auteurs as $Auteur): ?>
                                <option value="<?= htmlspecialchars($Auteur['id']) ?>">
                                    <?= htmlspecialchars($Auteur['Nom']) ?> <?= htmlspecialchars($Auteur['Prenom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Select Categorie -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Catégorie</label>
                    <div class="relative">
                        <i class="fa-solid fa-layer-group absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                        <select name="categorie_id" class="w-full pl-9 pr-3 py-2 text-xs border border-gray-200 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition bg-white" >
                            <option value="<?= htmlspecialchars($Categorie['id']) ?>">Sélectionner une catégorie</option>
                            <?php foreach ($Categories as $Categorie): ?>
                                <option value="<?= htmlspecialchars($auteurs['Nom']) ?>">
                                   
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Bouton d'action -->
                <button  name="ajout_livre" type="submit" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-medium text-xs rounded-lg transition duration-200 shadow-sm mt-4">
                    Enregistrer le livre
                </button>

            </form>

        </div>

    </main>

</body>
</html>