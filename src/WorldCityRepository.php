<?php

class WorldCityRepository{
  public function fetch():array{
    $kabul=new WorldCityModel();
    $kabul->city='Kabul';
    $kabul->country='Afghanistan';
    $kabul->population=4273156;

    $berlin=new WorldCityModel();
    $berlin->city='Berlin';
    $berlin->country='Germany';
    $berlin->population=2000000;

    $nyc=new WorldCityModel();
    $nyc->city='New York City';
    $nyc->country='USA';
    $nyc->population=8000000;

    $entries=[
      $kabul,
      $berlin,
      $nyc,
    ];
    return $entries;
  }
}