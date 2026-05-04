<?php

class OffreController{

public function create(){

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['date'];
    $nom_etps = $_POST['nom_etps'];
    $poste = $_POST['poste'];
    $numero = $_POST['numero'];
    $id_user = $_SESSION['user_id'];
    $offre = Offre::add($date,$nom_etps,$poste,$numero,$id_user);

    if ($offre) {
        location('header:/tableur/views/offre/list');
    }else{
        $msg = "erreur lors de l'ajoute.";
    }
    
}
require  __DIR__ . '/../views/offre/create.php';
}

public function edit($id=null){
$candidature = Offre::getOne($id);
   if (isset($candidature)) {
    

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['date'];
    $nom_etps = $_POST['nom_etps'];
    $poste = $_POST['poste'];
    $numero = $_POST['numero'];
    $id_user = $_SESSION['user_id'];
    $offre = Offre::update($date,$nom_etps,$poste,$numero,$id);

    if ($offre) {
        location('header:/tableur/views/offre/list');
    }else{
        $msg = "erreur lors de l'ajoute.";
    }
    
}
}
require  __DIR__ . '/../views/offre/edit.php';
}
public function list(){
    // $id = $_SESSION['user_id'];
    $id = 1;
    $offres = Offre::All($id);
    require  __DIR__ . '/../views/offre/list.php';
}

public function delete($id=null){
    $offres = Offre::delete($id);
    require  __DIR__ . '/../views/offre/list.php';
}
}