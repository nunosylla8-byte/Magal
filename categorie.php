<?php require_once 'ensemble.php';
 if (isset ($_POST['ajout_categorie'])) {
    $Newcategorie=[
      "id"=>count($_SESSION["categories"])+1,
      "Libelle"=>$_POST['Libelle']
    ];
    $_SESSION["categories"][]=$Newcategorie;
}
 ?>
 <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Catégories</title>
    <!-- Chargement de Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body class="bg-gray-100 pb-10">
    
    <?php require_once 'menu.php'; ?>
    

    <div class="flex items-center justify-around mb-8 mt-10  ">
            <h1 class="text-2xl font-bold text-gray-800">Liste des Livres</h1>
            
            <!-- Lien corrigé sans espace -->
            <a href="formulairecategorie.php" class="bg-blue-500 hover:bg-blue-600 text-white font-medium px-5 py-2.5 rounded-lg flex items-center justify-center transition shadow-md">
                + Ajouter un Livre
            </a>
        </div>

        <!-- FORMULAIRE STYLISÉ SEULEMENT -->
        <div class="max-w-md mx-auto my-6 bg-white p-6 rounded-2xl shadow-lg border border-gray-100">
            <form class="space-y-4" method="POST">
                
                <!-- Champ Libellé -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">Libellé</label>
                    <div class="relative">
                        <i class="fa-solid fa-layer-group absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                        <input type="text" name="Libelle" placeholder="Le libellé de la catégorie" class="w-full pl-9 pr-3 py-2.5 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100 transition duration-200" />
                    </div>
                </div>

                <!-- Bouton d'action -->
                <button name="ajout_categorie" type="submit" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 active:scale-[0.99] text-white font-medium text-xs rounded-xl shadow-md transition duration-200 mt-3 cursor-pointer">
                    Enregistrer la catégorie
                </button>

            </form>
        </div>

    <main class="w-[80%] mx-auto mt-10">
        <div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-200">
            
            <table class="w-full font-sans border-collapse">
                <thead>
                    <tr class="bg-gray-800 text-white">
                        <th class="p-3.5 text-left font-semibold text-sm w-24">ID</th>
                        <th class="p-3.5 text-left font-semibold text-sm">Libellé</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($_SESSION["categories"] as $categorie): ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="p-3.5 text-gray-900 font-medium text-sm">
                                <?= htmlspecialchars($categorie['id']) ?>
                            </td>
                            <td class="p-3.5 text-gray-700 text-sm">
                                <?= htmlspecialchars($categorie['Libelle']) ?>
                            </td>
                        </tr>   
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>