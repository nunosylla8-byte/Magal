<?php 
session_start();
require_once 'ensemble.php';

if (isset($_POST['ajout_auteur'])) {
    $Newauteur = [
      "id"     => count($_SESSION["auteurs"] ?? []) + 1,
      "Nom"    => $_POST['nom'],
      "Prenom" => $_POST['prenom'],
      "email"  => $_POST['email'], // Mis en minuscule pour correspondre au HTML
      "Tel"    => $_POST['tel']
    ];
    $_SESSION["auteurs"][] = $Newauteur;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Auteurs</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 pb-10">

    <?php require_once 'menu.php'; ?>

    <main class="w-[90%] mx-auto mt-10">
        <!-- En-tête -->
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-2xl font-bold text-gray-800">Liste des Auteurs</h1>
            
            <a href="formulaireauteur.php" class="bg-blue-500 hover:bg-blue-600 text-white font-medium px-5 py-2.5 rounded-lg flex items-center justify-center transition shadow-md">
                + Ajouter un auteur
            </a>
        </div>

        <!-- Grille des auteurs -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 justify-items-center">
            <?php if (!empty($_SESSION["auteurs"])): ?>
                <?php foreach ($_SESSION["auteurs"] as $Auteur): ?>
                    <div class="w-full max-w-sm bg-white rounded-xl border border-gray-300 shadow-md hover:shadow-xl transition-shadow duration-300 p-5 flex flex-col justify-between">
                        
                        <div class="w-full h-48 rounded-lg border border-gray-200 bg-cover bg-center mb-4 overflow-hidden" 
                             style="background-image: url('3168544e9673094ad9e227505cf83210.jpg');">
                        </div>

                        <div class="space-y-2 text-gray-700">
                            <div class="flex items-center justify-between border-b pb-2">
                                <span class="text-xs font-semibold uppercase tracking-wider text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-full">
                                    ID #<?= htmlspecialchars($Auteur['id']) ?>
                                </span>
                            </div>

                            <p class="text-lg font-bold text-gray-900">
                                <?= htmlspecialchars($Auteur['Nom']) ?> <?= htmlspecialchars($Auteur['Prenom']) ?>
                            </p>

                            <p class="text-sm font-medium text-gray-600 truncate">
                                <span class="font-semibold text-gray-800">Email :</span> <?= htmlspecialchars($Auteur['email']) ?>
                            </p>

                            <p class="text-sm font-medium text-gray-600">
                                <span class="font-semibold text-gray-800">Tél :</span> <?= htmlspecialchars($Auteur['Tel']) ?>
                            </p>
                        </div>

                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

</body>
</html>