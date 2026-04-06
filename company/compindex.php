<?php
 include("../conn.php");
?>

<html>
<head>
	<link rel="stylesheet" href="recstyle.css" />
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
    <h3 style="color: #FFA500; text-align: center; margin-bottom: 20px;"> COMPANY LOGIN</h3>
    <form action="compindex.php" method="POST" onsubmit="return validation()">
	<?php
			$showModal = false;
			$modalType = '';
			if(isset($_POST["btnlogin"])){

				 $email = $_POST["recemail"];
				 $pass = $_POST["recpass"];
				 $sql0 ="select * from company where comp_email='".$email."' and comp_pass='".$pass."'";
				 $res0 = mysqli_query($conn,$sql0);
				 $data = mysqli_fetch_assoc($res0);
				 if ($data) {

					if ($data['comp_status'] == 'Rejected'){
						$showModal = true;
						$modalType = 'rejected';
					} 
					else if ($data['comp_status'] == 'Pending'){
						$showModal = true;
						$modalType = 'pending';
					}
					else if ($data['comp_status'] == 'Blocked') {
						$showModal = true;
						$modalType = 'blocked';
					}
					else {
						// APPROVED
						$_SESSION['remail'] = $data['comp_email'];
						header("Location: compdashboard.php");
					}
				} else {
					echo '<p id="txterr" style="color:red;">Invalid Email or Password</p>';
				}
				 
			}
		?>

	

		
     <p id="txterr" style="color:red"> </p>
	 <input type="Email" name="recemail"  placeholder="Email" required
        style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 8px;">
      
      <input type="password" name="recpass" id="recpass" placeholder="Password" required
        style="width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 8px;">

      <button type="submit" name="btnlogin"
        style="width: 100%; background-color: black; color: white; padding: 10px; border: none; border-radius: 8px; cursor: pointer;">
        LOGIN
      </button>
    </form>
	
	<div style="display: flex; justify-content: space-between; margin-top: 15px;">
      <a href="" style="color: #0A2647; text-decoration: none;">Forgot Password?</a>
      <a href="compsignup.php" style="color: #0A2647; text-decoration: none;">New User? Sign Up</a>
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
		let pass = document.getElementById("recpass").value.trim();

		if (pass.length < 8) {
			var err = document.getElementById("txterr");
			err.textContent = "Password must be of 8 characters";
			return false;
		}

		return true;
    }
  </script>
  
  <?php if ($showModal): ?>

<?php
    if ($modalType === 'pending') {
        $title = "Account Under Review";
        $msg   = "Our team is reviewing your company profile. Please wait until it gets Approved<br>You will be notified once approved.";
        $headerClass = "bg-warning";
    }
    elseif ($modalType === 'blocked') {
        $title = "Account Blocked";
        $msg   = "Your company account has been blocked by the Admin.<br>Please contact support.";
        $headerClass = "bg-danger text-white";
    }
    elseif ($modalType === 'rejected') {
        $title = "Request Rejected";
        $msg   = "Your company registration request was rejected.<br>You may reapply with correct details.";
        $headerClass = "bg-secondary text-white";
    }
?>

<div class="modal fade" id="statusModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow">

      <div class="modal-header <?= $headerClass ?>">
        <h5 class="modal-title fw-bold">
          <?= $title ?>
        </h5>
      </div>

      <div class="modal-body text-center">
        <p class="fw-bold fs-6 mb-0">
          <?= $msg ?>
        </p>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
          OK
        </button>
      </div>

    </div>
  </div>
</div>

<script>
  const statusModal = new bootstrap.Modal(
    document.getElementById('statusModal')
  );
  statusModal.show();
</script>

<?php endif; ?>


</body>
</html>
