<?php
include ("db_conn.php");

//Dapatkan input pengguna dari borang
$noP = $_POST['no'];
$namaP = $_POST['nama'];
$pwdP = $_POST['pass'];

//semak jika id_murid telah wujud dalam DB
$semak = "SELECT id_murid FROM murid
          WHERE id_murid = '$noP'";

$result = mysqli_query($conn, $semak) or die(mysqli_error($conn));

//Jika no_murid sudah wujud, papar mesej popup
if (mysqli_num_rows($result) == 1)
{
 echo '<script>
          alert("Akaun anda telah didaftarkan!!");
          window.location.href="borang_daftar.php";
       </script>';
}
else {
    //Jika no_murid belum wujud, simpan data dalam DB
    $mysqli = "INSERT INTO murid
               (id_murid, nama_murid, kata_laluan)
               VALUES ('$noP', '$namaP', '$pwdP')";
    
    if (mysqli_query($conn, $mysqli))
    {
        //Popup mesej jika berjaya daftar akaun 
        echo '<script>
                 alert("Berjaya Daftar Akaun Baharu!!");
                 window.location.href="index.php";             
              </script>';
    } else {
        echo "Error : " . mysqli_error($conn);
    }
}

//Tutup sambungan DB
mysqli_close($conn);
?>