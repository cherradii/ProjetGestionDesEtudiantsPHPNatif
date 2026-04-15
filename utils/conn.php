<?php
    try {
        $conn = new PDO('mysql:host=localhost;dbname=tdia', 'root', '');
        // echo "success";
    } catch (PDOException $ex) {
        echo "Error ". $ex->getMessage();
    }

?>