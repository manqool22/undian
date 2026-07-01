<?php

session_start();

session_unset(); //Padam semua data session

session_destroy(); //Hapuskan session

//Redirect ke halaman utama

header("Location: index.php");

exit();

?>