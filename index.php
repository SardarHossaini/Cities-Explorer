<?php

require __DIR__."/inc/all.inc.php";


render("index.view",[]);

$letter=get_alphabet();
var_dump($letter);