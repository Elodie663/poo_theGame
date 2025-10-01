<?php
//attributs de l'humain =>force, pointDeVie, endurance, et nom



class Humain extends Personnage{
    public function __construct($nom){ 
        parent::__construct(80, 200, 80, $nom);
        }

}

?>