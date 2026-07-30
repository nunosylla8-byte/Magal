<?php 
require_once 'ensemble.php';
?>
<?php 
require_once 'menu.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des produits</title>
            <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>

    <!-- Inclusion du menu tout en haut -->
    <?php require_once 'menu.php'; ?>
    <!-- Le tableau commence ICI -->
    <table class="w-[80%]  mx-auto  mt-10 font-sans  border-collapse border border-gray-300  shadow-sm  rounded-lg overflow-hidden">
        <thead class="bg-gray-100 text-gray-700">
            <tr >
                <th class="  border border-gray-400 p-3  text-left  font-bold  text-sm " >ID</th>
                <th class="  border border-gray-400 p-3 text-left  font-bold  text-sm ">Titre</th>
                <th class="  border border-gray-400 p-3 text-left  font-bold  text-sm " >Auteur-id</th>
                <th class="  border border-gray-400 p-3  text-left  font-bold  text-sm " >Categorie-id</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($livres as $Livre): ?>
            <tr>
                <td class="  border border-gray-400 p-3  text-gray-700  text-sm "><?= $Livre['id'] ?></td>
                <td class="  border border-gray-400 p-3  text-gray-700  text-sm "><?= $Livre['Titre'] ?></td>
                <td class="  border border-gray-400 p-3  text-gray-700  text-sm "><?= $Livre['Auteur-id'] ?></td>
                <td class="  border border-gray-400 p-3  text-gray-700  text-sm "><?= $Livre['Categorie-id'] ?></td>
            </tr>   
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>