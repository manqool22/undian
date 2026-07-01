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
    margin: 0;
    padding: 0;
}

#mainbody {
    background-color: rgba(47, 65, 112, 0.85); /* Tona warna biru lutsinar sedondon sistem */
    padding: 22px 25px 15px 25px; /* Padding dikurangkan supaya kotak lebih pendek */
    border-radius: 16px;
    box-shadow: 0px 10px 25px rgba(0,0,0,0.4);
    width: 100%;
    max-width: 500px; /* Lebar dikecilkan kekal kompak */
    color: white; 
    box-sizing: border-box;
    margin: 20px auto; /* Margin atas/bawah dikecilkan supaya muat skrin */
}

#tajuk {
    text-align: center;
    margin-bottom: 12px;
}

#tajuk p {
    font-size: 22px;
    font-family: 'Tw Cen MT Condensed', sans-serif;
    font-weight: bold;
    margin: 0;
    letter-spacing: 0.5px;
}

#tajuk h5 {
    font-size: 18px;
    font-family: 'Tw Cen MT Condensed', sans-serif;
    font-weight: bold;
    margin: 20px 0 10px 0;
    border-top: 1px solid rgba(255, 255, 255, 0.2);
    padding-top: 12px;
    letter-spacing: 0.5px;
}

/* Form inputs & dropdown controls */
select, input[type="text"], input[type="file"] {
    padding: 6px 10px;
    border-radius: 6px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    background-color: rgba(255, 255, 255, 0.15);
    color: white;
    font-size: 13px;
    outline: none;
    box-sizing: border-box;
}

select option {
    background-color: #2f4170;
    color: white;
}

/* Modern Action Buttons */
.btn-sistem {
    background-color: #D4AF37; /* Butang Warna Emas */
    color: #000;
    border: none;
    padding: 6px 14px;
    font-size: 13px;
    font-weight: bold;
    border-radius: 6px;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(212, 175, 55, 0.2);
    transition: all 0.2s ease;
    margin-left: 5px;
}

.btn-sistem:hover {
    background-color: #bfa030;
    transform: translateY(-1px);
    box-shadow: 0 6px 15px rgba(212, 175, 55, 0.3);
}

.btn-cetak {
    background-color: #0284c7; /* Butang Biru Cetak */
    color: white;
    border: none;
    padding: 7px 18px;
    font-size: 13px;
    font-weight: 600;
    border-radius: 6px;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(2, 132, 199, 0.2);
    transition: all 0.2s ease;
    margin-top: 10px;
}

.btn-cetak:hover {
    background-color: #0369a1;
    transform: translateY(-1px);
}

