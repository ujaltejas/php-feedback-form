<?php
//simple array
$numbers = [1, 2, 33, 444, 5];
$fruits = array('apple', 'banana', 'orange');

// var_dump($numbers);

// echo $fruits[0];

//associative array
$colors = [
    1 => 'red',
    2 => 'blue',
    3 => 'green'
];

// echo $colors[3];

$hex = [
    'red' => '#f00',
    'green' => '#0f0',
    'blue' => '#00f'
];

// echo $hex['red'];

$person = [
    'first_name' => 'John',
    'last_name' => 'Doe',
    'age' => 30
];

// echo $person['first_name'];


//multidimensional array
$people = [
    [
        'first_name' => 'John',
        'last_name' => 'Doe',
        'age' => 30,
    ],
    [
        'first_name' => 'Brad',
        'last_name' => 'williams',
        'age' => 20,
    ],
    [
        'first_name' => 'John',
        'last_name' => 'curry',
        'age' => 45,
    ]
];

// echo $people[1]['last_name'];

var_dump(json_encode($people));
