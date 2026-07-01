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

/* Paparan Gambar Calon */
.profile-preview {
    text-align: center;
    margin-bottom: 20px;
}

.profile-preview img {
    border-radius: 12px;
    object-fit: cover;
    box-shadow: 0 4px 15px rgba(0,0,0,0.4);
    border: 2px solid rgba(255, 255, 255, 0.2);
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

.static-text {
    font-size: 14px;
    font-weight: 600;
    color: #ffffff;
    padding: 6px 0;
}

/* Form inputs & controls */
input[type="text"] {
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

/* Container untuk gandingan butang tindakan */
.btn-container {
    display: flex;
    gap: 10px;
    width: 100%;
}

/* Modern Action Buttons */
.btn-kembali {
    background-color: rgba(255, 255, 255, 0.1);
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.2);
    padding: 10px 16px;
    font-size: 13px;
    font-weight: 600;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.2s ease;
    width: 50%;
}

.btn-kembali:hover {
    background-color: rgba(255, 255, 255, 0.2);
}

.btn-edit {
    background-color: #D4AF37; /* Butang Warna Emas */
    color: #000000;
    border: none;
    padding: 10px 16px;
    font-size: 13px;
    font-weight: bold;
    border-radius: 6px;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(212, 175, 55, 0.2);
    transition: all 0.2s ease;
    width: 50%;
}

.btn-edit:hover {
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

<?php
$id = $_GET['id'];

/* Jika user klik butang KEMASKINI, update rekod dalam jadual */
if (isset($_POST['edit'])) {
    $query = "UPDATE calon 
              SET nama_calon = '".mysqli_real_escape_string($conn, $_POST["nm"])."'
              WHERE id_calon = '".mysqli_real_escape_string($conn, $id)."'";

    if (mysqli_query($conn, $query)) {
        echo '<script>alert("Berjaya Kemaskini Calon!");
        window.location.href="calon.php";
        </script>';
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

$sql = "SELECT * FROM calon WHERE id_calon = '".mysqli_real_escape_string($conn, $id)."'";
$result = mysqli_query($conn, $sql) or die(mysqli_error($conn));
$row = mysqli_fetch_array($result);

$gmbr = "gambar/".$row['gambar'];
?>

<div id="mainbody">
    <div id="tajuk"><p>Kemaskini Maklumat Calon</p></div>

    <div class="profile-preview">
        <img src="<?php echo $gmbr;?>" width="120" height="120" alt="Gambar Calon">
    </div>

    <form action="edit.php?id=<?php echo urlencode($id); ?>" method="POST">
        
        <div class="form-group">
            <label>ID Calon :</label>
            <div class="form-control-wrapper">
                <div class="static-text"><?php echo htmlspecialchars($row['id_calon']); ?></div>
            </div>
        </div>

        <div class="form-group">
            <label for="nm">Nama Calon :</label>
            <div class="form-control-wrapper">
                <input type="text" id="nm" name="nm" value="<?php echo htmlspecialchars($row['nama_calon']);?>" required>
            </div>
        </div>

        <div class="form-group" style="margin-top: 22px;">
            <div style="width: 30%;"></div> <div class="form-control-wrapper">
                <div class="btn-container">
                    <input type="button" class="btn-kembali" value="KEMBALI" onClick="javascript:history.go(-1)">
                    <input type="submit" class="btn-edit" name="edit" value="KEMASKINI">
                </div>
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