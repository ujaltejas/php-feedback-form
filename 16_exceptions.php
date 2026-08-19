<?php


function inverse($x){
if(!$x){
    throw new Exception('Divion by zero');
}
return 1/$x;
}



try{
echo inverse(5);
echo inverse(0);
}catch(Exception $e){
echo 'caught Exception', $e->getmessage(),'';
}finally{
    echo 'first finally';
}

try{
echo inverse(0);
}catch(Exception $e){
echo 'caught Exception', $e->getmessage(),'';
}finally{
    echo 'second finally';
}

echo 'hello world';