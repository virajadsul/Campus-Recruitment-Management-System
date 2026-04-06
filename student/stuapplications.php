<?php
	/*$studentsap = $_SESSION['sapid'];
	$sql1 = "SELECT stu_id FROM student WHERE stu_sapid='$studentsap'";
	$res1 = mysqli_query($conn, $sql1);
	$data1 = mysqli_fetch_assoc($res1);
	$sid = $data1['stu_id'];
	
	$sql2 = "SELECT * FROM application WHERE stu_id='$sid'";
	$res2 = mysqli_query($conn,$sql2);
	if(!$res2){
		die("Update Failed: " . mysqli_error($conn));
	}
	*/
	$studentsap = $_SESSION['sapid'];

	$sql1 = "
	SELECT 
		application.app_id,
		application.app_status,
		job_posting.*
	FROM student
	JOIN application ON student.stu_id = application.stu_id
	JOIN job_posting ON application.jp_id = job_posting.jp_id
	WHERE student.stu_sapid = '$studentsap'
	";

	$res1 = mysqli_query($conn, $sql1);

	if (!$res1) {
		die("Query Failed: " . mysqli_error($conn));
	}

	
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
		<h3 class="fw-bold mb-4 text-primary">Your Applied Jobs</h3>
		<?php if (mysqli_num_rows($res1) > 0): ?>
    <?php while ($row = mysqli_fetch_assoc($res1)): ?>
        <div class="card shadow-sm mb-4 p-4 " style="border-radius: 12px;">

                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="fw-bold text-dark"><?= $row['jp_name'] ?> - <?= $row['comp_name'] ?></h4>
                    <span class="badge bg-success px-3 py-2"><?= $row['jb_type'] ?></span>
                </div>

                <p class="text-muted mb-2"><strong>Role:</strong> <?= $row['jp_role'] ?></p>

                <p class="mb-2"><strong>Location:</strong> <?= $row['jp_locations'] ?></p>
                <p class="mb-2"><strong>Skills Required:</strong> <?= $row['jp_requriments'] ?></p>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong>Salary:</strong> <?= $row['jp_salary'] ?>
                    </div>
                    <div class="col-md-4">
                        <strong>Experience Required:</strong> <?= $row['jp_expreq'] ?>
                    </div>
                    <div class="col-md-4">
                        <strong>Openings:</strong> <?= $row['jb_openings'] ?> <h2></h2><strong>FOR:</strong> <?= $row['jp_courses'] ?>
                    </div>
                </div>

                <p class="mb-2"><strong>Deadline:</strong> <?= $row['jp_deadline'] ?></p>

                <p><strong>Description:</strong><br><?= $row['jp_desc'] ?></p>
				
				<div class="text-end mt-3">
					<?php if($row['app_status'] == 'Applied'):?>
					<button type="submit" name="apply" class="btn btn-success px-4">
					Applied
					</button>
					<?php elseif($row['app_status'] == 'Interview Scheduled'):?>
					<button type="submit" name="apply" class="btn btn-secondary px-4">
					Interview Scheduled
					</button>
					<?php elseif($row['app_status'] == 'REJECTED'):?>
					<button type="submit" name="apply" class="btn btn-danger px-4">
					Rejected
					</button>
					<?php else: ?>
					<button class="btn btn-secondary px-4" disabled>
						<?= htmlspecialchars($row['app_status']) ?>
					</button>
					<?php endif; ?>
				</div>

            </div>

    <?php endwhile; ?>
<?php else: ?>
    <p>No applications found.</p>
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