<?php
class CatalogModel {
 private PDO $db;
 private array $schema=['artists'=>['name','country','formed_year'],'genres'=>['name','description'],'albums'=>['title','artist_id','release_year','label'],'songs'=>['title','album_id','genre_id','duration_seconds']];
 function __construct(PDO $db){$this->db=$db;}
 function schema():array{return $this->schema;}
 private function valid(string $e):void{if(!isset($this->schema[$e]))throw new InvalidArgumentException('Entitas tidak valid');}
 function all(string $e):array{$this->valid($e);$sql=match($e){'albums'=>'SELECT a.*,ar.name artist_name FROM albums a JOIN artists ar ON ar.id=a.artist_id ORDER BY a.id DESC','songs'=>'SELECT s.*,a.title album_title,g.name genre_name FROM songs s JOIN albums a ON a.id=s.album_id JOIN genres g ON g.id=s.genre_id ORDER BY s.id DESC',default=>"SELECT * FROM $e ORDER BY id DESC"};return $this->db->query($sql)->fetchAll();}
 function find(string $e,int $id):?array{$this->valid($e);$q=$this->db->prepare("SELECT * FROM $e WHERE id=?");$q->execute([$id]);return $q->fetch()?:null;}
 function options():array{return ['artists'=>$this->db->query('SELECT id,name FROM artists')->fetchAll(),'genres'=>$this->db->query('SELECT id,name FROM genres')->fetchAll(),'albums'=>$this->db->query('SELECT id,title FROM albums')->fetchAll()];}
 function save(string $e,array $d,?int $id=null):void{$this->valid($e);$cols=$this->schema[$e];$vals=array_map(fn($c)=>$d[$c]??null,$cols);if($id){$set=implode(',',array_map(fn($c)=>"$c=?",$cols));$vals[]=$id;$sql="UPDATE $e SET $set WHERE id=?";}else{$sql="INSERT INTO $e (".implode(',',$cols).") VALUES (".implode(',',array_fill(0,count($cols),'?')).")";}$this->db->prepare($sql)->execute($vals);}
 function delete(string $e,int $id):void{$this->valid($e);$q=$this->db->prepare("DELETE FROM $e WHERE id=?");$q->execute([$id]);}
}
