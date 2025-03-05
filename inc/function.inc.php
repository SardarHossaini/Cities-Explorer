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

// added flag of country
function get_flag_for_country(string $iso2) :string{
  $iso2=strtolower($iso2);
  if(strlen($iso2)!==2){
    return $iso2;
  }
  return (mb_chr(127462+ord($iso2[0])-ord('a')).   
          mb_chr(127462+ord($iso2[1])-ord('a'))
        );
}