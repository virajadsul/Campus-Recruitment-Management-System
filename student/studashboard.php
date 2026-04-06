<?php
include("../conn.php");
if(!isset($_SESSION['sapid'])){
	header("Location: stuindex.php");
	//die($_SESSION['sapid']);
}

$sap = $_SESSION['sapid'];
$sql = "SELECT stu_status FROM student WHERE stu_sapid='$sap'";
$res = mysqli_query($conn,$sql);
$data = mysqli_fetch_assoc($res);
$status = $data['stu_status'];
if ($status == 'Blocked'){
	header("Location: stuindex.php");
}
?>
<html>
<head>
	<link rel="stylesheet" href="stustyle.css" />
	<link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
      crossorigin="anonymous"
    />
</head>
<body>
	<nav class="navbar navbar-expand-lg fixed-top" style="background-color: #000000;" >
		<div class="container-fluid">
			<a class="navbar-brand " href="/placify.com/index.php">
				<img src="/placify.com/images/logo.jpg" alt="Placify Logo" width="60" height="50" class="me-2">
				PLACIFY
			</a>

    <button
      class="navbar-toggler"
      type="button"
      data-bs-toggle="offcanvas"
      data-bs-target="#offcanvasNavbar"
      aria-controls="offcanvasNavbar"
      aria-label="Toggle navigation"
    >
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar">
  <div class="offcanvas-header text-black border-bottom">
    <h5 class="offcanvas-title">PLACIFY</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
  </div>

  <div class="offcanvas-body d-flex flex-column flex-lg-row justify-content-lg-end align-items-center gap-2">
    <a class="btn btn-outline-success custom-btn " href="stulogout.php">Logout</a>
  </div>
</div>    
		</div>	
	</nav>
	<main style="background-color: #87CEEB; margin-top:76px; height: calc(100vh - 76px)" class="d-flex justify-content-center align-items-center">
 <div class="col-md-2" style="background-color: #ffffff ;overflborder: 2px solid #000000;ow-y:auto; height: 100% ">
 <?php 
  include "stumenu.php";
 ?>
 </div>
  <div class="col-md-10" style="background-color: #dddddd;overflow-y:auto;height: 100%">
 <?php 
 if(isset($_GET["page"])){
	 include $_GET["page"].".php";
	 
 }else{
	 include "stuprofile.php";
	 
 }
 ?>
 </div>
  </main>

  <!-- Bootstrap JS -->
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous">
  </script>

</body>
</html>