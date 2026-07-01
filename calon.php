<?php
 session_start();
 
 //Panggil sambungan pangkalan data
 include ("db_conn.php");
 
  ################  Semak Login ADMIN   #################
 //btnLog1 - ialah butang Login pada borang Login admin
 if  (isset($_POST['btnLog1']))
 {
  //Dapatkan input dari borang Login admin
  $logid = $_POST['logid'];
  $pwdA = $_POST['passA'];
  
  //Tetapkan sendiri LoginID dan password Admin -  Hardcoded ;)
  if ($logid == "admin" && $pwdA == "12345") {
   //SESSION berperanan menyimpan data secara sementara
   //selagi pengguna belum Logout
   $_SESSION['peranan'] = "admin";
   $_SESSION['login'] = $logid;
   $_SESSION['nama'] = "Admin";
  
  //Paparkan popup mesej jika berjaya Login
  echo '<script>alert("Selamat datang Admin");
       window.location.href="utama.php";</script>';
  exit();
  }
  else {
   //Popup mesej jika gagal login
   //Kemudian, kembali ke borang Login
   echo'<script>alert("Login TD atau Kata Laluan SALAH!!");
       window.location.href="borang_loginAdmin.php";
      </script>';
   exit();
  }
 }
 ########################################################## Semak Login PENGGUNA dalam pangkalan data  #########
 elseif (isset($_POST['btnLog2']))
 {
  //Dapatkan input dari borang Login pengguna 
  $noP = $_POST['id_murid'];
  $pwdP = $_POST['passP'];
  
  //Semak input yang diterima dengan data dalam jadual PD
  $ql = "SELECT * FROM murid
         WHERE id_murid='$noP' AND kata_laluan='$pwdP'";
  $result=  mysqli_query($conn, $ql) or die (mysqli_error($conn));
  
  //Semak jika rekod wujud
  if(mysqli_num_rows($result) == 1) {
     $data = mysqli_fetch_assoc($result);
   $_SESSION['peranan'] = "murid";
   $_SESSION['id_murid'] = $data['id_murid'];
   $_SESSION['nama'] = $data['nama_murid'];
   $nama = $_SESSION['nama'];
   
   echo  '<script>alert("Selamat datang '.$nama.'");
          window.location.href="utama.php";</script>';
   exit();
  } else {
     echo  '<script>alert("id_murid atau Kata Laluan SALAH!!");
        window.location.href="index.php";</script>';
  }
 }
 ?>
<?php
include ("header.php");
include ("nav.php");
?>
<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
/* Mengaplikasikan tatatanda background sistem yang sama tanpa merosakkan header/nav */
body {
    background-image: url('gambar/back.gif');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
    min-height: 100vh;
    font-family: 'Inter', Arial, sans-serif;
}

#mainbody {
    background-color: rgba(35, 20, 60, 0.85);  
    padding: 35px;
    border-radius: 16px;
    box-shadow: 0px 10px 25px rgba(0,0,0,0.4);
    width: 100%;
    max-width: 750px;
    color: white; 
    box-sizing: border-box;
    margin: 50px auto;
}

#tajuk {
    text-align: center;
    margin-bottom: 25px;
}

#tajuk p {
    font-size: 26px;
    font-family: 'Tw Cen MT Condensed', sans-serif;
    font-weight: bold;
    margin: 0 0 15px 0;
    letter-spacing: 0.5px;
}

/* Professional Modern Action Button */
.btn-tambah {
    background-color: #D4AF37;
    color: #000;
    border: none;
    padding: 10px 20px;
    font-size: 14px;
    font-weight: bold;
    border-radius: 6px;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(212, 175, 55, 0.2);
    transition: all 0.2s ease;
}

.btn-tambah:hover {
    background-color: #bfa030;
    transform: translateY(-1px);
    box-shadow: 0 6px 15px rgba(212, 175, 55, 0.3);
}

