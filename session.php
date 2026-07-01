 <?php
 session_start();
 include ("db_conn.php");
 
 //Semak jika pengguna belum Login, kembali ke index
 if (!isset($_SESSION['peranan']))
 {
    header("Location: index.php");
	exit();
 }
 ?>