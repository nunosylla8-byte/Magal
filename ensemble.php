<?php
session_start();
$categories=[
    ["id"=>1,"Libelle"=>"maison"],
    ["id"=>2,"Libelle"=>"Imeuble"],
    ["id"=>3,"Libelle"=>"Apart"],
    ["id"=>4,"Libelle"=>"stidio"],
    ["id"=>5,"Libelle"=>"terrain"],
    ["id"=>6,"Libelle"=>"villa"],
    ["id"=>7,"Libelle"=>"piscine"],
];


$livres=[
    ["id"=>1,"Titre"=>"E221","Auteur-id"=>1,"prix"=>10000,"Categorie-id"=>1],
    ["id"=>2,"Titre"=>"E221","Auteur-id"=>2,"prix"=>11000,"Categorie-id"=>1],
    ["id"=>3,"Titre"=>"E221","Auteur-id"=>7,"prix"=>12000,"Categorie-id"=>1],
    ["id"=>4,"Titre"=>"E221","Auteur-id"=>23,"prix"=>13000,"Categorie-id"=>1],
    ["id"=>5,"Titre"=>"E221","Auteur-id"=>55,"prix"=>14000,"Categorie-id"=>1],
    ["id"=>6,"Titre"=>"E221","Auteur-id"=>37,"prix"=>15000,"Categorie-id"=>1],
    ["id"=>7,"Titre"=>"E221","Auteur-id"=>90,"prix"=>16000,"Categorie-id"=>1],


];

$auteurs=[
    ["id"=>1,"Nom"=>"Sylla","Prenom"=>"Mohamed","email"=>"nunosylla8@gmail.com","Tel"=>788710497,"Photo"=>" 3168544e9673094ad9e227505cf83210.jpg"],
    ["id"=>1,"Nom"=>"Ndao","Prenom"=>"Barham","email"=>"nunoNdao8@gmail.com","Tel"=>788710497,"Photo"=>1 ],
    ["id"=>1,"Nom"=>"Sall","Prenom"=>"Yaya","email"=>"nunoSall8@gmail.com","Tel"=>788710497,"Photo"=>1 ],
    ["id"=>1,"Nom"=>"Camara","Prenom"=>"Toumani","email"=>"nunoCamara8@gmail.com","Tel"=>788710497,"Photo"=>1 ],
    ["id"=>1,"Nom"=>"Gabriel","Prenom"=>"joe","email"=>"nunoGabriel8@gmail.com","Tel"=>788710497,"Photo"=>1 ],
    ["id"=>1,"Nom"=>"Mbengue","Prenom"=>"Fatou","email"=>"nunoMbengue8@gmail.com","Tel"=>788710497,"Photo"=>1 ],
    ["id"=>1,"Nom"=>"Tine","Prenom"=>"Khadija","email"=>"nunoTine8@gmail.com","Tel"=>788710497,"Photo"=>1 ],
    ["id"=>1,"Nom"=>"Ndiaye","Prenom"=>"Rokhaya","email"=>"nunoNdiaye8@gmail.com","Tel"=>788710497,"Photo"=>1 ],


];

if (!isset($_SESSION["categories"])) {
    $_SESSION["categories"]=$categories;
}
if (!isset($_SESSION["auteurs"])) {
    $_SESSION["auteurs"]=$auteurs;
}
if (!isset($_SESSION["livres"])) {
    $_SESSION["livres"]=$livres;
}
?>