/* Formalized Data Table */
table {
    width: 100%;
    margin-top: 10px;
    border-collapse: separate;
    border-spacing: 0;
    border-radius: 8px;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

th {
    height: 45px;
    text-align: center;
    font-weight: 600;
    font-size: 14px;
    color: white;
    background-color: rgba(255, 255, 255, 0.1);
    border-bottom: 2px solid rgba(255, 255, 255, 0.15);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

td {
    text-align: center;
    height: 70px;
    font-size: 15px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    padding: 8px;
}

/* Alternating Row Effects */
tr:nth-child(even) {
    background-color: rgba(255, 255, 255, 0.03);
}
tr:nth-child(odd) {
    background-color: transparent;
}
tr:hover td {
    background-color: rgba(255, 255, 255, 0.07);
    transition: background 0.2s ease;
}

/* Alignment rules */
td:nth-child(3) { text-align: left; font-weight: 500; padding-left: 20px; }
th:nth-child(3) { text-align: left; padding-left: 20px; }

/* Image scaling & Clean actions */
.candidate-img {
    border-radius: 8px;
    object-fit: cover;
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

.action-icon {
    transition: transform 0.2s ease, filter 0.2s ease;
}
.action-icon:hover {
    transform: scale(1.15);
    filter: brightness(1.2);
}

.msg-no-record {
    text-align: center;
    padding: 20px;
    color: #cbd5e1;
    font-style: italic;
}
</style>
</head>
<body>

<div id="mainbody">
    <div id="tajuk">
        <p>Senarai Calon Murid Lelaki Paling Popular</p>
        <button class="btn-tambah" onclick="window.location.href='borang_calon.php'">Tambah Calon</button>
    </div>

    <?php
    $query = "SELECT * FROM calon ORDER BY nama_calon";
    $result = mysqli_query($conn, $query) or die(mysqli_error($conn));

    $bil = 0;

    if (mysqli_num_rows($result) > 0)
    {
      echo "<table>";
      echo "<colgroup>";
      echo "  <col style='width: 10%;'>";
      echo "  <col style='width: 15%;'>";
      echo "  <col style='width: 47%;'>";
      echo "  <col style='width: 14%;'>";
      echo "  <col style='width: 14%;'>";
      echo "</colgroup>";
      echo "<tr>";
      echo "<th>Bil</th>";
      echo "<th>Gambar</th>";
      echo "<th>Nama Calon</th>";
      echo "<th>Edit</th>";
      echo "<th>Padam</th>";
      echo "</tr>";

      while($row = mysqli_fetch_assoc($result))
      {
       $bil++;
       $gmbr = "gambar/" .$row['gambar'];

       echo "<tr>";
       echo "<td>".$bil.".</td>";
       echo "<td><img src='".$gmbr."' class='candidate-img' width='50' height='50'></td>";
       echo "<td>".htmlspecialchars($row['nama_calon'])."</td>";
       echo "<td><a href='edit.php?id=".$row['id_calon']."'>
                 <img src='gambar/edit.png' class='action-icon' width='26' height='26' title='Edit'>
           </a></td>";
       echo "<td><a href='padam.php?id=".$row['id_calon']."'>
                 <img src='gambar/delete.png' class='action-icon' width='26' height='26' title='Padam'>
                 </a></td>";
       echo "</tr>";
      }
       echo "</table>";   
    }
    else {
      echo "<div class='msg-no-record'>Tiada rekod calon ditemui.</div>";
    }
    ?>
</div>

<div style="margin-top: 35px; margin-bottom: 25px; text-align: center;">
    <label for="bgSelect" style="font-size: 14px; color: #fff; display: block; margin-bottom: 8px; text-shadow: 1px 1px 3px rgba(0,0,0,0.8);">Tukar Latar Belakang:</label>
    <select id="bgSelect" onchange="changeBackground(this.value)" style="padding: 6px 12px; border-radius: 5px; width: 180px; border: 1px solid #ccc; cursor: pointer;">
        <option value="gambar/back.gif">Tema castle (Asal)</option>
        <option value="gambar/back5.gif">Tema cloud</option>
        <option value="gambar/back3.gif">Tema night</option>
    </select>
</div>   

<script>
function changeBackground(bgUrl) {
    if (bgUrl) {
        document.body.style.backgroundImage = "url('" + bgUrl + "')";
        localStorage.setItem('selectedBg', bgUrl);
    }
}

window.onload = function() {
    const savedBg = localStorage.getItem('selectedBg');
    const bgSelect = document.getElementById('bgSelect');

    if (savedBg) {
        document.body.style.backgroundImage = "url('" + savedBg + "')";
        if (bgSelect) {
            bgSelect.value = savedBg;
        }
    } else {
        document.body.style.backgroundImage = "url('gambar/back.gif')";
    }
}
</script>

<?php
mysqli_close($conn);
include ("footer.php");
?>
</body>
</html>