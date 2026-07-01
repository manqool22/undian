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
    max-width: 500px; /* Lebar dikecilkan kekal kompak dan kemas */
    color: white; 
    box-sizing: border-box;
    margin: 35px auto; /* Kedudukan seimbang di tengah skrin */
}

#tajuk {
    text-align: center;
    margin-bottom: 15px;
}

#tajuk p {
    font-size: 24px;
    font-family: 'Tw Cen MT Condensed', sans-serif;
    font-weight: bold;
    margin: 0;
    letter-spacing: 0.5px;
}

/* Formalized Translucent Data Table */
table {
    width: 100%;
    margin: 15px auto 10px auto;
    border-collapse: separate;
    border-spacing: 0;
    border-radius: 8px;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

th {
    height: 38px;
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
    height: 38px;
    font-size: 14px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    padding: 6px 12px;
}

/* Base style untuk baris jadual */
tr {
    background-color: transparent;
}

/* Kesan khas untuk Calon Mendapat Undian Tertinggi (Tempat Pertama) */
tr:nth-child(2) {
    background-color: #D4AF37; /* Warna Emas */
    color: #000000; /* Teks Hitam supaya jelas */
    font-weight: bold;
}

/* Alternating row color effects untuk baris selain tempat pertama */
tr:nth-child(even):not(:nth-child(2)) {
    background-color: rgba(255, 255, 255, 0.03);
}

tr:hover td {
    background-color: rgba(255, 255, 255, 0.08);
    transition: background 0.15s ease;
}

/* Kekalkan teks nama calon di sebelah kiri */
td:nth-child(1) {
    text-align: left;
    padding-left: 20px;
}
th:nth-child(1) {
    text-align: left;
    padding-left: 20px;
}

/* Form inputs & dropdown controls */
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
    padding: 20px;
    color: #cbd5e1;
    font-style: italic;
    font-size: 14px;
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

    <div id="tajuk"><p>Keputusan Undian</p></div>

    <?php
    $query = "SELECT nama_calon,
              COUNT(id_calon) AS jumlah_undi
              FROM Undian
              INNER JOIN calon USING (id_calon) 
              GROUP BY id_calon, nama_calon 
              ORDER BY jumlah_undi DESC";

    $result = mysqli_query($conn, $query) or die(mysqli_error($conn));

    if (mysqli_num_rows($result) > 0)
    {
        echo "<table>";
        echo "<colgroup>";
        echo "  <col style='width: 65%;'>";
        echo "  <col style='width: 35%;'>";
        echo "</colgroup>";
        echo "<tr>";
        echo "<th>Calon</th>";
        echo "<th>Jumlah Undian</th>";
        echo "</tr>";

        while($row = mysqli_fetch_assoc($result))
        {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['nama_calon']) . "</td>";
            echo "<td>" . htmlspecialchars($row['jumlah_undi']) . " undi</td>";
            echo "</tr>";
        }

        echo "</table>";
    }
    else {
        echo "<div class='msg-no-record'>Tiada rekod undian ditemui.</div>";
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
mysqli_close($conn);
?>