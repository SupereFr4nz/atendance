<?php // DATA ACCESS LAYER (PDO + prepared statements)
function db():PDO{static $p;if(!$p)$p=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);return $p;}
function q($sql,$p=[]){$s=db()->prepare($sql);$s->execute($p);return $s;}
function all($sql,$p=[]){return q($sql,$p)->fetchAll();}
function one($sql,$p=[]){return q($sql,$p)->fetch()?:null;}
function departments(){return array_column(all("SELECT DISTINCT department FROM student_assistants ORDER BY 1"),'department');}
