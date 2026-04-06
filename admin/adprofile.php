<?php


$email = $_SESSION['ademail'];
if(!isset($_SESSION['ademail'])){
    die("Session not found. Please login again.");
}


$sql = "SELECT * FROM admin WHERE a_email='$email'";
$result = mysqli_query($conn, $sql);

$ad = mysqli_fetch_assoc($result);
$verified = false;

if(isset($_POST['current_password'])){

    $current_password = $_POST['current_password'];
    $db_password = $ad['a_password'];

    // IF PASSWORD IS PLAIN TEXT (NOT RECOMMENDED)
    if($current_password == $db_password){
		$verified = true;
    }
}

if(isset($_POST['updateprofile'])){

    $name = $_POST['name'];
    $newemail = $_POST['email'];
    $new_password = $_POST['new_password'];

    if(!empty($new_password)){
        // Update name, email, password
        $update = "UPDATE admin 
                   SET a_name='$name',
                       a_email='$newemail',
                       a_password='$new_password'
                   WHERE a_email='$email'";
    } else {
        // Update only name & email
        $update = "UPDATE admin 
                   SET a_name='$name',
                       a_email='$email'
                   WHERE a_email='$email'";
    }

    if(mysqli_query($conn, $update)){
        // Update session if email changed
        $_SESSION['ademail'] = $newemail;
		header("Location: adindex.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

$query = "
	SELECT 
		COUNT(*) AS total,
		SUM(app_status='Interview Scheduled') AS interview_scheduled,
		SUM(app_status='REJECTED') AS rejected,
		SUM(app_status='Applied') AS applied,
		SUM(app_status='Interview Scheduled') AS selected
	FROM application
	";
$result = mysqli_query($conn, $query);
	if (!$result) {
		die("Query Failed: " . mysqli_error($conn));
	}
$counts = mysqli_fetch_assoc($result);
$totalstudents    = $counts['total'];
$rejectedstudents = $counts['rejected'];
$appliedstudents  = $counts['applied'];
$selectedstudents  = $counts['selected'];

$remainingstudents = $totalstudents - $selectedstudents;


$jobQuery = "
SELECT 
    SUM(jp_courses LIKE '%BSCIT%') AS bscit_jobs,
    SUM(jp_courses LIKE '%BMS%') AS bms_jobs,
    SUM(jp_courses LIKE '%BMM%') AS bmm_jobs,
	SUM(jp_courses LIKE '%FTNMP%') AS ftnmp_jobs
FROM job_posting
";

$jobResult = mysqli_query($conn, $jobQuery);
$jobCounts = mysqli_fetch_assoc($jobResult);

$appQuery = "
SELECT 
    SUM(j.jp_courses LIKE '%BSCIT%') AS bscit_applied,
    SUM(j.jp_courses LIKE '%BMS%') AS bms_applied,
    SUM(j.jp_courses LIKE '%BMM%') AS bmm_applied,
	SUM(j.jp_courses LIKE '%FTNMP%') AS ftnmp_applied
FROM application a
JOIN job_posting j ON a.jp_id = j.jp_id
WHERE a.app_status IN ('Interview Scheduled', 'Applied')
";

$appResult = mysqli_query($conn, $appQuery);
$appCounts = mysqli_fetch_assoc($appResult);

?>



<div class="container-fluid p-4" style="background-color:#fff; border-radius:10px; min-height:100%">
	<div class="d-flex justify-content-between align-items-center mb-4">

        <!-- Empty div to balance spacing -->
        <div></div>

        <!-- Center Heading -->
        <h3 class="fw-bold text-primary m-0 text-center">
            Admin Profile
        </h3>
		<div class="text-end">
			<button class="btn btn-primary px-4 rounded-3 shadow-sm mb-3"
					data-bs-toggle="modal"
					data-bs-target="#verifyPasswordModal">
				Edit Profile
			</button>
		</div>
	</div>	

    <div class="row mb-2 ms-5">
        <div class="col-md-6 mb-3">
            <h6 class="fw-bold text-secondary mb-1">
                <i class="bi bi-person fs-5 me-2 text-primary"></i> Admin Name
            </h6>
            <p class="fs-6"><?= $ad['a_name'] ?></p>
        </div>

        <div class="col-md-6 mb-3">
            <h6 class="fw-bold text-secondary mb-1">
                <i class="bi bi-envelope fs-5 me-2 text-primary"></i> Admin Mail
            </h6>
             <p class="fs-6"><?= $ad['a_email'] ?></p>
        </div>
    </div>


<div class="row mt-4">
    <div class="col-md-3 ms-5">
        <div class="card shadow rounded-4">
            <div class="card-body text-center p-3">
                <h5 class="fw-bold text-primary mb-3">
                    Student Application Overview
                </h5>

                <canvas id="appChart"></canvas>

                <h6 class="mt-3">
                    Total Applications: <?php echo $totalstudents; ?>
                </h6>
            </div>
        </div>
    </div>
	
	<div class="col-md-7 ms-5">
        <div class="card shadow rounded-4">
            <div class="card-body p-3">
                <h6 class="fw-bold text-primary mb-3 text-center">
                    Course Wise Job vs Applications
                </h6>
                <canvas id="courseChart"></canvas>
            </div>
        </div>
    </div>
</div>



</div>

<div class="modal fade" id="verifyPasswordModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST">
        <div class="modal-header">
          <h5 class="modal-title">Verify Password</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <label class="form-label">Enter Current Password</label>
          <input type="password" name="current_password" class="form-control" required>

          <?php if(isset($_POST['current_password']) && !$verified): ?>
              <small class="text-danger">Incorrect Password</small>
          <?php endif; ?>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Verify</button>
        </div>
      </form>
    </div>
  </div>
</div>


<div class="modal fade" id="editProfileModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="" method="POST" onsubmit="return validation()">
        <div class="modal-header">
          <h5 class="modal-title">Edit Profile</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
			<p id="txterr" style="color:red"></P>
          <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name"
                   value="<?= $ad['a_name']; ?>"
                   class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email"
                   value="<?= $ad['a_email']; ?>"
                   class="form-control" required>
          </div>

          <div class="mb-3">
            <label>New Password</label>
            <input type="password" name="new_password" id="newpass"
                   class="form-control">
          </div>

        </div>

        <div class="modal-footer">
          <button type="submit" name="updateprofile" class="btn btn-success">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>


<script>
    function validation(){
		let pass = document.getElementById("newpass").value.trim();
		  if (pass.length < 8) {
        var err = document.getElementById("txterr");
			err.textContent = "Password must be at least 8 characters long!";
        return false;
      }

		return true;
	}
	
</script>


	  <!-- Bootstrap JS -->
	  <script
		src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
		integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
		crossorigin="anonymous">
	  </script>
	  
	  
	  <script>
<?php if(isset($_POST['current_password']) && !$verified): ?>
    var verifyModal = new bootstrap.Modal(document.getElementById('verifyPasswordModal'));
    verifyModal.show();
<?php endif; ?>

<?php if($verified): ?>
    var editModal = new bootstrap.Modal(document.getElementById('editProfileModal'));
    editModal.show();
<?php endif; ?>
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('appChart').getContext('2d');

new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Selected (Placed)', 'Others'],
        datasets: [{
            data: [
                <?php echo $selectedstudents; ?>,
                <?php echo $remainingstudents; ?>
            ],
            backgroundColor: [
                '#0d6efd',   // Bootstrap Primary (Blue)
                '#dee2e6'    // Light Grey
            ],
            borderWidth: 1
        }]
    },
    options: {
        cutout: '70%',
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>

<script>
const ctx2 = document.getElementById('courseChart').getContext('2d');

new Chart(ctx2, {
    type: 'bar',
    data: {
        labels: ['BSCIT', 'BMS', 'BMM' , 'FTNMP'],
        datasets: [
            {
                  label: 'Jobs Posted',
            data: [
                <?php echo (int)($jobCounts['bscit_jobs'] ?? 0); ?>,
                <?php echo (int)($jobCounts['bms_jobs'] ?? 0); ?>,
                <?php echo (int)($jobCounts['bmm_jobs'] ?? 0); ?>,
                <?php echo (int)($jobCounts['ftnmp_jobs'] ?? 0); ?>
            ],
            backgroundColor: '#0d6efd'
        },
        {
            label: 'Students Applied',
            data: [
                <?php echo (int)($appCounts['bscit_applied'] ?? 0); ?>,
                <?php echo (int)($appCounts['bms_applied'] ?? 0); ?>,
                <?php echo (int)($appCounts['bmm_applied'] ?? 0); ?>,
                <?php echo (int)($appCounts['ftnmp_applied'] ?? 0); ?>
            ],
            backgroundColor: '#198754'
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'top' }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>


	</body>
	</html>