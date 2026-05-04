<?php


class Offre{

   public static function All($id){
      $sql = Database::connect();
      $req = $sql->prepare('SELECT * FROM offre WHERE id_user = ? ');
      $req->execute([$id]);
      return $req->fetchAll();
   }

public static function find($id){
      $sql = Database::connect();
      $req = $sql->prepare('SELECT * FROM offre WHERE id_offre = ? ');
      $req->execute([$id]);
      return $req->fetchAll();
   }

   public static function add($date,$nom_etps,$poste,$numero,$id_user){
     $sql = Database::connect();
     $req = $sql->prepare('INSERT INTO offre(date,nom_etps,poste,numero,id_user) VALUES(?,?,?,?,?,?)');
     return $req->execute([$date,$nom_etps,$poste,$numero,$id_user]);
   }

   public static function update($id,$date,$nom_etps,$poste,$numero){
     $sql = Database::connect();
     $req = $sql->prepare('UPDATE offre SET date=?,nom_etps=?,poste=?,numero=? WHERE id_offre=?');
     return $req->execute([$date,$nom_etps,$poste,$numero,$id]);
   }
 
   public static function delete($id){
      $sql = Database::connect();
     $req = $sql->prepare('DELETE FROM offre WHERE id_offre = ?');
     return $req->execute([$id]);
   }

}