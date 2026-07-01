<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <title>voting4sfour</title>
  <style>
    /* Background Bergerak */
    body {
        margin: 0;
        padding: 0;
        background-image: url('gambar/back2.gif');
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
        position: relative;
    }

    /* Kotak Utama - Dikecilkan sedikit (Lebar: 310px, Padding: 25px) */
    #mainbody {
        background-color: rgba(35, 20, 60, 0.8);  
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0px 0px 20px rgba(0,0,0,0.4);
        width: 330px; /* Ditukar dari 350px ke 310px */
        color: white; 
        box-sizing: border-box; /* Memastikan padding tidak membesarkan kotak */
    }

    /* Gaya Baharu untuk Mengecilkan Logo */
    #mainbody img {
        display: block;
        margin: 0 auto 15px auto; /* Letak di tengah & jarak bawah 15px */
        max-width: 100px; /* Mengecilkan lebar logo (asalnya sekitar 100px-110px) */
        height: auto; /* Mengekalkan ratio logo supaya tidak penyek */
    }

    /* Tajuk - Dikecilkan sedikit supaya sepadan dengan kotak */
    #tajuk {
        font-size: 26px; /* Ditukar dari 30px ke 26px */
        font-family: 'Tw Cen MT Condensed', sans-serif;
        font-weight: bold;
        text-align: center;
        margin-bottom: 15px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background-color: transparent;
    }

    input[type="text"], input[type="password"] {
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
    }

    /* Butang Back Alih ke Kiri Atas */
    .btn-back {
        position: absolute;
        top: 20px;
        left: 20px;
        background-color: rgba(0, 0, 0, 0.6);
        padding: 10px 15px;
        border-radius: 5px;
        color: white;
        text-decoration: none;
        font-weight: bold;
        font-size: 14px;
        transition: background 0.3s;
    }

    .btn-back:hover {
        background-color: rgba(0, 0, 0, 0.8);
    }
  </style>
</head>
<body>

  <div class="kembali-container" style="position: absolute; top: 20px; left: 20px;">
    <a href="index.php">
      <img src="gambar/kembali.png" width="28" height="28" title="Kembali" style="margin: 0;">
    </a>
  </div>

  <div id="mainbody">
    <form action="proses_login.php" method="POST">

      <div id="tajuk">
        <img src="gambar/logo.png" alt="Logo">
        <p>Log Masuk Admin</p>
      </div>

      <div class="form-group">
        <input type="text" name="logid" placeholder="Login ID" required>
        
        <input type="password" name="passA" placeholder="Kata Laluan" required>
        
        <input type="submit" name="btnLog1" value="Log Masuk">
      </div>

    </form>
  </div>

  <div style="margin-top: 25px; margin-bottom: 15px; text-align: center;">
    <label for="bgSelect" style="font-size: 14px; color: #fff; display: block; margin-bottom:
	8px; text-shadow: 1px 1px 3px rgba(0,0,0,0.8);">Tukar Latar Belakang:</label>
    <select id="bgSelect" onchange="changeBackground(this.value)" style="padding: 6px 12px; 
	border-radius: 5px; width: 180px; border: 1px solid #ccc; cursor: pointer;">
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