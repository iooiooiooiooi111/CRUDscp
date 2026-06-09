<?php 

    include "credentials.php";
    
    /*connect object connects to database*/
    $connection = new mysqli("localhost", $user, $pw, $db);
    
    /*select all records from our table*/
    
    $records = $connection->prepare("select * from scp");
    
    /*run the command*/
    $records->execute(); 
    $result = $records->get_result();

?>