<html>

<head>

<style>

body {
    margin: 0;
    font-family: Arial, sans-serif;
}

#menuTepi {
  width: 200px;
  background: #333;
  color: white;
  padding-top: 20px;
  float: left;
}

#menuTepi a {
  display: block;
  padding: 10px;
  color: white;
  text-decoration: none;
}

#menuTepi a:hover {
  background: #555;
  font-weight: bold;
}

</style>

</head>

<body>

<div id="menuTepi">

<?php

if (isset($_SESSION['peranan']) && $_SESSION['peranan'] == "admin") {

    //Menu untuk admin
    echo '<a href="utama.php">Utama</a>';
    echo '<a href="calon.php">Calon</a>';
    echo '<a href="pengundi.php">Pengundi</a>';
    echo '<a href="keputusan.php">Keputusan</a>';
    echo '<a href="logout.php">Log Keluar</a>';

} else {

    //Menu untuk pengundi
    echo '<a href="utama.php">Utama</a>';
    echo '<a href="borang_undian.php">Undi</a>';
    echo '<a href="keputusan.php">Keputusan</a>';
    echo '<a href="logout.php">Log Keluar</a>';

}

?>

</div>

</body>

</html>