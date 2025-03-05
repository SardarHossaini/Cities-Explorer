<?php



require __DIR__."/inc/all.inc.php";

$worldCityReopsitory=new WorldCityRepository($pdo);
$entries=$worldCityReopsitory->fetch();

render("index.view",[
  'entries'=>$entries]);
