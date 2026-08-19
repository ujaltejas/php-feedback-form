<?php
$string='Hello world';

//get the string length
echo strlen($string);
echo '<br>';

//find the position of the first occurrence of a substring in a string
echo strpos($string,'o');
echo '<br>';

//find the position of the last occurrence of a substring in a string
echo strrpos($string,'o');
echo '<br>';

//reverse a string
echo strrev($string);
echo '<br>';

//convert all characters in a string to lowercase
echo strtolower($string);
echo '<br>';

//convert all characters in a string to uppercase
echo strtoupper($string);
echo '<br>';

//convert the first character of each word in a string to uppercase
echo ucwords($string);
echo '<br>';

//replace a string with another string
echo str_replace('world','Dunia',$string);
echo '<br>';

//get a portion of a string specified by the offset and length
echo substr($string,0,5);
echo '<br>';
echo substr($string,5);
echo '<br>';

//start with
if(str_starts_with($string,'Hello')){
    echo 'YES';
};
echo '<br>';

//end with
if(str_ends_with($string,'world')){
    echo 'YES';
};
echo '<br>';

$string2='<script>alert(1)</script>';
echo htmlspecialchars ($string2);

printf('%s likes to %s', 'John', 'code');
echo '<br>';

printf('1+1=%d',1+1);
echo '<br>';
printf('1+1=%f',1+1);
echo '<br>';
