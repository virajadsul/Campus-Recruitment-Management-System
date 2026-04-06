<?php
$stusapid = $_SESSION['sapid'];

// ================= FETCH BASIC STUDENT DETAILS ===================
$sql = "SELECT * FROM student WHERE stu_sapid='$stusapid'";
$student = mysqli_fetch_assoc(mysqli_query($conn, $sql));

$student_id = $student['stu_id'];

$sql = "SELECT * FROM resume_skills WHERE stu_id='$student_id'";
$skill = mysqli_fetch_assoc(mysqli_query($conn, $sql));

$sql = "SELECT * FROM resume WHERE stu_id='$student_id'";
$resume = mysqli_fetch_assoc(mysqli_query($conn, $sql));

// ================= FETCH ACADEMIC DETAILS ===================
$resEdu = mysqli_query($conn, "SELECT * FROM resume_education WHERE stu_id='$student_id'");

// ================= FETCH PROJECTS ===================
$resProj = mysqli_query($conn, "SELECT * FROM resume_project WHERE stu_id='$student_id'");

// ================= FETCH EXPERIENCE ===================
$resExp = mysqli_query($conn, "SELECT * FROM resume_experience WHERE stu_id='$student_id'");

?>



<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color:#f8f9fa;">
<div class="container-fluid p-4" style="background-color:#fff; border-radius:10px; min-height:100%">
	<form action="" method="POST" enctype="multipart/form-data" class="needs-validation" >
		<div class="text-end">
          <a href="studashboard.php?page=stueditprofile" name="editbtn"  class="btn btn-primary px-4 rounded-3 shadow-sm mb-3">
            Edit profile
          </a>
        </div>
	</form>
	
	    <!-- ================= PROFILE CARD ================= -->
    <div class="card shadow p-4">
        <div class="row align-items-center">

            <div class="col-md-3 text-center">
                <?php if (!empty($student['stu_picture'])): ?>
                    <img src="data:image/jpeg;base64,<?= base64_encode($student['stu_picture']) ?>" 
                         class="img-fluid rounded-circle border" style="width:170px; height:170px; object-fit:cover;">
                <?php else: ?>
                    <img src="default.jpg" class="img-fluid rounded-circle border" style="width:170px; height:170px;">
                <?php endif; ?>
            </div>

            <div class="col-md-9">
                <h3 class="fw-bold"><?= $student['stu_name']?></h3>
                <p><?= $resume['r_bio'] ?></p>

                <p class="mb-1"><strong>Email:</strong> <?= $student['stu_email'] ?></p>
                <p class="mb-1"><strong>Mobile:</strong> <?= $student['stu_mobile'] ?></p>
                <p class="mb-1"><strong>DOB:</strong> <?= $resume['r_dob'] ?></p>
            </div>

        </div>
    </div>

    <br>
	
    <!-- ================= ACADEMIC DETAILS ================= -->
    <div class="card shadow p-4 mb-4">
        <h4 class="text-primary fw-bold mb-3">Academic Records</h4>

        <table class="table table-bordered">
            <thead class="table-light">
            <tr>
                <th>Institution</th>
                <th>Year</th>
                <th>CGPA / Percentage</th>
            </tr>
            </thead>
            <tbody>
            <?php while($edu = mysqli_fetch_assoc($resEdu)): ?>
                <tr>
                    <td><?= $edu['ed_institution'] ?></td>
                    <td><?= $edu['ed_year'] ?></td>
                    <td><?= $edu['ed_cgpa'] ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

		    <!-- ================= skills ================= -->
    <div class="card shadow p-4">
        <div class="row align-items-center">
        <h4 class="text-primary fw-bold mb-3">Skills</h4>

            <div class="col-md-9">
			   <p class="mb-1"><?= $skill['sk_name'] ?></p> 
            </div>

        </div>
    </div>
	
	<br>

    <!-- ================= PROJECTS ================= -->
    <div class="card shadow p-4 mb-4">
        <h4 class="text-primary fw-bold mb-3">Projects</h4>

        <?php while($p = mysqli_fetch_assoc($resProj)): ?>
            <div class="mb-3">
                <h5 class="fw-semibold"><?= $p['proj_name'] ?></h5>
                <p><?= $p['proj_tech'] ?></p>
                <p><?= $p['proj_desc'] ?></p>
            </div>
            <hr>
        <?php endwhile; ?>
    </div>

  <!-- ================= EXPERIENCE ================= -->
<div class="card shadow p-4 mb-4">
    <h4 class="text-primary fw-bold mb-3">Work Experience</h4>

    <?php if(mysqli_num_rows($resExp) == 0): ?>
        <h4>FRESHER</h4>

    <?php else: ?>
        <?php while($exp = mysqli_fetch_assoc($resExp)): ?>
            <?php if(empty($exp['exp_company'])): ?>
                <h4>FRESHER</h4>
                <?php break; ?>
            <?php endif; ?>

            <div class="mb-3">
                <h5 class="fw-semibold">
                    <?= $exp['exp_jobrole'] ?> at <?= $exp['exp_company'] ?>
                </h5>
                <p><strong>Duration: </strong>
                    <?= $exp['exp_startdate'] ?> - <?= $exp['exp_enddate'] ?>
                </p>
                <p><?= $exp['exp_desc'] ?></p>
            </div>
            <hr>
        <?php endwhile; ?>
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