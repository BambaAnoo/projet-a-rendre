<?php 

    try {
        $db = new PDO('mysql:host=localhost;dbname=gestiontache','root','');
    } catch (PDOException $e) {
        print "ERREUR ".$e->getmessage()."</br>";
    }
?>