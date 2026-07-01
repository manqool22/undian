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
    margin-bottom: 20px;
}

#tajuk p {
    font-size: 24px;
    font-family: 'Tw Cen MT Condensed', sans-serif;
    font-weight: bold;
    margin: 0;
    letter-spacing: 0.5px;
}

/* Reka Bentuk Struktur Borang */
.form-group {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
}

.form-group label {
    width: 30%;
    font-size: 13px;
    font-weight: 500;
    color: #e2e8f0;
    text-align: right;
    padding-right: 15px;
}

.form-control-wrapper {
    width: 70%;
}

/* Form inputs & dropdown controls */
input[type="text"], input[type="file"] {
    width: 100%;
    padding: 8px 12px;
    border-radius: 6px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    background-color: rgba(255, 255, 255, 0.15);
    color: white;
    font-size: 13px;
    outline: none;
    box-sizing: border-box;
}

input[type="file"] {
    padding: 6px 10px;
    font-size: 12px;
}

/* Modern Action Buttons */
.btn-simpan {
    background-color: #D4AF37; /* Butang Warna Emas */
    color: #000000;
    border: none;
    padding: 10px 24px;
    font-size: 14px;
    font-weight: bold;
    border-radius: 6px;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(212, 175, 55, 0.2);
    transition: all 0.2s ease;
    width: 100%; /* Lebar penuh pada kontainer aksi */
}

.btn-simpan:hover {
    background-color: #bfa030;
    transform: translateY(-1px);
    box-shadow: 0 6px 15px rgba(212, 175, 55, 0.3);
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

    <div id="tajuk"><p>Borang Tambah Calon</p></div>

    <form action="proses_calon.php" method="POST" enctype="multipart/form-data" style="margin-top: 10px;">
        
        <div class="form-group">
            <label for="id">ID Calon :</label>
            <div class="form-control-wrapper">
                <input type="text" id="id" name="id" placeholder="Masukkan ID calon..." required>
            </div>
        </div>

        <div class="form-group">
            <label for="nama">Nama Calon :</label>
            <div class="form-control-wrapper">
                <input type="text" id="nama" name="nama" placeholder="Masukkan nama penuh..." required>
            </div>
        </div>

        <div class="form-group">
            <label for="gmbr">Gambar :</label>
            <div class="form-control-wrapper">
                <input type="file" id="gmbr" name="gmbr" accept=".png, .jpg, .jpeg" required>
            </div>
        </div>

        <div class="form-group" style="margin-top: 20px;">
            <div style="width: 30%;"></div> <div class="form-control-wrapper">
                <input type="submit" class="btn-simpan" name="simpan" value="SIMPAN">
            </div>
        </div>

    </form>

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