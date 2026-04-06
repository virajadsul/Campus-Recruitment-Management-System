<?php 

if(isset($_POST["post_job"])){
	header("Location: savejobpost.php");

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
  <title>Post Job</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color:#f8f9fa;">
<div class="container-fluid p-4" style="background-color:#fff; border-radius:10px; min-height:100%">

    <h3 class="text-center fw-bold text-primary mb-4">Post a New Job</h3>

    <form action="" method="POST" class="needs-validation">

<!-- Job Information -->
<div class="card shadow-sm p-4 mb-4">
    <h5 class="fw-bold mb-3">Job Information</h5>

    <div class="row g-3">

        <!-- Job Title -->
        <div class="col-md-6">
            <label class="form-label">Job Title</label>
            <input type="text" name="job_title" class="form-control" required
			value="<?= $_SESSION['job_title'] ?? '' ?>">
        </div>

        <!-- Job Role -->
        <div class="col-md-6">
            <label class="form-label">Job Role</label>
            <input type="text" name="job_role" class="form-control" placeholder="Ex: Backend Developer, HR Assistant" required
			value="<?= $_SESSION['job_role'] ?? '' ?>">
        </div>

		<?php 
		$email = $_SESSION["remail"];

		$sql1 = "SELECT comp_name FROM company WHERE comp_email='$email'";
		$res1 = mysqli_query($conn, $sql1);
		$data = mysqli_fetch_assoc($res1);

		$companyName = $data['comp_name'] ?? '';  // store name
		?>

		<!-- Company Name -->
		<div class="col-md-6">
			<label class="form-label">Company Name</label>
			<input type="text" name="company_name" class="form-control"
				   value="<?= $companyName ?>" readonly required>
		</div>

        <!-- Job Location -->
        <div class="col-md-6">
            <label class="form-label">Job Location</label>
            <input type="text" name="job_location" class="form-control" placeholder="City, State or Remote" required
			value="<?= $_SESSION['job_location'] ?? '' ?>">
        </div>

        <!-- Job Type (Multiple Select) -->
        <div class="col-md-6">
            <div class="card p-3">
                <p class="fw-bold mb-2">Select Job Type:</p>

				<div class="row">

					<div class="col-md-3 col-6">
						<div class="form-check">
							<input class="form-check-input" type="checkbox" name="job_type[]" value="Full-time"
							value="<?= $_SESSION['job_type'] ?? '' ?>">
							<label class="form-check-label">Full-time</label>
						</div>
					</div>

					<div class="col-md-3 col-6">
						<div class="form-check">
							<input class="form-check-input" type="checkbox" name="job_type[]" value="Part-time"
							value="<?= $_SESSION['job_type'] ?? '' ?>">
							<label class="form-check-label">Part-time</label>
						</div>
					</div>

					<div class="col-md-3 col-6">
						<div class="form-check">
							<input class="form-check-input" type="checkbox" name="job_type[]" value="Internship"
							value="<?= $_SESSION['job_type'] ?? '' ?>">
							<label class="form-check-label">Internship</label>
						</div>
					</div>

					<div class="col-md-3 col-6">
						<div class="form-check">
							<input class="form-check-input" type="checkbox" name="job_type[]" value="Contract"
							value="<?= $_SESSION['job_type'] ?? '' ?>">
							<label class="form-check-label">Contract</label>
						</div>
					</div>

				</div>
            </div>
        </div>
		
		        <!-- Course Type (Multiple Select) -->
        <div class="col-md-6">
            <div class="card p-3">
                <p class="fw-bold mb-2">Select Course Type:</p>

				<div class="row">

					<div class="col-md-3 col-6">
						<div class="form-check">
							<input class="form-check-input" type="checkbox" name="course_type[]" value="BSCIT"
							value="<?= $_SESSION['course_type'] ?? '' ?>">
							<label class="form-check-label">BSCIT</label>
						</div>
					</div>

					<div class="col-md-3 col-6">
						<div class="form-check">
							<input class="form-check-input" type="checkbox" name="course_type[]" value="BMS"
							value="<?= $_SESSION['course_type'] ?? '' ?>">
							<label class="form-check-label">BMS</label>
						</div>
					</div>

					<div class="col-md-3 col-6">
						<div class="form-check">
							<input class="form-check-input" type="checkbox" name="course_type[]" value="BMM"
							value="<?= $_SESSION['course_type'] ?? '' ?>">
							<label class="form-check-label">BMM</label>
						</div>
					</div>

					<div class="col-md-3 col-6">
						<div class="form-check">
							<input class="form-check-input" type="checkbox" name="course_type[]" value="FTNMP"
							value="<?= $_SESSION['course_type'] ?? '' ?>">
							<label class="form-check-label">FTNMP</label>
						</div>
					</div>

				</div>
            </div>
        </div>

        <!-- Job Description -->
        <div class="col-12">
            <label class="form-label">Job Description</label>
            <textarea name="job_desc" class="form-control" rows="5" placeholder="Describe job responsibilities..." required >
			<?= $_SESSION['job_desc'] ?? '' ?></textarea>
        </div>

    </div>
</div>


        <!-- Skills & Experience -->
        <div class="card shadow-sm p-4 mb-4">
            <h5 class="fw-bold mb-3">Skills & Requirements</h5>

            <div class="row g-3">

                <!-- Required Skills -->
                <div class="col-md-6">
                    <label class="form-label">Required Skills</label>
                    <input type="text" name="skills" class="form-control" placeholder="PHP, SQL, Java, Communication" required
					value="<?= $_SESSION['skills'] ?? '' ?>">
                </div>

                <!-- Experience Required -->
                <div class="col-md-6">
                    <label class="form-label">Experience Required</label>
                    <input type="text" name="job_experience" class="form-control" placeholder="0-1 years / Fresher Allowed" required
					value="<?= $_SESSION['job_experience'] ?? '' ?>">
                </div>

                <!-- Salary -->
                <div class="col-md-6">
                    <label class="form-label">Salary / Stipend</label>
                    <input type="text" name="salary" class="form-control" placeholder="e.g., 4 LPA or Not Disclosed" required
					value="<?= $_SESSION['salary'] ?? '' ?>">
                </div>

                <!-- Openings -->
                <div class="col-md-6">
                    <label class="form-label">Number of Openings</label>
                    <input type="number" name="openings" min="1" class="form-control" required
					value="<?= $_SESSION['openings'] ?? '' ?>">
                </div>

                <!-- Deadline -->
                <div class="col-md-6">
                    <label class="form-label">Application Deadline</label>
                    <input type="date" name="deadline" class="form-control" required
					value="<?= $_SESSION['deadline'] ?? '' ?>">
                </div>

            </div>
        </div>

        <!-- Submit Button -->
        <div class="text-center">
            <button type="submit" name="post_job" class="btn btn-primary px-4 py-2 rounded-3 shadow-sm">
                Post Job
            </button>
        </div>

    </form>


</div>

  <!-- Bootstrap JS -->
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous">
  </script>
</body>
</html>