<?php
Class Photo {
    private $file;

    public function __construct(string $file)  {
        if(!is_dir(dirname($file))) {
            mkdir(dirname($file),0777, true);
        }
        if (!is_dir($file)) {
            mkdir($file,0777, true);
        } 
        $this->file = $file;
    }

    public function savePhoto(array $photo) {
            //Verifier si upload à reussi
            if($photo['error'] === UPLOAD_ERR_OK){
                $tmpname = $photo['tmp_name']; //Chemin tamporaire de fichier
                $filename = basename($photo['name']); // Nom original de fichier
                $destination = $this->file .'/'. $filename; //Chemin de fichier final enregistrer
                move_uploaded_file($tmpname, $destination); //Enregistrer le photo 
    };
}

    public function deletePhoto(string $photo) { // Nom original de fichier
    $source = $this->file .'/'. $photo;
    if(file_exists($source)){
        unlink($source); //Supprimer le photo
    }
}
}