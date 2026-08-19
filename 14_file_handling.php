<?php

$file='extras/users.txt';

if(file_exists($file)){
    //echo readfile($file);
    $handle=fopen($file,'r');
    $contents=fread($handle,filesize($file));
    fclose($handle);
    echo $contents;
}else{
   $handle=fopen($file,'w');
   $contents='brad'. PHP_EOL.'jim'.PHP_EOL.'sara';
   fwrite($handle,$contents);
   fclose($handle);
}