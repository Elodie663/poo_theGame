<?php
//attributs de l'ORC =>force, pointDeVie, endurance, et nom

class Orc extends Personnage{
    public function __construct($nom){ 
        parent::__construct(80, 150, 80, $nom);
        }

}

?>