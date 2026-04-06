<?php/*
include("../conn.php");

/*
$_GET['page'] = 'viewstudent';
include 'compdashboard.php';
*/
/*
if (!isset($_SESSION['remail'])) {
    header("Location: compindex.php");
    exit;
}

if (!isset($_GET['stu_id'])) {
    die("Invalid request");
}

$stu_id = $_GET['stu_id'];

$sqlStudent = "SELECT * FROM student WHERE stu_id='$stu_id'";
$resStudent = mysqli_query($conn, $sqlStudent);
if (mysqli_num_rows($resStudent) == 0) {
    die("Student not found");
}

$student = mysqli_fetch_assoc($resStudent);
/*  echo $stu_id;   */
/*
// ================= RESUME =================
$sqlResume = "SELECT * FROM resume WHERE stu_id='$stu_id'";
$resResume = mysqli_query($conn, $sqlResume);
$resume = mysqli_fetch_assoc($resResume);

// ================= EDUCATION =================
$sqlEdu = "SELECT * FROM resume_education WHERE stu_id='$stu_id'";
$resEdu = mysqli_query($conn, $sqlEdu);

// ================= SKILLS =================
$sqlSkill = "SELECT * FROM resume_skills WHERE stu_id='$stu_id'";
$resSkill = mysqli_query($conn, $sqlSkill);

// ================= PROJECTS =================
$sqlProj = "SELECT * FROM resume_project WHERE stu_id='$stu_id'";
$resProj = mysqli_query($conn, $sqlProj);

// ================= EXPERIENCE =================
$sqlExp = "SELECT * FROM resume_experience WHERE stu_id='$stu_id'";
$resExp = mysqli_query($conn, $sqlExp);/*
?>



<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Stdent Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color:#f8f9fa;">
<div class="col-md-10" style="background-color:#fff; border-radius:10px; min-height:100%">


<!-- ================= PROFILE CARD ================= -->
<div class="card shadow p-4 mb-4">
  <div class="row align-items-center">

    <div class="col-md-3 text-center">
      <?php if (!empty($student['stu_picture'])): ?>
        <img src="data:image/jpeg;base64,<?= base64_encode($student['stu_picture']) ?>"
             class="rounded-circle border"
             style="width:170px;height:170px;object-fit:cover;">
      <?php else: ?>
        <img src="../assets/default.jpg"
             class="rounded-circle border"
             style="width:170px;height:170px;">
      <?php endif; ?>
    </div>

    <div class="col-md-9">
      <h3 class="fw-bold text-primary"><?= htmlspecialchars($student['stu_name']) ?></h3>
      <p class="text-muted"><?= $resume['r_bio'] ?? 'No bio available' ?></p>

      <p><strong>Email:</strong> <?= $student['stu_email'] ?></p>
      <p><strong>Mobile:</strong> <?= $student['stu_mobile'] ?></p>
      <p><strong>DOB:</strong> <?= $resume['r_dob'] ?? '-' ?></p>
    </div>

  </div>
</div>

<!-- ================= ACADEMIC ================= -->
<div class="card shadow p-4 mb-4">
<h4 class="fw-bold text-primary mb-3">Academic Records</h4>

<table class="table table-bordered align-middle">
<thead class="table-light">
<tr>
  <th>Institution</th>
  <th>Year</th>
  <th>CGPA / %</th>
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

<!-- ================= SKILLS ================= -->
<div class="card shadow p-4 mb-4">
<h4 class="fw-bold text-primary mb-3">Skills</h4>

<?php while($skill = mysqli_fetch_assoc($resSkill)): ?>
  <span class=""><?= $skill['sk_name'] ?></span>
<?php endwhile; ?>
</div>

<!-- ================= PROJECTS ================= -->
<div class="card shadow p-4 mb-4">
<h4 class="fw-bold text-primary mb-3">Projects</h4>

<?php while($p = mysqli_fetch_assoc($resProj)): ?>
  <div class="mb-3">
    <h6 class="fw-semibold"><?= $p['proj_name'] ?></h6>
    <p><strong>Technology:</strong> <?= $p['proj_tech'] ?></p>
    <p><?= $p['proj_desc'] ?></p>
  </div>
  <hr>
<?php endwhile; ?>
</div>

<!-- ================= EXPERIENCE ================= -->
<div class="card shadow p-4 mb-4">
<h4 class="fw-bold text-primary mb-3">Work Experience</h4>

<?php while($exp = mysqli_fetch_assoc($resExp)): ?>
  <div class="mb-3">
    <h6 class="fw-semibold"><?= $exp['exp_jobrole'] ?> — <?= $exp['exp_company'] ?></h6>
    <p><strong>Duration:</strong> <?= $exp['exp_startdate'] ?> to <?= $exp['exp_enddate'] ?></p>
    <p><?= $exp['exp_desc'] ?></p>
  </div>
  <hr>
<?php endwhile; ?>
</div>

<a href="compdashboard.php?page=compapplication" class="btn btn-secondary">
⬅ Back to Applications
</a>

</div>
</body>
</html>
