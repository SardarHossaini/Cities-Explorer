<?php

class WorldCityRepository{
  public function __construct(private PDO $pdo){}

  public function fetch():array{
    $stsm=$this->pdo->prepare("SELECT `id`, `city`, `lat`, `lng`, 
    `country`, `iso2`, `iso3`, `capital`, `population` FROM 
    `worldcities` ORDER BY population DESC LIMIT 10");
    $stsm->execute();
    $model=[];
    $entries=$stsm->fetchAll(PDO::FETCH_ASSOC);
    
    foreach($entries AS $entry){
      $model[]=new WorldCityModel(
        $entry['id'],
        $entry['city'],
        $entry['cityAscii'],
        $entry['lat'],
        $entry['lng'],
        $entry['country'],
        $entry['iso2'],
        $entry['iso3'],
        $entry['adminName'],
        $entry['capital'],
        $entry['population']
      );
    }

    return $entries;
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