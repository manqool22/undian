<?php
 $db_host = "localhost";
 $db_user = "root";       //Username phpmyadmin   
 $db_pwd = "password";            //Password phpnyadmin
 $db_name = "voting4sfour";    //Nama pangkalan data

 //Cipta sambungan ke pangkalan data
 $conn = mysqli_connect( $db_host, $db_user , $db_pwd, $db_name );
  
 //Semak sambungan
 //Jika tak berjaya, keluarkan mesej ralat 
 if (!$conn) { 
     die(mysqli_connect_error());
 } 
 //echo "Sambungan ke pagkalan data berjaya";
 ?>