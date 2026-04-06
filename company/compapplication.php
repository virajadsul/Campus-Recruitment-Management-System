<?php
/*
echo "".$_SESSION['remail'];
exit;
*/

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../mailer/Exception.php';
require '../mailer/PHPMailer.php';
require '../mailer/SMTP.php';

if (!isset($_SESSION['remail'])) {
    echo "<div class='alert alert-danger'>Unauthorized</div>";
    return;
}

$viewStudent = false;
$app_id = null;
$isScheduled = false;

if (isset($_POST['view_student'])) {
    $viewStudent = true;
    $stu_id = intval($_POST['stu_id']);
	$app_id = intval($_POST['app_id']);
}

$compemail = $_SESSION['remail'];
$sql1 = "SELECT comp_id FROM company WHERE comp_email ='$compemail'";
$res1 = mysqli_query($conn, $sql1);
$data1 = mysqli_fetch_assoc($res1);
$compid = $data1['comp_id'];

$sql2 = "UPDATE application a
JOIN job_posting j ON a.jp_id = j.jp_id
SET a.seenbycompany = 1
WHERE j.comp_id = '$compid'";
$res2 = mysqli_query($conn,$sql2);

if (!$res2) {
    die("Update Failed: " . mysqli_error($conn));
}

$sqlApps = "
SELECT 
    a.app_id,
    a.app_date,
    a.app_status,
	s.stu_id,
    s.stu_name,
    s.stu_email,
    j.jp_name,
    j.jp_role
FROM application a
JOIN student s ON a.stu_id = s.stu_id
JOIN job_posting j ON a.jp_id = j.jp_id
WHERE j.comp_id = '$compid'
ORDER BY a.app_date DESC
";
$resApps = mysqli_query($conn, $sqlApps);

if (!$resApps) {
    die("Query Failed: " . mysqli_error($conn));
}


if (isset($_POST['reject'])) {
	$stu_id = intval($_POST['stu_id']);
	$app_id = intval($_POST['app_id']);
	
	$sql5 = "UPDATE application SET app_status='REJECTED' WHERE app_id='$app_id' AND stu_id='$stu_id'";
	$res5 = mysqli_query($conn, $sql5);

	if (!$res5) {
    die("Query Failed: " . mysqli_error($conn));
	}

		
	$sql10 = "SELECT jp_id FROM application WHERE app_id='$app_id'";
	$res10 = mysqli_query($conn,$sql10);
	$data2 = mysqli_fetch_assoc($res10);
	$jpid = $data2['jp_id'];
	$sql8 = "
		SELECT 
			j.comp_name,
			j.jp_role
		FROM application a
		JOIN job_posting j ON a.jp_id = j.jp_id
		WHERE j.comp_id = '$compid' AND j.jp_id ='$jpid'
		";
	$res8 = mysqli_query($conn, $sql8);
	$data3 = mysqli_fetch_assoc($res8);
	$cname = $data3['comp_name'];
	$jprole = $data3['jp_role'];
	$msg = "Your application was rejected by ". $cname . " for ". $jprole;
	$sql9 = "INSERT INTO notification (stu_id, jp_id, noti_title, noti_msg, noti_type) VALUES ('$stu_id','$jpid','Application Rejected','$msg','Rejected')";
	$res9 = mysqli_query($conn,$sql9);
		if(!$res9){
			die("Query Failed" . mysqli_error($conn));
		}
		
		if($res5){
			$stuEmailSql = "SELECT stu_email,stu_sapid FROM student WHERE stu_id='$stu_id'";
			$stuEmailRes = mysqli_query($conn, $stuEmailSql);

				$data = mysqli_fetch_assoc($stuEmailRes);
				$student_email = $data['stu_email'];
				$sap = $data['stu_sapid'];

				$mail = new PHPMailer(true);

				try {
					$mail->isSMTP();
					$mail->Host       = 'smtp.gmail.com';
					$mail->SMTPAuth   = true;
					$mail->Username   = 'placifycom@gmail.com';
					$mail->Password   = 'wbhw phwd ddnh hepz';
					$mail->SMTPSecure = 'tls';
					$mail->Port       = 587;

					$mail->setFrom('yourgmail@gmail.com', 'Placify');
					$mail->addAddress($student_email);

					$mail->isHTML(true);
					$mail->Subject = "Application rejected for $jprole";
					$mail->Body    = "
						<h3>Hello $sap</h3>
						<p><b>Sorry to inform you that your Application for $jprole was rejected by $cname</b></p>
						<p><b>Better Luck next time.</b></p>
						<p>Login to Placify to apply in more companies.</p>
						
						<p><b>Regards,</b></p>
						<p><b>Placify Team</b></p>
					";
			$mail->SMTPDebug = 0;
			$mail->Debugoutput = 'html';

						$mail->send();
					} catch (Exception $e) {
			echo "Mailer Error: {$mail->ErrorInfo}";
				exit;
					}
		}
}

