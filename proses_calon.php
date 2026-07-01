<?php
include("session.php");
include("db_conn.php"); // Pastikan sambungan DB disertakan jika tiada dalam session.php

// 1. Dapatkan data input daripada borang_calon.php
$idC = $_POST['id']; // Ditambah semicolon ;
$namaC = $_POST['nama'];

// 2. Maklumat fail gambar
$gambar = $_FILES["gmbr"]["name"];
$tempname = $_FILES["gmbr"]["tmp_name"];
$fileExt = strtolower(pathinfo($gambar, PATHINFO_EXTENSION));

// 3. Tetapkan folder simpanan
$folder = "gambar/" . $gambar;

// 4. Proses simpan gambar dan data
if (move_uploaded_file($tempname, $folder)) {
    
    // Gunakan mysqli_real_escape_string untuk keselamatan nama calon
    $namaC = mysqli_real_escape_string($conn, $namaC);
    
    // Simpan data calon dalam jadual
    $mysql = "INSERT INTO calon (id_calon, nama_calon, gambar)
              VALUES ('$idC', '$namaC', '$gambar')";
            
    if (mysqli_query($conn, $mysql)) {
        echo '<script>
                alert("Calon baharu berjaya disimpan!");
                window.location.href="calon.php";
              </script>';
    } else {
        echo "Error: " . mysqli_error($conn);
    }
    
} else {
    echo "Ralat: Gambar gagal dimuat naik ke folder.";
}

// Tutup sambungan
mysqli_close($conn);
?>