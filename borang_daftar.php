<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>..:: voting4sfour ::..</title>
<style>
 /* Background Bergerak */
    body {
        margin: 0;
        padding: 0;
        background-image: url('gambar/back1.gif');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
        min-height: 100vh;
        display: flex;
        flex-direction: column; /* Ditambah untuk menyusun elemen secara menegak */
        justify-content: center;
        align-items: center;
        font-family: Arial, sans-serif;
        position: relative; /* Ditambah supaya butang 'back' boleh diposisikan merujuk kepada body */
    }

    /* Kotak Utama Berwarna Kelabu dengan Lutsinar */
    #mainbody {
        /* Ditukar kepada warna kelabu (RGB: 50, 50, 50) dengan 80% kelegapan */
        background-color: rgba(50, 50, 50, 0.8);  
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0px 0px 20px rgba(0,0,0,0.3);
        width: 350px;
        color: white; 
        box-sizing: border-box;
    }

    #tajuk {
        font-size: 30px;
        font-family: 'Tw Cen MT Condensed', sans-serif;
        font-weight: bold;
        text-align: center;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background-color: transparent;
    }

    input[type="text"], input[type="password"] {
        /* Menggunakan box-sizing supaya padding tidak merosakkan lebar kotak input */
        box-sizing: border-box; 
        width: 100%;
        padding: 10px;
        margin: 5px 0;
        border-radius: 5px;
        border: none;
    }

    input[type="submit"] {
        width: 100%;
        padding: 10px;
        background-color: #D4AF37;
        border: none;
        cursor: pointer;
        font-weight: bold;
        border-radius: 5px;
        margin-top: 5px;
    }

    /* Butang Back Alih ke Kiri Atas */
    .btn-back {
        position: absolute;
        top: 20px;
        left: 20px;
        background-color: rgba(0, 0, 0, 0.6); /* Latar belakang butang gelap lutsinar */
        padding: 10px 15px;
        border-radius: 5px;
        color: white;
        text-decoration: none;
        font-weight: bold;
        font-size: 14px;
        transition: background 0.3s;
    }

    .btn-back:hover {
        background-color: rgba(0, 0, 0, 0.8); /* Warna lebih gelap sikit bila di-hover */
    }

</style>
</head>

<body>
   
 <a href="index.php" class="kembali-link" style="position: absolute; top: 20px; left: 20px;">
    <img src="gambar/kembali.png" width="25" height="25" title="Kembali ke Laman Utama">
 </a>

 <div id="mainbody">
  <form action="proses_daftar.php" method="POST">

  <div id="tajuk">
    <img src="gambar/logo.png" width="140" height="auto" style="display:block; margin:0 auto 15px;">
    Daftar Akaun Baharu
  </div>

  <input type="text" name="no" placeholder="ID Murid" required>
  <input type="text" name="nama" placeholder="Nama Murid" required>
  <input type="password" name="pass" placeholder="Kata Laluan" pattern=".{5,8}" title="5-8 aksara sahaja" required>
  
  <input type="submit" name="btn" value="DAFTAR SEKARANG">

  </form>
 </div>
 
 <div style="margin-top: 25px; margin-bottom: 15px; text-align: center;">
    <label for="bgSelect" style="font-size: 14px; color: #fff; display: block; margin-bottom: 8px; text-shadow: 1px 1px 3px rgba(0,0,0,0.8);">Tukar Latar Belakang:</label>
    <select id="bgSelect" onchange="changeBackground(this.value)" style="padding: 6px 12px; border-radius: 5px; width: 180px; border: 1px solid #ccc; cursor: pointer;">
        <option value="gambar/back.gif">Tema castle (Asal)</option>
        <option value="gambar/back5.gif">Tema cloud</option>
        <option value="gambar/back3.gif">Tema night</option>
    </select>
 </div>   

 <?php include ("footer.php"); ?>

<script>
// Function to change the background image dynamically
function changeBackground(bgUrl) {
    if (bgUrl) {
        document.body.style.backgroundImage = "url('" + bgUrl + "')";
        // Save the actual selection to the user's browser storage
        localStorage.setItem('selectedBg', bgUrl);
    }
}

// Check if the user has a saved preference when the page loads
window.onload = function() {
    const savedBg = localStorage.getItem('selectedBg');
    const bgSelect = document.getElementById('bgSelect');

    if (savedBg) {
        // Apply the saved background
        document.body.style.backgroundImage = "url('" + savedBg + "')";
        
        // Update the dropdown menu selection to match
        if (bgSelect) {
            bgSelect.value = savedBg;
        }
    } else {
        // Fallback to your default if nothing is saved yet
        document.body.style.backgroundImage = "url('gambar/back.gif')";
    }
}
</script>
</body>
</html>