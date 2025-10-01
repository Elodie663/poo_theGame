<?php
//attributs de l'elfe =>force, pointDeVie, endurance, et nom


class Elfe extends Personnage{
    public function __construct($nom){ 
        parent::__construct(120, 130, 100, $nom);
        }

}
