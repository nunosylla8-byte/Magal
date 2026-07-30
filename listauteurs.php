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
    <!-- <table class="w-[80%]  mx-auto  mt-10 font-sans  border-collapse border border-gray-300  shadow-sm  rounded-lg overflow-hidden">
        <thead class="bg-gray-100 text-gray-700">
            <tr >
                <th class="  border border-gray-400 p-3  text-left  font-bold  text-sm " >ID</th>
                <th class="  border border-gray-400 p-3 text-left  font-bold  text-sm ">Nom</th>
                <th class="  border border-gray-400 p-3 text-left  font-bold  text-sm " >Prenom</th>
                <th class="  border border-gray-400 p-3  text-left  font-bold  text-sm " >Email</th>
                <th class="  border border-gray-400 p-3  text-left  font-bold  text-sm ">Tel</th>
                 <th class="  border border-gray-400 p-3  text-left  font-bold  text-sm ">Photo</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($Auteurs as $Auteur): ?>
            <tr">
                <td class="  border border-gray-400 p-3  text-gray-700  text-sm "><?=$Auteur['id'] ?></td>
                <td class="  border border-gray-400 p-3  text-gray-700  text-sm "><?=$Auteur['Nom'] ?></td>
                <td class="  border border-gray-400 p-3  text-gray-700  text-sm "><?=$Auteur['prenom'] ?></td>
                <td class="  border border-gray-400 p-3  text-gray-700  text-sm "><?=$Auteur['Email'] ?></td>
                 <td class="  border border-gray-400 p-3  text-gray-700  text-sm "><?=$Auteur['Tel'] ?></td>
                <td class="  border border-gray-400 p-3  text-gray-700  text-sm "><?=$Auteur['Photo'] ?></td>

            </tr>   
            <?php endforeach; ?>
        </tbody>
        
    </table> -->
    <div class=" w-[90%] h-full gap-10 border border-gray-400 mx-auto mt-10 shadow-xl rounded-xl bg-white grid grid-cols-3 justify-items-center">
        <?php foreach ($Auteurs as $Auteur ) :?>
        <div class="w-80 h-100 shadow-xl rounded-xl bg-white  border border-gray-400 mt-10">
         <div class="w-70 h-50  mx-auto mt-3 rounded-xl bg-white  border border-gray-400 bg-cover bg-center relative overflow-hidden "style="background-image: url('3168544e9673094ad9e227505cf83210.jpg');">
        
         </div>
         <h2 class=" ml-7 text-lg font-bold">id:<?=$Auteur['id'] ?></h2>
         <p class=" ml-7 text-lg font-bold"> Nom:<?=$Auteur['Nom'] ?></p>
         <p class=" ml-7 text-lg font-bold"> Prenom:<?=$Auteur['Prenom'] ?></p>
         <p class=" ml-7 text-lg font-bold"> Email:<?=$Auteur['email'] ?></p>
         <p class=" ml-7 text-lg font-bold"> Num:<?=$Auteur['Tel'] ?></p>

        </div>
            <?php endforeach; ?>

    </div>

</body>
</html>