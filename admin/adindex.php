<?php
 include("../conn.php");
?>

<html>
<head>
	<link rel="stylesheet" href="adstyle.css" />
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
	
<main style="background-color: #87CEEB; min-height: 100vh;" class="d-flex justify-content-center align-items-center">
  <section style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 0 10px rgba(0,0,0,0.2); width: 100%; max-width: 350px;">
    <h3 style="color: #FFA500; text-align: center; margin-bottom: 20px;"> ADMIN LOGIN</h3>
    <form action="adindex.php" method="POST" onsubmit="return validation()">
	<?php
			 if(isset($_POST["btnlogin"])){
				 $email = $_POST["ademail"];
				 $pass = $_POST["adpass"];
				 $sql0 ="select * from admin where a_email='".$email."' and a_password='".$pass."'";
				 $res0 = mysqli_query($conn,$sql0);
				 $num0 = mysqli_num_rows($res0);
				 if($num0 != 0){
					$_SESSION['ademail'] = $email;
					header("Location: addashboard.php");
				 }
				 else{
					echo '<p id="txterr" style="color:red;">Invalid Email or Password</p>';
				 }
				 
			 }
		?>
     <p id="txterr" style="color:red"> </p>
	 <input type="Email" name="ademail"  placeholder="Email" required
        style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 8px;">
      
      <input type="password" name="adpass" id="adpass" placeholder="Password" required
        style="width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 8px;">
		      
      <button type="submit" name="btnlogin"
        style="width: 100%; background-color: black; color: white; padding: 10px; border: none; border-radius: 8px; cursor: pointer;">
        LOGIN
      </button>
    </form>
	
	<div style="display: flex; justify-content: space-between; margin-top: 15px;">
      <a href="" style="color: #0A2647; text-decoration: none;">Forgot Password?</a>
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
            let pass = document.getElementById("adpass").value.trim();

      // ✅ Check password: at least 8 characters
      if (pass.length < 8) {
        var err = document.getElementById("txterr");
			err.textContent = "Password must be at least 8 characters long!";
        return false;
      }

		return true;
	}
  </script>
</body>
</html>
