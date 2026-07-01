<?php 
include ("session.php");

//Dapatkan data pengundi dan undian yang dibuat
$noP = $_SESSION['id_murid']; //pengundi
$idC = $_POST['calon']; //undian

//Semak sama ada pengundi telah mengundi atau belum
//Jika sudah mengundi, keluarkan popup mesej
$semak = "SELECT id_murid FROM undian 
          WHERE id_murid = '$noP'";

$result = mysqli_query($conn, $semak) or die(mysqli_error($conn));

if (mysqli_num_rows($result) == 1)
{
    echo '<script> 
            alert("Anda sudah mengundi!!"); 
            window.location.href="keputusan.php"; 
          </script>';
}
else 
{
    //Jika pengundibelum mengundi,
    //simpan data undian dalam jadual
    $mysql= "INSERT INTO undian (id_murid, id_calon) 
             VALUES ('$noP', '$idC')";

    if (mysqli_query($conn, $mysql)) 
    {
        //papar popup mesej jika berjaya
        echo '<script>
                alert("Terima kasih kerana mengundi"); 
                window.location.href="keputusan.php"; 
              </script>';
    } 
    else 
    { 
        echo "Error ; " . mysqli_error($conn); 
    }
}

//Tutup sambungan PD
mysqli_close($conn); 
?>