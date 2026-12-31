<?php
require_once "public/classes/client.php";
$clientOne = new Client('ms3odi', 'ahmed', '0612345678');
$clientTwo = new Client('n3mati', 'ja3far', 'abc');
echo $clientOne->nomComplete() . '<br>';
echo $clientTwo->nomComplete();
echo '<br>' . $clientTwo->getTelephone();

?>