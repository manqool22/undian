<?php
session_start();

// Panggil sambungan pangkalan data
include("db_conn.php");

################  Semak Login ADMIN   #################
// btnLog1 - ialah butang Login pada borang Login admin
if (isset($_POST['btnLog1']))
{
    // Dapatkan input dari borang Login admin
    $logid = $_POST['logid'];
    $pwdA = $_POST['passA'];
     
    // Tetapkan sendiri LoginID dan password Admin - Hardcoded ;)
    if ($logid == "admin" && $pwdA == "12345") {
        // SESSION berperanan menyimpan data secara sementara
        $_SESSION['admin'] = true; // Sesuai dengan semakan di utama.php
        $_SESSION['peranan'] = "admin";
        $_SESSION['login'] = $logid;
        $_SESSION['nama'] = "Admin";
     
        // Paparkan popup mesej jika berjaya Login
        echo '<script>alert("Selamat datang Admin");
              window.location.href="utama.php";</script>';
        exit();
    }
    else {
        // Popup mesej jika gagal login
        echo '<script>alert("Login ID atau Kata Laluan SALAH!!");
              window.location.href="borang_loginAdmin.php";
              </script>';
        exit();
    }
}
################ Semak Login PENGGUNA (Guna Prepared Statement untuk Keselamatan) #########
elseif (isset($_POST['btnLog2']))
{
    // Dapatkan input dari borang Login pengguna 
    $noP = $_POST['id_murid'];
    $pwdP = $_POST['passP'];
     
    // Guna Prepared Statement untuk mengelakkan SQL Injection (Hacking)
    $stmt = mysqli_prepare($conn, "SELECT id_murid, nama_murid FROM murid WHERE id_murid = ? AND kata_laluan = ?");
    mysqli_stmt_bind_param($stmt, "ss", $noP, $pwdP);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
     
    // Semak jika rekod wujud
    if (mysqli_num_rows($result) == 1) {
        $data = mysqli_fetch_assoc($result);
        
        $_SESSION['id_murid'] = $data['id_murid'];
        $_SESSION['nama'] = $data['nama_murid'];
        $_SESSION['peranan'] = "murid";
        
        $nama = $_SESSION['nama'];
        
        echo '<script>alert("Selamat datang '.$nama.'");
              window.location.href="utama.php";</script>';
        exit();
    } else {
        echo '<script>alert("ID Murid atau Kata Laluan SALAH!!");
              window.location.href="index.php";</script>';
        exit();
    }
}

// Tutup sambungan pangkalan data
mysqli_close($conn);
?>