<?php

class Database{
 private static  $pdo = null;

 public static function connect(){
  if (self::$pdo === null) {
     self::$pdo = new PDO('mysql:host=localhost;dbname=tableur','root','');
  }
  return self::$pdo;
 }
}