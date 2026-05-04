<?php

class UserController{
    
public function profil(){
    $id = $_SESSION['user_id'];
    $user = User::findid($id);
    require  __DIR__ . '/../views/user/profil.php';
}

public function edit(){
    $id = $_SESSION['user_id'];
    $user = User::findid($id);
    if (isset($user)) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['nom'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $domaine = $_POST['domaine'];
            $update = User::update($id,$name,$email,$password,$domaine);
            if ($update) {
                header('Location: /tableur/user/profil');
            }else{
                $error = "erreur lors de la modification.";
            }
        }
    }
    require  __DIR__ . '/../views/user/edit.php';
}

public function register(){
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = $_POST['nom'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'],PASSWORD_DEFAULT);
        $domaine = $_POST['domaine'];
        if (User::find($email)) {
            die ("Cet email existe déjà.");
        }
        $user = User::add($name,$email,$password,$domaine);
        
        if ($user) {
            header('location: /tableur/user/login');
            // $error = "Inscription réussie, vous pouvez maintenant vous connecter.";
        }else{
            $error = "erreur lors de l'inscription.";
        }
    }
    require  __DIR__ . '/../views/user/register.php';

}

public function login(){
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = $_POST['email'];
        $password = $_POST['password'];
        $user = User::find($email);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id_user'];
            header('location: /tableur/user/profil');
        }else{
            $error = "Email ou mot de passe incorrect.";
        }
    }
    require  __DIR__ . '/../views/user/login.php';
}

}