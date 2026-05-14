<?php

class User{

   public static function All(){
      $sql = Database::connect();
      $req = $sql->prepare('SELECT * FROM user');
      $req->execute();
      return $req->fetchAll();
   }

   public static function add($name,$email,$password,$domaine){
     $sql = Database::connect();
     $req = $sql->prepare('INSERT INTO user(nom,email,password,domaine) VALUES(?,?,?,?)');
     return $req->execute([$name,$email,$password,$domaine]);
   }

   public static function update($id,$name,$email,$password,$domaine){
     $sql = Database::connect();
     $req = $sql->prepare('UPDATE user SET nom=?,email=?,password=?,domaine=? WHERE id_user=?');
     return $req->execute([$name,$email,$password,$domaine,$id]);
   }
 
   public static function delete($id){
      $sql = Database::connect();
     $req = $sql->prepare('DELETE FROM user WHERE id_user = ?');
     return $req->execute([$id]);
   }

   public static function find($email){
      $sql = Database::connect();
      $req = $sql->prepare('SELECT * FROM user WHERE email = ?');
      $req->execute([$email]);
      return $req->fetch();
   }

   public static function findid($id){
      $sql = Database::connect();
      $req = $sql->prepare('SELECT * FROM user WHERE id_user = ?');
      $req->execute([$id]);
      return $req->fetch();
   }

   public static function connexion($id,$date){
      $sql = Database::connect();
      $req = $sql->prepare('UPDATE user SET der_conx = ? WHERE id_user = ?');
      return $req->execute([$date,$id]);
   }
   
   // liste des utilisateurs connectés par date de connexion
   public static function connectedUsers(){
      $sql = Database::connect();
      $req = $sql->prepare('SELECT nom, der_conx FROM user WHERE der_conx IS NOT NULL ORDER BY der_conx DESC');
      $req->execute();
      return $req->fetchAll();
   }
}