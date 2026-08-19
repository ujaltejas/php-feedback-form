 <?php

 function registerUser($email){
     echo "$email registered";
 }
//  registerUser('brad');

function sum($a=4, $b=5){
    return $a + $b;
}
$number=sum();
// echo $number;

$subtract = function($a, $b){
    return $a - $b;
};
// echo $subtract(10, 5);

$multiply = function($a, $b){
    return $a * $b;
};
$number=$multiply(10, 5);
// echo $number;

$multiply = fn($a, $b) => $a * $b;
// echo $multiply(10, 5);