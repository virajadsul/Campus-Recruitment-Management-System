<?php
if(isset($_POST["save_company"])){
	header("Location: saveprofile.php");

}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Save all profile data into session
    foreach ($_POST as $key => $value) {
    if (is_array($value)) {
        $_SESSION[$key] = $value;   // Save arrays correctly
    } else {
        $_SESSION[$key] = $value;
    }
}
}
?>

<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Company Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color:#f8f9fa;">
<div class="container-fluid p-4" style="background-color:#fff; border-radius:10px; min-height:100%">
    <h3 class="text-center mb-4 fw-bold text-primary">Compnay Profile Details</h3>

    <form action="" method="POST" enctype="multipart/form-data" class="needs-validation" >

       <!-- ================= Company Information ================= -->
<div class="card shadow-sm p-4 mb-4">
    <h5 class="fw-bold mb-3">Company Information</h5>

    <div class="row g-3">

        <div class="col-md-6">
            <label class="form-label">Company Name</label>
            <input type="text" name="company_name" class="form-control" required
                   value="<?= $_SESSION['company_name'] ?? '' ?>">
        </div>

        <div class="col-md-6">
            <label class="form-label">Company Website</label>
            <input type="text" name="company_website" class="form-control" required
                   value="<?= $_SESSION['company_website'] ?? '' ?>">
        </div>

		<?php
		$email = $_SESSION["remail"];
		?>
        <div class="col-md-6">
            <label class="form-label">Company Email</label>
            <input type="email" name="company_email" class="form-control" required
                   value="<?= $email ?>" >
        </div>

        <div class="col-md-6">
            <label class="form-label">Company Phone</label>
            <input type="text" name="company_phone" class="form-control" maxlength="10" required
                   value="<?= $_SESSION['company_phone'] ?? '' ?>">
        </div>

        <div class="col-md-12">
            <label class="form-label">Company HR Name</label>
            <input type="text" name="company_hr_name" class="form-control" required
                   value="<?= $_SESSION['company_hr_name'] ?? '' ?>">
        </div>

        <div class="col-12">
            <label class="form-label">Company Description</label>
            <textarea name="company_desc" rows="4" class="form-control" required>
			<?= $_SESSION['company_desc'] ?? '' ?></textarea>
        </div>

    </div>
</div>

        <!-- ================= Save Button ================= -->
        <div class="text-center mt-3">
            <button type="submit" name="save_company" class="btn btn-primary px-4 py-2 rounded-3 shadow-sm">
                Save Company Profile
            </button>
        </div>

    </form>
</div>


</body>
</html>