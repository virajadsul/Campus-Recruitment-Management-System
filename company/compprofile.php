<?php
$email = $_SESSION["remail"];

$sql1 = "SELECT * FROM company WHERE comp_email='$email'";
$comp = mysqli_fetch_assoc(mysqli_query($conn, $sql1));



?>

<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Company Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color:#f8f9fa;">
<div class="container-fluid p-4" style="background-color:#fff; border-radius:10px; min-height:100%">
	<form action="" method="POST" enctype="multipart/form-data" class="needs-validation" >
		<div class="text-end">
          <a href="compdashboard.php?page=compeditprofile" name="editbtn"  class="btn btn-primary px-4 rounded-3 shadow-sm mb-3">
            Edit profile
          </a>
        </div>
	</form>
	
	<!-- Company Profile Card -->
<div class="card shadow p-4 rounded-2 ">

    <div class="d-flex justify-content-between align-items-center ">
        <h4 class="fw-bold text-primary">Company Profile</h4>
    </div>

    <hr>

    <!-- FIRST ROW -->
    <div class="row mb-2">
        <div class="col-md-6 mb-3">
            <h6 class="fw-bold text-secondary mb-1">
                <i class="bi bi-building fs-5 me-2 text-primary"></i> Company Name
            </h6>
            <p class="fs-6"><?= $comp['comp_name'] ?></p>
        </div>

        <div class="col-md-6 mb-3">
            <h6 class="fw-bold text-secondary mb-1">
                <i class="bi bi-link-45deg fs-5 me-2 text-primary"></i> Company Website
            </h6>
            <p class="fs-6">
                <a href="<?= $comp['comp_website'] ?>" target="_blank">
                    <?= $comp['comp_website'] ?>
                </a>
            </p>
        </div>
    </div>

    <!-- SECOND ROW -->
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <h6 class="fw-bold text-secondary mb-1">
                <i class="bi bi-envelope fs-5 me-2 text-primary"></i> Company Email
            </h6>
            <p class="fs-6"><?= $comp['comp_email'] ?></p>
        </div>

        <div class="col-md-6 mb-3">
            <h6 class="fw-bold text-secondary mb-1">
                <i class="bi bi-telephone fs-5 me-2 text-primary"></i> Company Phone
            </h6>
            <p class="fs-6"><?= $comp['comp_phone'] ?></p>
        </div>
    </div>

    <!-- THIRD ROW -->
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <h6 class="fw-bold text-secondary mb-1">
                <i class="bi bi-person-badge fs-5 me-2 text-primary"></i> HR Name
            </h6>
            <p class="fs-6"><?= $comp['comp_hrname'] ?></p>
        </div>
    </div>

    <!-- DESCRIPTION -->
    <div class="mb-3">
        <h6 class="fw-bold text-secondary mb-1">
            <i class="bi bi-file-text fs-5 me-2 text-primary"></i> Company Description
        </h6>
        <div class="bg-light p-3 rounded-3 border" style="white-space: pre-line;">
            <?= $comp['comp_desc'] ?>
        </div>
    </div>

</div>




</div>

  <!-- Bootstrap JS -->
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous">
  </script>
</body>
</html>