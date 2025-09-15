<?php
class MiseCase{
    const Limite_Nom = 11;
    const Limite_prenom = 9;


    private $nom;
    private $prenom; 
    private $date; 


    public function __construct(string $nom ,string $prenom ,string $date){
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->date = $date;
    }

    public function VerifyCase(){
        $erreur = [];
        if(strlen($this->nom) > self::Limite_Nom){
            $erreur['nom'] = 'Votre nom est trop large';
        }
        if(strlen($this->prenom) > self::Limite_prenom){
            $erreur['prenom'] = 'Votre Prenom est trop large';
        }
        if($this->date >=  date('Y-m-d' )){
            $erreur['date'] = 'Impossible d\'enregistrer le date';
        }

        return $erreur;
    }

    public function isVerify() : bool{
        return empty($this->VerifyCase());
    }
}

?>