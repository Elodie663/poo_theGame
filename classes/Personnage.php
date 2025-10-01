
<?php
class Personnage{
    public int $force;
    public int $pointDeVie;
    public int $endurance;
    public string $nom;


    function __construct($f, $p, $e, $n){ 
    $this->force = $f;
    $this->pointDeVie = $p;
    $this->endurance = $e;
    $this->nom = $n;
    }

    //public function getName(){
    //    return $this->nom;
    //}

//méthode attaquer =>prend en argument la cible de l'attaque + affichage en console

public function attaquer($cible){
    //calcul avec l'endurance prise en compte, système Pokemon
    //je me sers de l'endurance pour réduire les points de dommage et éviter le oneshot
    $degats = $this->force - ($cible->endurance / 2);

//pour arrondir = round
$degats = rand(1, round($degats));
$cible->pointDeVie -= $degats; //retire les dégâts des PV actuels de la cible
//sans le raccourci .= soustraire et assigner
//$cible->pointDeVie = $cible->pointDeVie - $degats;
if ($cible->pointDeVie < 0){
    $cible->pointDeVie = 0;
}


echo "{$this->nom} attaque {$cible->nom} et inflige {$degats} dégâts! \n";
echo "{$cible->nom} : {$cible->pointDeVie} PV restants \n";
}
}
