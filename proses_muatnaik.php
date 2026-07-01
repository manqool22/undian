<?php
include ("session.php");

// Format files csv yang diterima browser
$jenis = array(
    'text/x-comma-separated-values',
    'text/comma-separated-values',
    'application/x-csv',
    'text/x-csv',
    'text/csv',
    'application/csv',
    'application/vnd.ms-excel'
);
         
// Dapatkan fail csv yang dimuat naik (Seleraskan guna 'file-csv' seperti dalam borang HTML)
if (isset($_FILES["file-csv"])) {
    
    $file_type = $_FILES['file-csv']['type'];
    $file_tmp  = $_FILES["file-csv"]["tmp_name"];

    // Pastikan hanya fail csv sahaja yang diterima 
    if (in_array($file_type, $jenis)) {
        
        // Buka dan baca fail tersebut, r = read only 
        $file_open = fopen($file_tmp, "r");

        // Flag untuk menjejak jika ada pertembungan ID atau error
        $error_wujud = false;

        // Baca data baris demi baris 
        while (($data = fgetcsv($file_open)) !== FALSE) {
            // Simpan data dalam pembolehubah
            $id_murid = $data[0];
            $nama     = $data[1];
            $pwd      = $data[2];
          
            // Semak jika id_murid sudah wujud dalam jadual murid
            $sql = "SELECT * FROM murid WHERE id_murid='$id_murid'";
            $res = mysqli_query($conn, $sql) or die(mysqli_error($conn));

            // Jika id_murid wujud, tukar flag ralat kepada true
            if (mysqli_num_rows($res) > 0) {
                $error_wujud = true;
                continue; // Langgar baris ini, teruskan baca baris seterusnya
            } else {
                // Jika id_murid belum wujud, simpan data dalam database
                $query_insert = "INSERT INTO murid (id_murid, nama_murid, kata_laluan) VALUES ('$id_murid', '$nama', '$pwd')";
                      
                if (!mysqli_query($conn, $query_insert)) {
                    echo "Error: " . mysqli_error($conn);
                    exit();
                }
            }
        }
        
        // Tutup fail CSV selepas tamat pembacaan loop
        fclose($file_open);

        // Berikan maklum balas akhir kepada pengguna sesudah tamat loop
        if ($error_wujud) {
            echo '<script>
                    alert("Proses selesai, namun terdapat beberapa ID Murid yang sudah wujud dalam sistem dan tidak dimasukkan semula.");
                    window.location.href="pengundi.php";
                  </script>';
        } else {
            echo '<script>
                    alert("Berjaya muat naik semua data maklumat pengundi!");
                    window.location.href="pengundi.php";
                  </script>';
        }

    } else {
        // Paparkan popup mesej jika fail yang dipilih bukan format csv 
        echo '<script>
                alert("Pilih fail .csv sahaja!");
                window.location.href="pengundi.php";
              </style>';
    }
} else {
    echo '<script>
            alert("Sila pilih fail untuk dimuat naik.");
            window.location.href="pengundi.php";
          </script>';
}

// Tutup sambungan pangkalan data
mysqli_close($conn);
?>