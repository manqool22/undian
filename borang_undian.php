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
    padding: 25px 25px 15px 25px;
    border-radius: 16px;
    box-shadow: 0px 10px 25px rgba(0,0,0,0.4);
    width: 100%;
    max-width: 650px; /* Dioptimumkan sedikit lebar untuk susunan lajur kad calon */
    color: white; 
    box-sizing: border-box;
    margin: 30px auto; /* Kedudukan seimbang di tengah skrin */
}

#tajuk {
    text-align: center;
    margin-bottom: 10px;
}

#tajuk p {
    font-size: 24px;
    font-family: 'Tw Cen MT Condensed', sans-serif;
    font-weight: bold;
    margin: 0;
    letter-spacing: 0.5px;
}

.arahan-undi {
    text-align: center;
    font-size: 14px;
    color: #e2e8f0;
    margin-bottom: 20px;
}

/* Rekabentuk Grid Pemilihan Calon */
table {
    margin-left: auto;
    margin-right: auto;
    border-collapse: separate;
    border-spacing: 12px; /* Jarak antara kad calon */
}

td {
    text-align: center;
    width: 180px;
    padding: 15px 10px;
    vertical-align: top;
    background-color: rgba(255, 255, 255, 0.05); /* Panel kotak calon lutsinar */
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    transition: all 0.2s ease;
}

td:hover {
    background-color: rgba(255, 255, 255, 0.12);
    transform: translateY(-2px);
    border-color: rgba(255, 255, 255, 0.25);
}

td img {
    border-radius: 8px;
    object-fit: cover;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    background-color: rgba(255, 255, 255, 0.1);
}

td p {
    font-size: 13px;
    font-weight: 500;
    margin: 10px 0 8px 0;
    line-height: 1.4;
    min-height: 36px; /* Mengekalkan keselarasan tinggi nama */
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Custom Radio Button Alignment */
input[type='radio'] {
    transform: scale(1.2);
    cursor: pointer;
    margin-top: 5px;
}

/* Butang Membuang Undi Keemasan */
.btn-undi {
    background-color: #D4AF37; /* Butang Warna Emas */
    color: #000000;
    border: none;
    padding: 10px 30px;
    font-size: 14px;
    font-weight: bold;
    border-radius: 6px;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(212, 175, 55, 0.3);
    transition: all 0.2s ease;
    letter-spacing: 1px;
}

.btn-undi:hover {
    background-color: #bfa030;
    transform: translateY(-1px);
    box-shadow: 0 6px 15px rgba(212, 175, 55, 0.4);
}

/* Style untuk dropdown tukar background */
select {
    padding: 4px 6px;
    border-radius: 5px;
    border: 1px solid rgba(255,255,255,0.2);
    background-color: rgba(255, 255, 255, 0.15);
    color: white;
    font-size: 12px;
    outline: none;
    cursor: pointer;
}

select option {
    background-color: #2f4170;
    color: white;
}

.msg-no-record {
    text-align: center;
    padding: 30px;
    color: #cbd5e1;
    font-style: italic;
    font-size: 14px;
}

/* Container penukar latar belakang di dalam kad */
.bg-widget-card {
    margin-top: 25px;
    padding-top: 12px;
    border-top: 1px solid rgba(255, 255, 255, 0.15);
    text-align: center;
}
</style>
</head>
<body>

<div id="mainbody">

    <div id="tajuk"><p>Borang Undian</p></div>
    
    <div class="arahan-undi">Sila pilih SATU Murid Paling Bijak Subjek Matematik.</div>

    <?php
    $query = "SELECT * FROM calon ORDER BY nama_calon";
    $result = mysqli_query($conn, $query) or die(mysqli_error($conn));
    $jumlah = mysqli_num_rows($result);

    if ($jumlah > 0)
    {
        echo "<form method='post' action='proses_undi.php'>";
        echo "<table><tr>";

        $i = 0;
        foreach($result as $row)
        {
            $gmbr = "gambar/".$row['gambar'];
            $id = $row['id_calon'];

            echo "<td>";
            echo "<img src='".$gmbr."' width='120' height='120' alt='Gambar Calon'>";
            echo "<p>" . htmlspecialchars($row['nama_calon']) . "</p>";
            echo "<input type='radio' name='calon' value='".$id."' required>";
            echo "</td>";

            $i++;
            $lajur = 3;

            if($i % $lajur == 0 && $i < $jumlah) {
                echo "</tr><tr>";
            }
        }

        echo "</tr></table>";
        echo "<div style='text-align: center; margin-top: 15px;'>";
        echo "  <input type='submit' class='btn-undi' name='btnUndi' value='UNDI'>";
        echo "</div>";
        echo "</form>";
    }
    else {
        echo "<div class='msg-no-record'>Tiada rekod calon ditemui.</div>";
    }
    ?>

    <div class="bg-widget-card">
        <label for="bgSelect" style="font-size: 12px; color: #cbd5e1; display: inline-block; margin-right: 6px;">Tukar Latar Belakang:</label>
        <select id="bgSelect" onchange="changeBackground(this.value)">
            <option value="gambar/back.gif">Tema castle (Asal)</option>
            <option value="gambar/back5.gif">Tema cloud</option>
            <option value="gambar/back3.gif">Tema night</option>
        </select>
    </div>

</div>

<script>
// Fungsi menukar gambar latar belakang skrin
function changeBackground(bgUrl) {
    if (bgUrl) {
        document.body.style.backgroundImage = "url('" + bgUrl + "')";
        localStorage.setItem('selectedBg', bgUrl);
    }
}

// Mengekalkan pilihan fail latar belakang apabila halaman dimuatkan semula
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
<?php
//Tutup sambungan pangkalan data
mysqli_close($conn);
?>