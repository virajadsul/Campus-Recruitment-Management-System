<?php
/*
echo "Logged in sapid: " . $_SESSION['sapid'];
exit;
*/


$studentsap = $_SESSION['sapid'];
    $sql2 = "SELECT stu_id FROM student WHERE stu_sapid='$studentsap'";
    $res2 = mysqli_query($conn, $sql2);
    $data = mysqli_fetch_assoc($res2);

    $sid = $data['stu_id'];


if (isset($_POST['apply'])){
	$jpid = $_POST['jp_id'];
	$status = "Applied";
	
	$sqlCheck = "SELECT * FROM application WHERE jp_id='$jpid' AND stu_id='$sid'";
	$resCheck = mysqli_query($conn, $sqlCheck);
	
	if(mysqli_num_rows($resCheck) == 0){
		$sql1 = "INSERT INTO application (jp_id, stu_id, app_status, app_date) VALUES ('$jpid', '$sid', '$status', NOW())";
		$res1 = mysqli_query($conn,$sql1);
	}
}

if (isset($_POST['cancel'])){
		$jpid = $_POST['jp_id'];
		
		$sqlcancel = "DELETE FROM application WHERE jp_id='$jpid' AND stu_id='$sid'";
		$res = mysqli_query($conn,$sqlcancel);
	
}



$sql1 = "SELECT * FROM `job_posting`";
$res = mysqli_query($conn, $sql1);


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

    <h3 class="fw-bold mb-2 text-primary">Posted Jobs</h3>
<div class="row mb-3 ">
  <div class="col-md-12 ">
    <input 
      type="text" 
      id="companySearch"
	  class="form-control border border-secondary border-2"
      placeholder="Search companies......"
    >
  </div>
</div>

    <?php if(mysqli_num_rows($res) > 0): ?>
    	
        <?php while($job = mysqli_fetch_assoc($res)): ?>

				<?php 
					$jpid = $job['jp_id'];
							$sql4 = "SELECT app_status FROM application WHERE stu_id='$sid' AND jp_id='$jpid'";
							$res4 = mysqli_query($conn,$sql4);
							$data1 = mysqli_fetch_assoc($res4);
							$checkstatus = $data1['app_status'];
				?>



            <div class="card shadow-sm mb-4 p-4 company-row" style="border-radius: 12px;">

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
					<?php if(mysqli_num_rows($res4) > 0):   ?>
						
						<?php 
							?>
						
							<?php if($checkstatus == 'Applied'):?>
								<!-- Applied -->
								<button class="btn btn-secondary px-4" disabled>
									Applied
								</button>
								<!-- Cancel Application -->
								<form method="POST" class="d-inline">
									<input type="hidden" name="jp_id" value="<?= $job['jp_id'] ?>">
									<button type="submit" name="cancel" class="btn btn-danger px-4">
										Cancel Application
									</button>
								</form>
							<?php elseif($checkstatus == 'Interview Scheduled'):?>
								<button class="btn btn-secondary px-4" disabled>
									Interview Scheduled
								</button>		
							<?php elseif($checkstatus == 'REJECTED'):?>
								<button class="btn btn-danger px-4" disabled>
									Rejected
								</button>
							<?php else: ?>

								<button class="btn btn-secondary px-4" disabled>
									<?= htmlspecialchars($checkstatus) ?>
								</button>
							<?php endif; ?>
							
					<?php else: ?>	
						<!-- Apply -->
						<form method="POST" class="d-inline">
							<input type="hidden" name="jp_id" value="<?= $job['jp_id'] ?>">
							<button type="submit" name="apply" class="btn btn-success px-4">
								Apply
							</button>
						</form>
					<?php endif; ?>

				</div>

            </div>

        <?php endwhile; ?>

    <?php else: ?>
        <div class="alert alert-info text-center">
            No jobs found.
        </div>
    <?php endif; ?>

</div>



</div>

<script>
document.getElementById('companySearch').addEventListener('keyup', function () {
    const searchValue = this.value.toLowerCase();
    const rows = document.querySelectorAll('.company-row');

    rows.forEach(row => {
        const rowText = row.textContent.toLowerCase();

        if (rowText.includes(searchValue)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});
</script>

  <!-- Bootstrap JS -->
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous">
  </script>
</body>
</html>