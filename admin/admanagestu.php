<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../mailer/Exception.php';
require '../mailer/PHPMailer.php';
require '../mailer/SMTP.php';

$sql1 = "SELECT * FROM student";
$res1 = mysqli_query($conn,$sql1);
/*
if (isset($_POST['action'], $_POST['stu_id'])) {

    $stu_id = (int)$_POST['stu_id'];
	if ($_POST['action'] == 'approve') {
    $update = "UPDATE student SET stu_status='Approved' WHERE stu_id=$stu_id";
    } 
    elseif ($_POST['action'] == 'block') {
    $update = "UPDATE student SET stu_status='Blocked' WHERE stu_id=$stu_id";
    }
    $res2 = mysqli_query($conn, $update);
}
*/
if(isset($_POST['approveaction'], $_POST['stu_id'])){
	$stu_id = (int)$_POST['stu_id'];
	$update = "UPDATE student SET stu_status='Approved' WHERE stu_id=$stu_id";
    $res2 = mysqli_query($conn, $update);
}

if(isset($_POST['blockaction'], $_POST['stu_id'])){
	$stu_id = (int)$_POST['stu_id'];
	$update = "UPDATE student SET stu_status='Blocked' WHERE stu_id=$stu_id";
    $res3 = mysqli_query($conn, $update);
	
	if($res3){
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
					$mail->Subject = "Blocked by Admin";
					$mail->Body    = "
						<h3>Hello $sap</h3>
						<p><b>This mail is to inform you that your Student Account has been Blocked by the Admin due to some internal reasons or due to some invalid activity noticed by your SapID $sap</b></p>
						<p><b>For any queries visit the Admin Office or Placement committee</b></p>
						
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
  <title>Manage Company</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color:#f8f9fa;">
<div class="container-fluid p-4" style="background-color:#fff; border-radius:10px; min-height:100%">

	<div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Manage Students</h4>
            <small class="text-muted">Block and manage registered Students</small>
        </div>
    </div>
<div class="row mb-3 ">
  <div class="col-md-12 ">
    <input 
      type="text" 
      id="studentsearch"
	  class="form-control border border-secondary border-2"
      placeholder="Search Students......"
    >
  </div>
</div>

	<div class="table-responsive">
		<table class="table table-hover align-middle shadow-sm">
		<thead class="table-dark">
		<tr>
		  <th>Students ID</th>
		  <th>Sap-ID</th>
		  <th>Students Name</th>
		  <th>Mobile No.</th>
		  <th>College</th>
		  <th>STD/Degree</th>
		  <th>Actions</th>
		</tr>
		</thead>
		<tbody>

		<?php while ($row = mysqli_fetch_assoc($res1)): ?>
		<tr class="student-row">
		  <td><?= htmlspecialchars($row['stu_id']) ?></td>
		  <td><?= htmlspecialchars($row['stu_sapid']) ?></td>
		  <td><?= htmlspecialchars($row['stu_name']) ?></td>
		  <td><?= htmlspecialchars($row['stu_mobile']) ?></td>
		  <td><?= htmlspecialchars($row['stu_college']) ?></td>
		  <td><?= htmlspecialchars($row['stu_standard']) ?> - <?= htmlspecialchars($row['stu_degree']) ?></td>
		  <td>
		<?php if ($row['stu_status'] == 'Approved' || empty($row['stu_status'])): ?>
			<form method="POST" style="display:inline">
				<input type="hidden" name="stu_id" value="<?= $row['stu_id'] ?>">
				<input type="hidden" name="blockaction" value="block">
				<button class="btn btn-sm btn-danger">Block</button>
			</form>
			
		<?php elseif ($row['stu_status'] == 'Blocked'): ?>
			<form method="POST">
				<input type="hidden" name="stu_id" value="<?= $row['stu_id'] ?>">
				<input type="hidden" name="approveaction" value="approve">
				<button class="btn btn-sm btn-success">Unblock</button>
			</form>	
		<?php endif; ?>
		</td>
		</tr>
		<?php endwhile; ?>

		</tbody>
		</table>
	</div>


</div>



<script>
document.getElementById('studentsearch').addEventListener('keyup', function () {
    const searchValue = this.value.toLowerCase();
    const rows = document.querySelectorAll('.student-row');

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