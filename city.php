<?php

require __DIR__."/inc/all.inc.php";
$id=(int) ($_GET['id'] ?? 0);

$worldCityReopsitory=new WorldCityRepository($pdo);
$city=$worldCityReopsitory->fetchById($id);

render("city.view",[
  'city'=>$city]);
