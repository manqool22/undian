<?php
 //Panggil file session
 include ("session.php");
 ?>
 <html>
 <title>e_undis4</title>
 <style>
 body {
   margin: 0;
 }
 #navbar {
	display: flex;
	justify-content: space-between;
	align-items: center;
	padding: 10px 20px;
	background-color: #085c9c;
	font-weight: bold;
	color: white;
 }
 #logo {
    font-style: italic;
    font-family: 'Lucida Handwriting', cursive;
	font-size: 20px;
 }
 #nama {
    font-family: Trebuchet MS;
	font-size: 14px;
 }
 </style>
 </head>
 <body> 
 <div id="navbar">
   <div id="logo">e_undis4</div>
 <div id="nama">Hi, <?php echo $_SESSION['nama']; ?></div>
 </div>
 </body>
 </html>