?>


<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Applications</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color:#f8f9fa;">
<div class="container-fluid p-4" style="background-color:#fff; border-radius:10px; min-height:100%">

<?php if (!$viewStudent): ?>

		<div class="table-responsive">
		<table class="table table-hover align-middle shadow-sm">
		<thead class="table-dark">
		<tr>
		  <th>Student</th>
		  <th>Email</th>
		  <th>Job</th>
		  <th>Role</th>
		  <th>Date</th>
		  <th>Status</th>
		</tr>
		</thead>

		<tbody>
		<?php while($row = mysqli_fetch_assoc($resApps)): ?>
		<tr>
			<td>
			  <form method="POST" class="d-inline">
				<input type="hidden" name="stu_id" value="<?= $row['stu_id'] ?>">
				<input type="hidden" name="app_id" value="<?= $row['app_id'] ?>">
				<button type="submit" name="view_student"
						class="btn btn-link text-decoration-none fw-semibold text-primary p-0">
				  <?= htmlspecialchars($row['stu_name']) ?>
				</button>
			  </form>
			</td>


		  <td><?= htmlspecialchars($row['stu_email']) ?></td>
		  <td><?= htmlspecialchars($row['jp_name']) ?></td>
		  <td><?= htmlspecialchars($row['jp_role']) ?></td>
		  <td><?= date("d M Y", strtotime($row['app_date'])) ?></td>
		  <td>
			<?php
			  $status = $row['app_status'];
			  if ($status == 'Applied') {
				echo '<span class="badge bg-warning text-dark">Applied</span>';
			  }
			  elseif ($status == 'Selected') {
				echo '<span class="badge bg-success">Selected</span>';
			  } elseif ($status == 'REJECTED') {
				echo '<span class="badge bg-danger">Rejected</span>';
			  } 
			  else {
				echo '<span class="badge bg-secondary">'.$status.'</span>';
			  }
			?>
		  </td>
		</tr>
		<?php endwhile; ?>
		</tbody>
		</table>
		</div>
<?php endif; ?>		

<?php if ($viewStudent): ?>
	<?php
		$interviewSql = "SELECT * FROM interview WHERE app_id = '$app_id' AND stu_id='$stu_id'";
		$interviewRes = mysqli_query($conn, $interviewSql);
		$interviewData = mysqli_fetch_assoc($interviewRes);

		$isScheduled = ($interviewData != null);		
	?>
		<?php
		$sqlStudent = "SELECT * FROM student WHERE stu_id='$stu_id'";
		$student = mysqli_fetch_assoc(mysqli_query($conn, $sqlStudent));

		$sqlResume = "SELECT * FROM resume WHERE stu_id='$stu_id'";
		$resume = mysqli_fetch_assoc(mysqli_query($conn, $sqlResume));

		$sqlEdu = "SELECT * FROM resume_education WHERE stu_id='$stu_id'";
		$resEdu = mysqli_query($conn, $sqlEdu);

		$sqlSkill = "SELECT * FROM resume_skills WHERE stu_id='$stu_id'";
		$resSkill = mysqli_query($conn, $sqlSkill);

		$sqlProj = "SELECT * FROM resume_project WHERE stu_id='$stu_id'";
		$resProj = mysqli_query($conn, $sqlProj);

		$sqlExp = "SELECT * FROM resume_experience WHERE stu_id='$stu_id'";
		$resExp = mysqli_query($conn, $sqlExp);
		?>

		<h4 class="fw-bold text-primary text-center mb-3">Student Profile</h4>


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

