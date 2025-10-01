<?php
require_once "classes/Personnage.php";
require_once "classes/Orc.php";
require_once "classes/Humain.php";
require_once "classes/Elfe.php";
require_once "GameEngine.php";

echo "***********************Création des personnages******************************\n";
$orc = new Orc("zhator");
$humain = new Humain("Isolde");
$elfe = new Elfe("Meira");

echo "{$orc->nom} - Force: {$orc->force} PV: {$orc->pointDeVie}\n";
echo "{$humain->nom} - Force: {$humain->force} PV: {$humain->pointDeVie}\n";
echo "{$elfe->nom} - Force: {$elfe->force} PV: {$elfe->pointDeVie}\n";

echo "\n***********************Dome du Tonnerre******************************\n";

// Création du tableau avec 2 combattants
//$domeDuTonnerre = [$orc, $humain];

//echo "Deux combattants entrent, un seul sort !\n";
//echo "{$domeDuTonnerre[0]->nom} VS {$domeDuTonnerre[1]->nom}\n\n";

// Combat jusqu'à la mort
//while ($domeDuTonnerre[0]->pointDeVie > 0 && $domeDuTonnerre[1]->pointDeVie > 0) {
    // Combattant 0 attaque combattant 1
//    $domeDuTonnerre[0]->attaquer($domeDuTonnerre[1]);
    
    // Si le combattant 1 est encore vivant, il riposte
//    if ($domeDuTonnerre[1]->pointDeVie > 0) {
 //       $domeDuTonnerre[1]->attaquer($domeDuTonnerre[0]);
//    }
//}

// Afficher le vainqueur
//echo "\n***************** RÉSULTAT *****************\n";
//if ($domeDuTonnerre[0]->pointDeVie > 0) {
//    echo "{$domeDuTonnerre[0]->nom} remporte le duel avec {$domeDuTonnerre[0]->pointDeVie} PV restants !\n";
//} else {
//    echo "{$domeDuTonnerre[1]->nom} remporte le duel avec {$domeDuTonnerre[1]->pointDeVie} PV restants !\n";
//}


echo "\n***************** DOME DU TONNERRE *****************\n";

$domeDuTonnerre = [$orc, $humain];

echo "Deux combattants entrent, un seul sort !\n";
echo "{$domeDuTonnerre[0]->nom} VS {$domeDuTonnerre[1]->nom}\n\n";

// Combat tour par tour jusqu'à ce qu'un meurt grâce à la boucle while
while ($domeDuTonnerre[0]->pointDeVie > 0 && $domeDuTonnerre[1]->pointDeVie > 0) {
    // Tour du combattant 0
    $domeDuTonnerre[0]->attaquer($domeDuTonnerre[1]);
    
    // Si le combattant 1 est encore vivant, il riposte
    if ($domeDuTonnerre[1]->pointDeVie > 0) {
        $domeDuTonnerre[1]->attaquer($domeDuTonnerre[0]);
    }
    
    echo "\n"; 
}

// Afficher le vainqueur
echo "=== RÉSULTAT ===\n";
if ($domeDuTonnerre[0]->pointDeVie > 0) {//Si [0] a encore des PV > 0, c'est lui qui gagne
    echo "{$domeDuTonnerre[0]->nom} remporte le duel avec {$domeDuTonnerre[0]->pointDeVie} PV !\n"; 
} else {
    echo "{$domeDuTonnerre[1]->nom} remporte le duel avec {$domeDuTonnerre[1]->pointDeVie} PV !\n";//Sinon (else), c'est [1] qui gagne
}


//echo "\n***************** TESTS DE L'ATTAQUE AVEC PRISE EN COMPTE ENDURANCE *****************\n";
//$orc->attaquer($humain);
//$elfe->attaquer($orc);


require_once "classes/Personnage.php";
require_once "classes/Orc.php";
require_once "classes/Humain.php";
require_once "classes/Elfe.php";
require_once "GameEngine.php";

$game = new GameEngine();
$game->addCombattant(new Humain("Pierre"));
$game->addCombattant(new Orc("Ludo"));
$game->addCombattant(new Elfe("Eszter"));
//$game->addCombattant(new Humain("Brian"));
//$game->addCombattant(new Orc("Damien"));
//$game->addCombattant(new Elfe("Valentin"));
$game->start();











?>