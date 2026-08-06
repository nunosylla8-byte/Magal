<?php 
require_once 'ensemble.php';
if (isset ($_POST['ajout_livre'])) {
    $Newlivre=[
      "id"=>count($_SESSION["livres"])+1,
      "Titre"=>$_POST['titre'],
    "Prix"=>$_POST['prix'],
      "Auteur_id"=>$_POST['auteur_id'],
     "categorie_id"=>$_POST['categorie_id'],
    ];
    $_SESSION["livres"][]=$Newlivre;
}
;

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des livres</title>
    <!-- Script Tailwind CSS officiel -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 pb-10">

    <!-- Inclusion unique du menu dans le body -->

   
    <?php require_once 'menu.php'; ?>

     <div class="flex items-center justify-around mb-8 mt-10  ">
            <h1 class="text-2xl font-bold text-gray-800">Liste des Livres</h1>
            
            <!-- Lien corrigé sans espace -->
            <a href="formulaireliste.php" class="bg-blue-500 hover:bg-blue-600 text-white font-medium px-5 py-2.5 rounded-lg flex items-center justify-center transition shadow-md">
                + Ajouter un Livvre
            </a>
        </div>

    <main class="w-[80%] mx-auto mt-10">
        <!-- Conteneur pour garantir la prise en compte du rounded-lg et shadow -->
        <div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-300">
            <table class="w-full font-sans border-collapse">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="border border-gray-300 p-3 text-left font-bold text-sm">ID</th>
                        <th class="border border-gray-300 p-3 text-left font-bold text-sm">Titre</th>
                        <th class="border border-gray-300 p-3 text-left font-bold text-sm">Auteur ID</th>
                        <th class="border border-gray-300 p-3 text-left font-bold text-sm">Catégorie ID</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($_SESSION["livres"] as $Livre): ?>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="border border-gray-300 p-3 text-gray-700 text-sm font-semibold"><?= htmlspecialchars($Livre['id']) ?></td>
                        <td class="border border-gray-300 p-3 text-gray-800 text-sm font-medium"><?= htmlspecialchars($Livre['Titre']) ?></td>
                        <td class="border border-gray-300 p-3 text-gray-700 text-sm"><?= htmlspecialchars($Livre['Auteur-id']) ?></td>
                        <td class="border border-gray-300 p-3 text-gray-700 text-sm"><?= htmlspecialchars($Livre['Categorie-id']) ?></td>
                    </tr>   
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>