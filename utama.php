<?php
session_start();
include("db_conn.php"); // Sambung ke database
include("header.php");
include("nav.php");

// Semak murid login
if(!isset($_SESSION['id_murid']) && !isset($_SESSION['admin'])){
    header("Location: index.php");
    exit();
}

$id_murid = $_SESSION['id_murid'];
$nama = $_SESSION['nama'];

// Semak jika murid sudah mengundi
$cekUndi = "SELECT * FROM undi WHERE id_murid='$id_murid'";
$resultUndi = mysqli_query($conn, $cekUndi);
$telahUndi = mysqli_num_rows($resultUndi) > 0;

// Dapatkan senarai calon
$sqlCalon = "SELECT * FROM calon";
$resultCalon = mysqli_query($conn, $sqlCalon);
?>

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
        font-family: Arial, sans-serif;
    }

    /* Target voting box - Menggunakan tona warna biru lutsinar asal dari index.php */
    #modern-voting-card {
        font-family: 'Inter', sans-serif;
        width: 100%;
        max-width: 600px;
        background-color: rgba(47, 65, 112, 0.85); /* Warna #2f4170 dengan 85% kelegapan */
        padding: 40px 35px;
        border-radius: 15px;
        box-shadow: 0px 0px 20px rgba(0,0,0,0.3);
        border: 1px solid rgba(255, 255, 255, 0.1);
        /* Kedudukan tengah sempurna */
        margin: 60px auto; 
        color: white;
    }

    .card-header-flex {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .card-header-flex h2 {
        font-size: 1.6rem;
        color: white;
        font-weight: 700;
        text-align: left;
        margin: 0 0 6px 0;
    }

    .student-id-text {
        font-size: 0.95rem;
        color: #cbd5e1; /* Warna teks pudar sedikit untuk hierarki */
        margin: 0;
    }

    .logout-link-modern {
        color: #f87171 !important; /* Merah cerah supaya kontra dengan latar belakang biru */
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 600;
        padding: 8px 14px;
        border-radius: 8px;
        transition: background 0.2s ease;
    }

    .logout-link-modern:hover {
        background-color: rgba(239, 68, 68, 0.15);
    }

    .card-divider {
        border: 0;
        height: 1px;
        background-color: rgba(255, 255, 255, 0.2); /* Garis pembahagi minimalis */
        margin: 25px 0;
    }

    .status-text {
        color: #f1f5f9;
        font-size: 1.05rem;
        margin-bottom: 25px;
        text-align: center;
    }

    .success-alert {
        color: #34d399;
        background-color: rgba(16, 185, 129, 0.15);
        padding: 15px;
        border-radius: 8px;
        font-weight: 600;
        text-align: center;
        border: 1px solid rgba(16, 185, 129, 0.3);
        margin: 0;
    }

    /* Modern Gold / Yellow Button - Sedondon dengan butang Log Masuk */
    .btn-undi-modern {
        display: inline-block;
        padding: 14px 40px;
        font-weight: 700;
        cursor: pointer;
        background-color: #D4AF37;
        border: none;
        border-radius: 6px;
        color: #000;
        font-size: 16px;
        box-shadow: 0 4px 12px rgba(212, 175, 55, 0.2);
        transition: all 0.2s ease;
    }

    .btn-undi-modern:hover {
        background-color: #bfa030;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(212, 175, 55, 0.4);
    }

    .btn-undi-modern:active {
        transform: translateY(0);
    }
</style>

<div id="modern-voting-card">

    <div class="card-header-flex">
        <div>
            <h2>Selamat Datang, <?php echo htmlspecialchars($nama); ?></h2>
            <p class="student-id-text">ID Murid: <?php echo htmlspecialchars($id_murid); ?></p>
        </div>
        <a href="logout.php" class="logout-link-modern">Log Keluar</a>
    </div>
    
    <hr class="card-divider">

    <?php if($telahUndi): ?>
        <p class="success-alert">Anda telah mengundi. Terima kasih!</p>
    <?php else: ?>
        <div style="text-align: center;">
            <p class="status-text">Anda belum mengundi. Sila klik butang di bawah untuk mengundi.</p>
            <button class="btn-undi-modern" onclick="window.location.href='borang_undian.php'">
                Undi Sekarang
            </button>
        </div>
    <?php endif; ?>

</div>

<div style="margin-top: 40px; margin-bottom: 20px; text-align: center;">
    <label for="bgSelect" style="font-size: 14px; color: #fff; display: block; margin-bottom: 8px; text-shadow: 1px 1px 3px rgba(0,0,0,0.8);">Tukar Latar Belakang:</label>
    <select id="bgSelect" onchange="changeBackground(this.value)" style="padding: 6px 12px; border-radius: 5px; width: 180px; border: 1px solid #ccc; cursor: pointer;">
        <option value="gambar/back.gif">Tema castle (Asal)</option>
        <option value="gambar/back5.gif">Tema cloud</option>
        <option value="gambar/back3.gif">Tema night</option>
    </select>
</div>   

<script>
// Mengawal pertukaran gambar latar belakang dinamik
function changeBackground(bgUrl) {
    if (bgUrl) {
        document.body.style.backgroundImage = "url('" + bgUrl + "')";
        localStorage.setItem('selectedBg', bgUrl);
    }
}

// Mengekalkan tema pilihan pengguna dari local storage semasa sesi dimuatkan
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