<div class="d-flex justify-content-between align-items-center mt-4">
<a href="compdashboard.php?page=compapplication" class="btn btn-secondary">
⬅ Back to Applications
</a>

	<div class="d-flex gap-2">
		<?php if ($isScheduled): ?>
			 <button type="button"
            class="btn btn-success px-4 shadow-sm"
            data-bs-toggle="modal"
            data-bs-target="#scheduledInfoModal">
            Already Scheduled
			</button>
		<?php else: ?>
			<button type="button"
				class="btn btn-primary px-4 shadow-sm"
				data-bs-toggle="modal"
				data-bs-target="#scheduleModal">
				Schedule Interview
			</button>
		 <?php endif; ?>	
		<form method="POST" >
		<input type="hidden" name="stu_id" value="<?= $stu_id ?>">
		<input type="hidden" name="app_id" value="<?= $app_id ?>">
			<button type="submit" name="reject" class="btn btn-danger shadow-sm">
				Reject
			</button>
		</form>
	</div>
</div>

<?php endif; ?>



</div>


<?php if ($isScheduled): ?>

<div class="modal fade" id="scheduledInfoModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Interview Details</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <p><strong>Date:</strong>
            <?= date('d M Y', strtotime($interviewData['interview_date'])) ?>
        </p>

        <p><strong>Time:</strong>
            <?= date('h:i A', strtotime($interviewData['interview_time'])) ?>
        </p>

        <?php if (!empty($interviewData['interview_mode'])): ?>
        <p><strong>Mode:</strong> <?= $interviewData['interview_mode'] ?></p>
        <?php endif; ?>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            Close
        </button>
      </div>

    </div>
  </div>
</div>
<?php endif; ?>



