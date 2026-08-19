<?php
$age = 16;


// if($age>=18){
//     echo "You are old enough to vote";
// }else{
//     echo "You are not old enough to vote";
// }

$t = date("H");
// echo $t;

// if ($t < 12) {
//     echo "Good Morning";
// } else if ($t < 18) {
//     echo "Good Afternoon";
// } else {
//     echo "Good Evening";
// }


$posts = ['First Post'];

// if (!empty($posts)) {
//     echo $posts[0];
// } else {
//     echo 'No posts';
// }

// echo !empty($posts) ? $posts[0] : 'No posts';

// $firstPost=!empty($posts) ? $posts[0] : 'No posts';
// $firstPost=!empty($posts) ? $posts[0] : Null;

// $firstPost=$posts[0] ?? 'No posts';

// echo $firstPost;

$favcolor='red';

switch ($favcolor) {
    case 'red':
        echo 'Your favorite color is red';
        break;
    case 'blue':
        echo 'Your favorite color is blue';
        break;
    case 'green':
        echo 'Your favorite color is green';
        break;
    default:
        echo 'Your favorite color is something else';
        break;
}