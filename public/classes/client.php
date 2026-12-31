<?php 

class Client {
    private string $nom;
    private string $prenom;
    private string $telephone;
    public function nomComplete() { 
        return "$this->prenom $this->nom";
    }
    public function getNom(){
        return $this->nom;
    }
    public function getPrenom(){
        return $this->prenom;
    }
    public function getTelephone(){
        return $this->telephone;
    }
    public function __construct($nom, $prenom, $telephone) {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->telephone = $telephone;
    }
}

?>