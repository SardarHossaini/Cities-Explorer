<?php
declare(strict_types=1);

class WorldCityRepository{
  public function __construct(private PDO $pdo){}

  private function arrayToModel(array $entry):WorldCityModel{
    return new WorldCityModel(
        $entry['id'],
        $entry['city'],
        $entry['city_ascii'],
        (float) $entry['lat'],
        (float) $entry['lng'],
        $entry['country'],
        $entry['iso2'],
        $entry['iso3'],
        $entry['admin_name'],
        $entry['capital'],
        $entry['population']
      );
  }

  public function fetchById(int $id) : ?WorldCityModel{
    $stsm=$this->pdo->prepare("SELECT * FROM `worldcities` WHERE `worldcities`.`id`=:id");
    $stsm->bindValue(":id",$id);
    $stsm->execute();
    $entry=$stsm->fetch(PDO::FETCH_ASSOC);
    if(!empty($entry)){
      return $this->arrayToModel($entry);
    }else{
      return null;
    }
  }

  public function fetch():array{
    $stsm=$this->pdo->prepare("SELECT * FROM 
    `worldcities` ORDER BY population DESC LIMIT 10");
    $stsm->execute();

    $models=[];

    $entries=$stsm->fetchAll(PDO::FETCH_ASSOC);
  
    foreach($entries AS $entry){
      $models[]=$this->arrayToModel($entry);
    }
    return $models;
  }

  public function paginate(int $page,int $prePage=15):array{
    $page=max(1,$page);
    $stsm=$this->pdo->prepare("SELECT * 
    FROM `worldcities` 
    ORDER BY population DESC 
    LIMIT :limit OFFSET :offset");
    $stsm->bindValue(":limit",$prePage,PDO::PARAM_INT);
    $stsm->bindValue(":offset",($page-1)*$prePage,PDO::PARAM_INT);
    $stsm->execute();

    $models=[];

    $entries=$stsm->fetchAll(PDO::FETCH_ASSOC);
  
    foreach($entries AS $entry){
      $models[]=$this->arrayToModel($entry);
    }
    return $models;
  }

  public function count(){
    $stsm=$this->pdo->prepare("SELECT COUNT(*) AS `count` FROM `worldcities`");
    $stsm->execute();
    $result=$stsm->fetch(PDO::FETCH_ASSOC);
    return $result['count'];
  }

  public function update($id, $properties) :WorldCityModel{
    $stsm=$this->pdo->prepare("UPDATE `worldcities` SET 
    `city`= :city ,
    `city_ascii`= :cityAscii, 
    `country`=:country ,
    `iso2`=:iso2 ,
    `population`=:population WHERE `id`=:id");
    $stsm->bindValue(':city',$properties['city']);
    $stsm->bindValue(':cityAscii',$properties['cityAscii']);
    $stsm->bindValue(':country',$properties['country']);
    $stsm->bindValue(':iso2',$properties['iso2']);
    $stsm->bindValue(':population',$properties['population']);
    $stsm->bindValue(':id',$id);
    $stsm->execute();

    return $this->fetchById($id);
  }

  // public function fetch():array{
  //   var_dump($this->pdo);

  //   $kabul=new WorldCityModel();
  //   $kabul->city='Kabul';
  //   $kabul->country='Afghanistan';
  //   $kabul->population=4273156;

  //   $berlin=new WorldCityModel();
  //   $berlin->city='Berlin';
  //   $berlin->country='Germany';
  //   $berlin->population=2000000;

  //   $nyc=new WorldCityModel();
  //   $nyc->city='New York City';
  //   $nyc->country='USA';
  //   $nyc->population=8000000;

  //   $entries=[
  //     $kabul,
  //     $berlin,
  //     $nyc,
  //   ];
  //   return $entries;
  // }
}