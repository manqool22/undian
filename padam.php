<?php 
//Session
include('session.php');

//Dapatkan id_calon
$id = $_GET["id"];

//Dapatkan nama file gambar
$query = "SELECT * FROM calon WHERE id_calon = '$id'";
$result = mysqli_fetch_array($result);
$gmbr = $row['gambar'];
$lokasi = "gambar/".$gmbr;

//Padam rekod dari jadual
$mysql = "DELETE FROM calon WHERE id_calon='$id'";

if (mysqli_query($conn, $mysql)) {
    unlink($lokasi);
    echo '<script>alert("Calon berjaya dipadam!");
        window.location.href="calon.php";
        </script>';
} else {
    echo "Ralat : " . mysqli_error($conn);
}

//Tutup sambungan PD
mysqli_close($conn);
?>