<?php
//for loop
// for ($i = 0; $i <= 10; $i++) {
//     // echo $i . '<br>';
//     echo 'Number' . $i . '<br>';
// }

// while loop
// $i = 1;
// while ($i <= 15) {
//     echo 'Number' . $i . '<br>';
//     // $i++;
//     $i = $i + 1;
// }

//do while loop
// $i = 6;
// do {
//     echo 'Number' . $i . '<br>';
//     // $i++;
//     $i = $i + 1;
// } while ($i <= 5);

// foreach loop
$posts = ['First Post', 'Second Post', 'Third Post'];

// for($i=0; $i < count($posts); $i++){
//     echo $posts[$i] . '<br>';
// }

// foreach ($posts as $post) {
//     echo $post . '<br>';
// }

// foreach ($posts as $index => $post) {
//     echo $index + 1 . ' - ' . $post . '<br>';
// }

$person=[
    'first_name' => 'John',
    'last_name' => 'Doe',
    'email' => 'M5mDd@example.com'
];

foreach($person as $key => $value){
    echo $key . ' - ' . $value . '<br>';
}