/* Formalized Translucent Data Table */
table {
    width: 100%;
    margin: 12px auto 8px auto;
    border-collapse: separate;
    border-spacing: 0;
    border-radius: 8px;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

th {
    height: 34px;
    text-align: center;
    font-weight: 600;
    font-size: 13px;
    color: white;
    background-color: rgba(255, 255, 255, 0.12);
    border-bottom: 2px solid rgba(255, 255, 255, 0.2);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

td {
    text-align: center;
    height: 34px;
    font-size: 13px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    padding: 4px 6px;
}

/* Alternating Row Color Effects */
tr:nth-child(even) {
    background-color: rgba(255, 255, 255, 0.03);
}
tr:nth-child(odd) {
    background-color: transparent;
}
tr:hover td {
    background-color: rgba(255, 255, 255, 0.08);
    transition: background 0.15s ease;
}

/* Column Specific Alignments */
td:nth-child(3) { text-align: left; font-weight: 500; padding-left: 15px; }
th:nth-child(3) { text-align: left; padding-left: 15px; }

.msg-no-record {
    text-align: center;
    padding: 15px;
    color: #cbd5e1;
    font-style: italic;
    font-size: 13px;
}

/* Container penukar latar belakang di dalam kad */
.bg-widget-card {
    margin-top: 20px;
    padding-top: 12px;
    border-top: 1px solid rgba(255, 255, 255, 0.15);
    text-align: center;
}
</style>
</head>
<body>

<div id="mainbody">

    <div id="tajuk"><p>Senarai Pengundi</p></div>

    <form action="" method="post" style="margin-bottom: 5px;">
        <div style="text-align: center; display: flex; justify-content: center; align-items: center; gap: 4px;">
            <select name="kategori">
                <option>Pilih Carian</option>
                <option value="no">id_murid</option>
                <option value="nama">nama_murid</option>
            </select>
            <span>:</span>
            <input type="text" name="carian" placeholder="Kata kunci..." style="max-width: 140px;">
            <input type="submit" class="btn-sistem" value="Cari" name="cari">
        </div>
    </form>

    <?php
    if(isset($_POST['cari']) && !empty($_POST['carian']))
    {
      switch ($_POST["kategori"])
      {
      case "no" :
      $query = "SELECT * FROM murid WHERE id_murid = '$_POST[carian]'";
      break;
      default:
      $query = "SELECT * FROM murid WHERE nama_murid LIKE '%$_POST[carian]%' ORDER BY nama_murid";
      }
    } else {
      $query = "SELECT * FROM murid ORDER BY id_murid";
    }

    $result = mysqli_query($conn, $query) or die(mysqli_error($conn));
    $bil = 0;

    if (mysqli_num_rows($result) > 0)
    {
      echo "<table>";
      echo "<colgroup>";
      echo "  <col style='width: 15%;'>";
      echo "  <col style='width: 35%;'>";
      echo "  <col style='width: 50%;'>";
      echo "</colgroup>";
      echo "<tr>";
      echo "<th>Bil</th>";
      echo "<th>Id Murid</th>";
      echo "<th>Nama Murid</th>";
      echo "</tr>";

      while($row = mysqli_fetch_assoc($result))
      {
          $bil++;
          echo "<tr>";  
          echo "<td>" . $bil . ".</td>";
          echo "<td>" . htmlspecialchars($row['id_murid']) . "</td>";
          echo "<td>" . htmlspecialchars($row['nama_murid']) . "</td>";
          echo "</tr>";
      } 
      echo "</table>";
      echo "<div style='text-align: center;'><button class='btn-cetak' onclick='window.print()'>Cetak Senarai</button></div>";
    }
    else { 
        echo "<div class='msg-no-record'>Tiada rekod pengundi ditemui.</div>"; 
    }
    ?>

    <div id="tajuk">
        <h5>Muat Naik Data Pengundi</h5>
    </div>

    <form action="proses_muatnaik.php" method="POST" enctype="multipart/form-data">
        <div style="text-align: center; background-color: rgba(255,255,255,0.03); padding: 12px; 
		border-radius: 8px; border: 1px dashed rgba(255,255,255,0.12);">
            <span style="font-size: 12px; color: #cbd5e1; display: block; margin-bottom: 8px;">
                Pilih fail untuk dimuat naik (.csv sahaja) :
            </span>
            <input type="file" name="file_csv" accept=".csv" required style="max-width: 100%; font-size: 12px;">
            <div style="margin-top: 10px;">
                <input type="submit" class="btn-sistem" name="upload" value="Muat Naik">
            </div>
        </div>
    </form>

    <div class="bg-widget-card">
        <label for="bgSelect" style="font-size: 12px; color: #cbd5e1; display: inline-block;
		margin-right: 6px;">Tukar Latar Belakang:</label>
        <select id="bgSelect" onchange="changeBackground(this.value)" style="padding:
		4px 6px; border-radius: 5px; width: 150px; border:
		1px solid rgba(255,255,255,0.2); cursor: pointer; font-size: 12px;">
            <option value="gambar/back.gif">Tema castle (Asal)</option>
            <option value="gambar/back5.gif">Tema cloud</option>
            <option value="gambar/back3.gif">Tema night</option>
        </select>
    </div>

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

<?php include ("footer.php"); ?>
</body>
</html>