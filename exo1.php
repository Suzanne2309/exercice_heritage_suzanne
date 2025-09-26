<?php

Class Voiture{
    //On crée l'attribut ($_attribut) après avoir défini sa visibilité. Ici étant en private, seul dans la classe on aura accés et donc possibilité de modifier l'attribut 
    protected $_marque;
    protected $_modele;

    //Même si l'ordre des différentes function n'a pas d'importance pour fonctionner, par question de bonnes pratique il est mieux de commencer par le constructor, puis les getter/setter et on fini sur les méthodes (fonction des actions)
    //On crée la fonction du constructor (__construct) pour viser les attributs que l'on souhaite modifier ($attribut1, attribut2, attributn, ...) à chaque nouvelle voiture crée dans l'instance vehicul. On va ouvrir l'accés de la fonction en le statuant sur Public pour y avoir accés en-dehors de notre class
    public function __construct($marque, $modele) {
        $this->_marque = $marque;
        $this->_modele = $modele;
    }

    //On arrive aux getter et setter, on va ici faire un getter et un setter par attribut
    /* Marque */
    public function getMarque(){
        return $this->_marque;
    }
    public function setMarque($marque) {
        $this->_marque = $marque;
    }
    /* Modèle */
    public function getModele(){
        return $this->_modele;
    }
    public function setModele($modele) {
        $this->_modele = $modele;
    }

    public function __toString():string {
        return "Le véhicule est une " . $this->_marque .  " " . $this->_modele . " ";
    }
};

Class VoitureElec extends Voiture{
    private $_autonomie;

    public function __construct($marque, $modele, $autonomie) {
        parent::__construct($marque, $modele);
        $this->_autonomie = $autonomie;
    }

    public function getAutonomie(){
        return $this->_autonomie;
    }
    public function setAutonomie(){
        $this->_autonomie = $autonomie;
    }

    public function __toString():string {
        return parent::__toString() . $this->_autonomie . ".";
    }
};

$vehicule = new Voiture("Peugeot", "408");
$vehiculeElec = new VoitureElec("BMV", "I3", 100);

echo $vehicule;
echo "<br>";
echo $vehiculeElec;