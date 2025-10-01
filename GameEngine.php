<?php 
class GameEngine{
    public array $domDuTonnere = [];

public function addCombattant (Personnage $p){
    $this->domDuTonnere[] = $p;
    echo "{$p->nom} entre dans l'arène !\n";
    
}

public function getJoueur(){//combattant aléaoire et appel à getId
    $index = $this->getId(); //je crée la variable $index dans laquelle sera stocké le chiffre aléatoire retourné par getId
    return $this->domDuTonnere[$index];//puis va chercher le combattant situé à X indx dans le tableau 

}

public function getId(){
return array_rand($this->domDuTonnere);
}


public function start(){
    echo "\n=== LE COMBAT COMMENCE ===\n";
    $this->tourDeJeu();
}   

public function tourDeJeu(){
    while (!$this->fin()) {
        $attaquant = $this->getJoueur();
        $cible = $this->getJoueur();
        while ($cible == $attaquant){
            $cible = $this->getJoueur();
        }
        $attaquant->attaquer($cible);
        $cible->attaquer($attaquant);
        $this->nettoyerMort();
    }
$winner = $this->domDuTonnere[0];
    echo "\n=== VAINQUEUR : \033[1;34m{$winner->nom}\033[0;0m (même si Damien est le meilleur) ===\n";
}


public function nettoyerMort(){//permet de supprimer le combattant mort dans le tableau
foreach ($this->domDuTonnere as $index => $combattant){
    if ($combattant->pointDeVie <=0 ){
echo "Personnage {$combattant->nom} est éliminé de l'arène!";
unset($this->domDuTonnere[$index]);
$this->domDuTonnere = array_values($this->domDuTonnere);
}
}
}

public function fin(){
  return count($this->domDuTonnere) <= 1; 
}
}

?>
