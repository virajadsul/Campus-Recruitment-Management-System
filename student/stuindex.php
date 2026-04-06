<?php
 include("../conn.php");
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
		</div>	
	</nav>
	
<main style="background-color: #87CEEB; min-height: 100vh;" class="d-flex content justify-content-center align-items-center">
  <section style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 0 10px rgba(0,0,0,0.2); width: 100%; max-width: 350px;">
    <h3 style="color: #FFA500; text-align: center; margin-bottom: 20px;"> STUDENT LOGIN</h3>
    <form action="" method="post"onsubmit="return validation()">
	<?php
			$showModal = false;
			if(isset($_POST["btnlogin"])){
				$stusapid = $_POST["stusap"];
				$stupass = $_POST["stupass"];
				$sql0 ="select * from student where stu_sapid='".$stusapid."' and stu_pass='".$stupass."'";
				$res0 = mysqli_query($conn,$sql0);
				$data = mysqli_fetch_assoc($res0);
				if($data){
					if ($data['stu_status'] == 'Blocked') {
						$showModal = true;
					}
					else {
						// APPROVED
						$_SESSION['sapid'] = $data['stu_sapid'];
						header("Location: studashboard.php");
					}
				}
				else{
					echo '<p id="txterr" style="color:red;">Invalid login details</p>';
				}

				 /*if($num0 != 0){
					 $_SESSION['sapid'] = $stusapid;
					echo '<script> window.location.href="studashboard.php";</script>';
				 }
				 else{
					echo '<p id="txterr" style="color:red;">Invalid Email or Password</p>';
				 }*/
				 
			}
		?>
      <p id="txterr" style="color:red"> </p>
	  <input type="text" name="stusap" id="stusap" placeholder="SAP ID" required
        style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 8px;">
      
      <input type="password" name="stupass" id="stupass" placeholder="Password" required
        style="width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 8px;">
		      
      <button type="submit" name="btnlogin"
        style="width: 100%; background-color: black; color: white; padding: 10px; border: none; border-radius: 8px; cursor: pointer;">
        LOGIN
      </button>
    </form>
	
	<div style="display: flex; justify-content: space-between; margin-top: 15px;">
      <a href="" style="color: #0A2647; text-decoration: none;">Forgot Password?</a>
      <a href="stusignup.php" style="color: #0A2647; text-decoration: none;">New User? Sign Up</a>
    </div>
  </section>
</main>


	
	
 <!-- Bootstrap JS -->
    <script
		  src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
		  integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
		  crossorigin="anonymous">
	</script>
	
	<script>
  function adjustContentHeight() {
    const navbarHeight = document.querySelector('.navbar').offsetHeight;
    document.querySelector('.content').style.height = `calc(100vh - ${navbarHeight}px)`;
  }

  window.addEventListener('load', adjustContentHeight);
  window.addEventListener('resize', adjustContentHeight);
</script>

	
  <script>
    function validation() {
      let sap = document.getElementById("stusap").value.trim();
      let pass = document.getElementById("stupass").value.trim();

      // ✅ Check SAP ID: only digits and exactly 11 characters
      if (!/^\d{11}$/.test(sap)) {
        var err = document.getElementById("txterr");
			err.textContent = "SAP ID must be exactly 11 digits and contain only numbers!";
        return false;
      }

      // ✅ Check password: at least 8 characters
      if (pass.length < 8) {
        var err = document.getElementById("txterr");
			err.textContent = "Password must be at least 8 characters long!";
        return false;
      }

		return true;
	}
  </script>
  
  
 <?php if ($showModal): ?> 
	<div class="modal fade" id="pendingModal" tabindex="-1"> 
		<div class="modal-dialog modal-dialog-centered"> 
				<div class="modal-content shadow"> 
					<div class="modal-header bg-warning"> 
						<h5 class="modal-title fw-bold"> Account Blocked </h5> 
					</div> 
					<div class="modal-body text-center"> 
						<p class="fw-bold fs-6 mb-0"> Your Student Account was Blocked by the Admin due to some unappropriate activities noticeed by your Sapid.<br> For any queries visit the Admin Office or the placement committee. </p>
					</div> 
					<div class="modal-footer"> 
						<button type="button" class="btn btn-secondary" data-bs-dismiss="modal"> OK </button> 
					</div> 
				</div> 
		</div> 
	</div> 
	<script> 
	 const pendingModal = new bootstrap.Modal( document.getElementById('pendingModal') ); pendingModal.show(); 
	 </script> 
 <?php endif; ?>
</body>
</html>
