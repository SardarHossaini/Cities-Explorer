<?php

function e($value){
  return htmlspecialchars($value,ENT_QUOTES,'UTF-8');
}

function render($view,$params){
  extract($params);
  ob_start();
  require __DIR__."/../views/pages/".$view.".php";
  $contents=ob_get_clean();

  require __DIR__."/../views/layout/main.view.php";
}

function get_alphabet(){
  $A=ord('A');
  $Z=ord('Z');

  $letter=[];

  for($x=$A;$x<=$Z;$x++){
    $letter[]=chr($x);
  }
  return $letter;
}