<!--***** INTERVIEW POP UP *****-->
<div class="modal fade" id="scheduleModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <form method="POST">

        <div class="modal-header">
          <h5 class="modal-title">Schedule Interview</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

          <input type="hidden" name="stu_id" value="<?= $stu_id ?>">
          <input type="hidden" name="app_id" value="<?= $app_id ?>">

          <!-- Interview Mode -->
          <div class="mb-3">
            <label class="form-label">Interview Mode</label>
            <select name="mode" class="form-select" required>
              <option value="">Select mode</option>
              <option value="Online">Online</option>
              <option value="Offline">Offline</option>
            </select>
          </div>

          <!-- Address / Link -->
          <div class="mb-3">
            <label class="form-label">Interview Address / Meeting Link</label>
            <input type="text"
                   name="location"
                   class="form-control"
                   placeholder="Office address or Google Meet link"
                   required>
          </div>

          <!-- Date -->
          <div class="mb-3">
            <label class="form-label">Interview Date</label>
            <input type="date" name="interview_date" class="form-control" required>
          </div>

          <!-- Time -->
          <div class="mb-3">
            <label class="form-label">Interview Time</label>
            <input type="time" name="interview_time" class="form-control" required>
          </div>

          <!-- Notes -->
          <div class="mb-3">
            <label class="form-label">Notes (optional)</label>
            <textarea name="note" class="form-control" rows="3"></textarea>
          </div>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            Cancel
          </button>
          <button type="submit" name="schedule_interview" class="btn btn-primary">
            Confirm
          </button>
        </div>
		<?php
			if (isset($_POST['schedule_interview'])) {

				$app_id = $_POST['app_id'];
				$stu_id = $_POST['stu_id'];
				$mode = $_POST['mode'];
				$location = $_POST['location'];
				$date = $_POST['interview_date'];
				$time = $_POST['interview_time'];
				$note = $_POST['note'];
				
				$sql7 = "SELECT jp_id FROM application WHERE app_id='$app_id'";
					$res7 = mysqli_query($conn,$sql7);
					$data2 = mysqli_fetch_assoc($res7);
					$jpid = $data2['jp_id'];
				
				$sql8 = "
					SELECT 
						j.comp_name,
						j.jp_name
					FROM application a
					JOIN job_posting j ON a.jp_id = j.jp_id
					WHERE j.comp_id = '$compid' AND j.jp_id ='$jpid'
					";
				$res8 = mysqli_query($conn, $sql8);
				$data3 = mysqli_fetch_assoc($res8);
				$cname = $data3['comp_name'];
				$jtitle = $data3['jp_name'];

				$sql3 = "INSERT INTO interview
						(stu_id, app_id, comp_name, jp_role, interview_mode, interview_place, interview_date,interview_time ,interview_note )
						VALUES
						('$stu_id','$app_id','$cname','$jtitle','$mode','$location','$date','$time','$note')";
				$res3 = mysqli_query($conn,$sql3);	

				if (!$res3) {
						die("Query Failed: " . mysqli_error($conn));
				}
			
				$sql4 = "UPDATE application 
						SET app_status='Interview Scheduled' 
						WHERE app_id='$app_id'";
				$res4 = mysqli_query($conn,$sql4);	

				if (!$res4) {
					die("Query Failed: " . mysqli_error($conn));
				}
				
				if($res3){
					
					$msg = "Interview Scheduled at ". $cname . " for " . $jtitle . " on " . $date . " - " .$time." Note from Hr: ". $note;
					$sql6 = "INSERT INTO notification (stu_id, jp_id, noti_title, noti_msg, noti_type) VALUES ('$stu_id','$jpid','Interview Scheduled','$msg','Interview')";
					$res6 = mysqli_query($conn,$sql6);
					
						$stuEmailSql = "SELECT stu_email,stu_sapid FROM student WHERE stu_id='$stu_id'";
						$stuEmailRes = mysqli_query($conn, $stuEmailSql);

						$data = mysqli_fetch_assoc($stuEmailRes);
						$student_email = $data['stu_email'];
						$sap = $data['stu_sapid'];

						$mail = new PHPMailer(true);

						try {
							$mail->isSMTP();
							$mail->Host       = 'smtp.gmail.com';
							$mail->SMTPAuth   = true;
							$mail->Username   = 'placifycom@gmail.com';
							$mail->Password   = 'wbhw phwd ddnh hepz';
							$mail->SMTPSecure = 'tls';
							$mail->Port       = 587;

							$mail->setFrom('yourgmail@gmail.com', 'Placify');
							$mail->addAddress($student_email);

							$mail->isHTML(true);
							$mail->Subject = "Your Interview is Schedule at: $cname";
							$mail->Body    = "
								<h3>Hello $sap</h3>
								<p><b>$cname</b> has accepted your application for <b>$jprole</b></p>
								<p><b>Your Interview is been Scheduled on </b></p>
								<p><b>$date at $time</b></p>
								<p><b>Location: $location</b></p>
								<p><b>Note: $note</b></p>
								<p>Login to Placify to get more details about $cname.</p>
								
								<p><b>Regards,</b></p>
								<p><b>Placify Team</b></p>
							";
				$mail->SMTPDebug = 0;
				$mail->Debugoutput = 'html';

							$mail->send();
						} catch (Exception $e) {
				echo "Mailer Error: {$mail->ErrorInfo}";
					exit;
						}
					
				}
			}		
		?>

      </form>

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