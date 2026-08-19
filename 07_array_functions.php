<?php
$fruits=['apple','banana','orange'];

//get length
// echo count($fruits);

//search array
// var_dump(in_array('apple', $fruits));

//add to array
$fruits[]='lemon';
array_push($fruits,'kiwi'. 'mango');
array_unshift($fruits,'strawberry');

//remove from array
array_pop($fruits);
array_shift($fruits);
// unset($fruits[1]);

//slpit into 2 chunks
$chuncked_array=array_chunk($fruits,2);
// print_r($chuncked_array);

// print_r($fruits);

$arr=[1,2,3];
$arr1=[4,5,6];

$arr2=array_merge($arr,$arr1);
$arr3=[...$arr, ...$arr1];
// print_r($arr3);

$a=['green', 'red'];
$b=['yellow', 'blue'];
$c=array_combine($a,$b);
// print_r($c);
$keys=array_keys($c);
// print_r($keys);

$flipped=array_flip($c);
// print_r($flipped);

$num=range(1,20);
//print_r($num);

$newNumbers=array_map(function($number){
    return "number ${number}";
}, $num);
// print_r($newNumbers);

$lessThan10=array_filter($num, fn($number)=>$number<=10);
// print_r($lessThan10);

$sum=array_reduce($num,fn($carry,$number)=>$carry+$number);
var_dump($sum);
