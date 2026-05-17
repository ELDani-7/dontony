<?php
   $host = "localhost";
   $user = "root";
   $password = "";
   $dbname = "dontony_db";
   $conn = new mysqli($host, $user, $password, $dbname);

   if ($conn->connect_error) {
      die("Erros de Conexion". $conn->connect_error);
   }


   $conn->set_charset("utf8mb4");
   
?>
