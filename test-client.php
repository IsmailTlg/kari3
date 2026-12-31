<?php
require_once "public/classes/client.php";

try{
    $clientOne = new Client('msodi', 'ahmed', '0612345678');
    $clientTwo = new Client('AB', 'jafar', '0699887766');
    echo $clientOne->nomComplete() . '<br>';
    echo $clientTwo->nomComplete();
    echo '<br>' . $clientTwo->getTelephone();
}catch(InvalidArgumentException $e){
    echo $e->getMessage();
}

?>