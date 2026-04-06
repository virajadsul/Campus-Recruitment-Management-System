<?php
 include("../conn.php");
?>


<!DOCTYPE html>
<html lang="en">
<head>

  <!-- External CSS -->
  <link rel="stylesheet" href="stustyle.css" />

  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
    crossorigin="anonymous"
  />
</head>

<body style="background-color: #87CEEB; margin: 0; height: 100vh; overflow: hidden;">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg fixed-top" style="background-color: #000000;">
    <div class="container-fluid">
      <a class="navbar-brand text-white d-flex align-items-center" href="/placify.com/index.php">
        <img src="/placify.com/images/logo.jpg" alt="Placify Logo" width="60" height="50" class="me-2">
        <span>PLACIFY</span>
      </a>
    </div>
  </nav>

  <!-- Main Content -->
  <main class="d-flex justify-content-center align-items-center"
        style="height: calc(100vh - 70px); margin-top: 70px;">
    
    <!-- Floating Box -->
    <section style="
      background: white;
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
      width: 90%;
      max-width: 500px;
      height: 55vh;
      overflow-y: auto;">
      
      <h3 style="color: #FFA500; text-align: center; margin-bottom: 20px;">
        STUDENT REGISTRATION
      </h3>

      <form action="" method="post" style="width: 100%;" onsubmit="return validation();" autocomplete="off">
		<?php
			 if(isset($_POST["btnsignup"])){
				 $stusapid = $_POST["stusap"];
				 $stumobile = $_POST["stumobile"];
				 $stupass = $_POST["stupass"];
				 $sql0 ="select * from student where stu_sapid='".$stusapid."'";
				 $res0 = mysqli_query($conn,$sql0);
				 $num0 = mysqli_num_rows($res0);
				 if($num0 != 0){
					echo '<p id="txterr" style="color:red">Sap ID already exsits</P>';
				 }
				 else{
					$sql1 = "insert into student(stu_sapid,stu_mobile,stu_pass) values('".$stusapid."','".$stumobile."','".$stupass."')";
					$res1 = mysqli_query($conn,$sql1) or die(mysqli_error($conn));
					$_SESSION['sapid'] = $stusapid;
					header("Location: studashboard.php");
				 }
				 
			 }
		?>
		<p id="txterr" style="color:red"></P>
        <input type="text" name="stusap" id="stusap" placeholder="SAP ID" required
          style="width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 8px;">

        <input type="text" name="stumobile" id="stumobile" placeholder="Mobile Number" required
          style="width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 8px;">

        <input type="Password" name="stupass" id="stupass" placeholder="Password" required
          style="width: 100%; padding: 8px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 8px;">

        <input type="Password" name="stupass1" id="stupass1" placeholder="Confirm Password" required
          style="width: 100%; padding: 8px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 8px;">
		  
        <button type="submit" name="btnsignup"
          style="width: 100%; background-color: black; color: white; padding: 8px; border: none; border-radius: 8px; cursor: pointer;">
          SIGN UP
        </button>
      </form>
    </section>
  </main>

  <!-- Bootstrap JS -->
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous">
  </script>

  <!-- Validation Script -->
 <script>
  function validation() {
    const sap = document.getElementById("stusap").value;
    const sapRegex = /^[0-9]{11}$/;
	const pass = document.getElementById("stupass").value;
	const pass1 = document.getElementById("stupass1").value;
    if (!sapRegex.test(sap)) {
     var err = document.getElementById("txterr");
	 err.textContent = "SAP ID must be exactly 11 digits and contain only numbers!";
     return false;
    }

    const mobile = document.getElementById("stumobile").value;

    // Check if mobile contains only numbers
    if (!/^[0-9]*$/.test(mobile)) {
	  var err = document.getElementById("txterr");
	  err.textContent = "Please enter numbers only in Mobile Number.";      
	  return false;
    }

    // Check if mobile has exactly 10 digits
    if (mobile.length !== 10) {
      var err = document.getElementById("txterr");
	  err.textContent = "Mobile Number must be exactly 10 digits.";      
	  return false;
    }
	if (pass.length < 8) {
        var err = document.getElementById("txterr");
			err.textContent = "Password must be at least 8 characters long!";
        return false;
      }
    if(pass != pass1){
	  var err = document.getElementById("txterr");
   	  err.textContent = "Password does not match!";
	  return false;
		}
	return true;
  }

</script>


</body>
</html>
