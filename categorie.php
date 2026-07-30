
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
      <?php require_once'menu.php' ?>
    <?php require_once'ensemble.php'?>
    <table class="w-[80%]  mx-auto  mt-10 font-sans  border-collapse border border-gray-300  shadow-sm  rounded-lg overflow-hidden">
        <thead>
            <tr>
                <th class="  border border-gray-400 p-3  text-left  font-bold  text-sm ">Id</th>
                <th class="  border border-gray-400 p-3  text-left  font-bold  text-sm ">Libelle</th>
               
            </tr>
        </thead>
       
        <tbody>
            <?php foreach ($categories as $categorie ): ?>
            <tr>
                <td class="  border border-gray-400 p-3  text-gray-700  text-sm "><?=$categorie['id']?></td>
                <td class="  border border-gray-400 p-3  text-gray-700  text-sm "><?=$categorie['Libelle']?></td>
            </tr>   
          <?php endforeach  ; ?>
        </tbody>
    </table>
</body>
</html>