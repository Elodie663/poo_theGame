<?php
require_once "classes/Personnage.php";
require_once "classes/Orc.php";
require_once "classes/Humain.php";
require_once "classes/Elfe.php";
require_once "GameEngine.php";

echo "=== TESTS GAME ENGINE ===\n\n";

echo "\n***********TEST méthode addCombattant**********************************\n";

$game = new GameEngine();

// je crée des personnages
$humain = new Humain("Gareth");
$orc = new Orc("Gorruk");
$elfe = new Elfe("Nymariel");
$humain = new Humain("Seraphine");
$orc = new Orc("Drogna");
$elfe = new Elfe("Ysilwen");



$game->addCombattant($humain);
$game->addCombattant($orc);
$game->addCombattant($elfe);


echo "\nNombre de combattants : " . count($game->combattants) . "\n";

echo "\nListe des combattants :\n";
foreach($game->combattants as $index => $combattant) {
    echo "[$index] {$combattant->nom} - {$combattant->pointDeVie} PV\n";
}



echo "\nTEST fin() avec 3 combattants :\n";
echo $game->fin() ? "Terminé\n" : "En cours\n";

// simualtion de combats et mort de l'un des personnages
echo "\nCombat simulé...\n";
$humain->attaquer($orc);


echo "Combat Gareth vs Gorruk...\n";
while ($orc->pointDeVie > 0) {
    $humain->attaquer($orc);
}
echo "Gorruk éliminé !\n";

echo "\nTEST fin() avec 2 combattants :\n";
echo $game->fin() ? "Terminé\n" : "En cours\n";



echo "\n***********TEST méthode getId()**********************************\n";
for($i = 0; $i < 10; $i++) {
    echo $game->getId() . " ";
}


echo "\n***********TEST méthode getJoueur()**********************************\n";
echo "5 combattants aléatoires : \n";
for ($i = 0; $i < 5 ; $i++){
    $joueur = $game->getJoueur();
    echo "- {$joueur->nom} a {$joueur->pointDeVie} PV \n";
}


echo "\n***********TEST méthode nettoyerMort()**********************************\n";

$game->nettoyerMort();

echo "\n***********TEST méthode tourDeJeu()**********************************\n";

$game->tourDeJeu();

echo "\n***********TEST méthode start()**********************************\n";


$game->start();
?>