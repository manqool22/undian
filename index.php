<html>
<head>
<title>PAPARAN UTAMA</title>
<style>
    /* Background Bergerak */
    body {
        margin: 0;
        padding: 0;
        background-image: url('gambar/back.gif');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
        min-height: 100vh;
        display: flex;
        flex-direction: column; /* Allows vertical stacking */
        justify-content: center;
        align-items: center;
        font-family: Arial, sans-serif;
    }

    /* Kotak Utama Berwarna Biru dengan Lutsinar (Made Smaller) */
    #mainbody {
        /* Warna #2f4170 dalam format RGB (47, 65, 112) dengan 85% kelegapan */
        background-color: rgba(47, 65, 112, 0.85); 
        padding: 20px 25px; /* Reduced padding from 30px */
        border-radius: 15px;
        box-shadow: 0px 0px 20px rgba(0,0,0,0.3);
        width: 300px; /* Reduced width from 350px */
        color: white; 
    }

    #tajuk {
        font-size: 26px; /* Slightly smaller text for better proportion */
        font-family: 'Tw Cen MT Condensed', sans-serif;
        font-weight: bold;
        text-align: center;
        margin-bottom: 15px; /* Reduced margin */
    }

    #tajuk p {
        margin: 5px 0 0 0;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background-color: transparent;
    }

    input[type="text"], input[type="password"] {
        width: 100%;
        padding: 9px; /* Slightly smaller input padding */
        margin: 4px 0;
        border-radius: 5px;
        border: none;
        box-sizing: border-box; /* Ensures padding doesn't break layout width */
    }

    input[type="submit"] {
        width: 100%;
        padding: 9px;
        background-color: #D4AF37;
        border: none;
        cursor: pointer;
        font-weight: bold;
        border-radius: 5px;
        margin-top: 5px;
    }

    a {
        color: white;
        text-decoration: none;
    }
</style>
</head>
<body>

<div id="mainbody">
    <form action="proses_login.php" method="POST">
        <div style="text-align: right;">
            <a href="borang_loginAdmin.php">
                <img src="gambar/admin.png" width="25" height="25" title="Log Masuk Admin">
            </a>
        </div>

        <div id="tajuk">
            <img src="gambar/logo.png" width="120"> <p>Log Masuk Murid</p>
        </div>

        <table>
            <tr>
                <td><input type="text" name="id_murid" placeholder="ID Murid" required></td>
            </tr>
            <tr>
                <td><input type="password" name="passP" placeholder="Kata Laluan" pattern=".{5,8}" title="5-8 aksara sahaja" required></td>
            </tr>
            <tr>
                <td><input type="submit" name="btnLog2" value="Log Masuk"></td>
            </tr>
            <tr>
                <td style="text-align: center; padding-top: 12px;">
                    <a href="borang_daftar.php" style="font-size: 14px;">Daftar Akaun Baharu</a>
                </td>
            </tr>
        </table>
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