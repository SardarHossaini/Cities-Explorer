<?php



require __DIR__."/inc/all.inc.php";

$page=(int) ($_GET['page'] ?? 1);
$page=max(1,$page);

$perPage=15;

$worldCityReopsitory=new WorldCityRepository($pdo);
$entries=$worldCityReopsitory->paginate($page,$perPage);
$count=$worldCityReopsitory->count();


render("index.view",[
  'entries'=>$entries,
  'pagination'=>[
    'count'=>$count,
    'page'=>$page,
    'prePage'=>$perPage
  ]

]);
