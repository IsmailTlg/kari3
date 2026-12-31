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
        $nomRegex = '/^[\p{L}\s\'-]{2,40}$/u';
        $telRegex = '/^06[0-9]{8}$/';
        if (trim($nom) === '') {
            throw new InvalidArgumentException('nom vide!');
        } elseif (!preg_match($nomRegex, trim($nom))) {
            throw new InvalidArgumentException('invalid nom, 2-40 caracteres normales!');
        }
        if (trim($telephone) === '') {
            throw new InvalidArgumentException('telephone vide!');
        } elseif (!preg_match($telRegex, trim($telephone))) {
            throw new InvalidArgumentException('telephone sous form (06XXXXXXXX)');
        }

        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->telephone = $telephone;
    }
}

?>