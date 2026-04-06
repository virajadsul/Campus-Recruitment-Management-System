<?php
/*
echo "Logged in email: " . $_SESSION['remail'];
exit;
*/
if (isset($_POST['delete_job'])) {

    $jp_id = $_POST['jp_id'];

    $email = $_SESSION["remail"];

    // Get company id
    $sql1 = "SELECT comp_id FROM company WHERE comp_email='$email'";
    $res1 = mysqli_query($conn, $sql1);
    $data = mysqli_fetch_assoc($res1);

    $cid = $data['comp_id'];

    // Delete only that job
    $del = "DELETE FROM job_posting WHERE jp_id='$jp_id' AND comp_id='$cid'";
    mysqli_query($conn, $del);
	
	$sql2 = "DELETE FROM notification WHERE jp_id='$jp_id'";
	$res2 = mysqli_query($conn,$sql2);
		if(!$res2){
			die(mysqli_error($conn));
		}
}

$email = $_SESSION["remail"];

$sql1 = "SELECT `comp_id` FROM `company` WHERE `comp_email`='".$email."'";
$res1 = mysqli_query($conn,$sql1); 
$data = mysqli_fetch_assoc($res1);

$cid = $data['comp_id'];

$sql = "SELECT * FROM job_posting WHERE comp_id = '$cid'";
$res = mysqli_query($conn, $sql);


/*
$email = $_SESSION["remail"];

$sql1 = "SELECT `comp_id` FROM `company` WHERE `comp_email`='".$email."'";
$res1 = mysqli_query($conn,$sql1); 
$data = mysqli_fetch_assoc($res1);

$cid = $data['comp_id'];

$sql = "SELECT * FROM job_posting WHERE comp_id = '$cid'";
$res = mysqli_query($conn, $sql);
*/

?>


<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Job Postings</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color:#f8f9fa;">
<div class="container-fluid p-4" style="background-color:#fff; border-radius:10px; min-height:100%">

<div class="container mt-4">

    <h3 class="fw-bold mb-4 text-primary">Your Posted Jobs</h3>

    <?php if(mysqli_num_rows($res) > 0): ?>
    
        <?php while($job = mysqli_fetch_assoc($res)): ?>

            <div class="card shadow-sm mb-4 p-4 border-0" style="border-radius: 12px;">

                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="fw-bold text-dark"><?= $job['jp_name'] ?> - <?= $job['comp_name'] ?></h4>
                    <span class="badge bg-success px-3 py-2"><?= $job['jb_type'] ?></span>
                </div>

                <p class="text-muted mb-2"><strong>Role:</strong> <?= $job['jp_role'] ?></p>

                <p class="mb-2"><strong>Location:</strong> <?= $job['jp_locations'] ?></p>
                <p class="mb-2"><strong>Skills Required:</strong> <?= $job['jp_requriments'] ?></p>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong>Salary:</strong> <?= $job['jp_salary'] ?>
                    </div>
                    <div class="col-md-4">
                        <strong>Experience Required:</strong> <?= $job['jp_expreq'] ?>
                    </div>
                    <div class="col-md-4">
                        <strong>Openings:</strong> <?= $job['jb_openings'] ?> <h2></h2><strong>FOR:</strong> <?= $job['jp_courses'] ?>
                    </div>
                </div>

                <p class="mb-2"><strong>Deadline:</strong> <?= $job['jp_deadline'] ?></p>

                <p><strong>Description:</strong><br><?= $job['jp_desc'] ?></p>

<div class="text-end mt-3">
    <form method="POST" onsubmit="return confirm('Are you sure you want to delete this job?');">
        <input type="hidden" name="jp_id" value="<?= $job['jp_id'] ?>">
        <button type="submit" name="delete_job" class="btn btn-danger px-4">
            Delete
        </button>
    </form>
</div>

            </div>

        <?php endwhile; ?>

    <?php else: ?>
        <div class="alert alert-info text-center">
            No job postings found.
        </div>
    <?php endif; ?>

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