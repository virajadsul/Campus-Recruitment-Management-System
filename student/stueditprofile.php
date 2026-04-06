<?php
if(isset($_POST["saveBtn"])){
	header("Location: saveprofile.php");
	//exit();
	//echo $_SESSION["firstName"];

}



// Default step
if (!isset($_SESSION['step'])) {
    $_SESSION['step'] = 1;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Save all profile data into session
    foreach ($_POST as $key => $value) {
    if (is_array($value)) {
        $_SESSION[$key] = $value;   // Save arrays correctly
    } else {
        $_SESSION[$key] = $value;
    }
}

/*if (isset($_POST['nextBtn'])) {       */    
    if (!empty($_POST['academicData'])) {
        $_SESSION['academic'] = json_decode($_POST['academicData'], true);
    }
/*}*/

if (!empty($_POST['projectData'])) {
    $_SESSION['projects'] = json_decode($_POST['projectData'], true);
}


if (!empty($_POST['experienceData'])) {
	$_SESSION['experience'] = json_decode($_POST['experienceData'], true);
}



    // profile page vala button 
    if (isset($_POST['nextBtn'])) {
        $_SESSION['step'] = 2; // Move to Academic Details
    }
	
	// Academic page vala buttons 
	elseif (isset($_POST['prevBtn'])) {
        $_SESSION['step'] = 1; // Go back to Profile Details
    }elseif (isset($_POST['nextBtn1'])) {
        $_SESSION['step'] = 3; // Move to Skills and projects
    }
	
	// skills page vala button
	elseif (isset($_POST['prevBtn1'])) {
        $_SESSION['step'] = 2; // Go back to Academic Details
    }elseif (isset($_POST['nextBtn2'])) {
        $_SESSION['step'] = 4; // Move to work experience
    }
	
	// work exp page vala button
	elseif (isset($_POST['prevBtn2'])) {
        $_SESSION['step'] = 3; // Go back to skills and projects 
    }
}

$step = $_SESSION['step'];


	$stusapid = $_SESSION["sapid"];	
	if (isset($_POST['nextBtn'])) {
    if (isset($_FILES['profilePic']) && $_FILES['profilePic']['error'] == 0) {
		$imgName = $_FILES["profilePic"]["name"];
		$imgTmp = $_FILES["profilePic"]["tmp_name"];
		$imgData = addslashes(file_get_contents($imgTmp));
		$sql0 = "UPDATE `student` SET `stu_picture`='".$imgData."' WHERE `stu_sapid` = '".$stusapid."'";
		$res0 = mysqli_query($conn,$sql0);
		if ($res0) {
        } else {
            echo "<p class='text-danger'>Failed to save image.</p>";
        }
		} }

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color:#f8f9fa;">
<div class="container-fluid p-4" style="background-color:#fff; border-radius:10px; min-height:100%">
    <h3 class="text-center mb-4 fw-bold text-primary">Student Profile Details</h3>
    
    <form action="" method="POST" enctype="multipart/form-data" class="needs-validation" >
    
    <?php if ($step == 1): ?>
      <!-- ================= PROFILE DETAILS SECTION ================= -->
      <div id="profileSection">

        <!-- Profile Picture -->
        <div class="mb-4">
		<form method="POST" action="" enctype="multipart/form-data">
          <label for="profilePic" class="form-label fw-semibold me-3">Profile Picture:</label>
          <input type="file" id="profilePic" name="profilePic" class="form-control d-inline-block" accept="image/*" style="width:auto;" required>
	<!--	   <button type="submit" name="uploadImg" class="btn btn-primary">Save Image</button>  -->
		   <p id="txterr" style="color:red"></P>

        </div>

		<?php 
			?>
		
		

        <!-- Name Fields -->
        <div class="row g-3 mb-3">
          <div class="col-md-4">
            <input type="text" class="form-control" name="firstName" placeholder="First Name" required
                   value="<?= $_SESSION['firstName'] ?? '' ?>" >
          </div>
          <div class="col-md-4">
            <input type="text" class="form-control" name="middleName" placeholder="Middle Name" required
                   value="<?= $_SESSION['middleName'] ?? '' ?>">
          </div>
          <div class="col-md-4">
            <input type="text" class="form-control" name="lastName" placeholder="Surname" required
                   value="<?= $_SESSION['lastName'] ?? '' ?>">
          </div>
        </div>

        <!-- Bio -->
        <div class="mb-3">
          <textarea class="form-control" name="bio" rows="2" placeholder="Short Bio" required><?= $_SESSION['bio'] ?? '' ?></textarea>
        </div>

        <!-- Mobile + Email + DOB -->
        <div class="row g-3 mb-3">
          <div class="col-md-4">
            <input type="tel" class="form-control" name="mobile" placeholder="Mobile Number" required
                   value="<?= $_SESSION['mobile'] ?? '' ?>">
          </div>
          <div class="col-md-4">
            <input type="email" class="form-control" name="email" placeholder="Email ID" required
                   value="<?= $_SESSION['email'] ?? '' ?>">
          </div>
          <div class="col-md-4">
            <input type="date" class="form-control" name="dob" required
                   value="<?= $_SESSION['dob'] ?? '' ?>">
          </div>
        </div>

        <!-- Address -->
        <div class="mb-3">
          <input type="text" class="form-control mb-2" name="address1" placeholder="Address Line 1" required
                 value="<?= $_SESSION['address1'] ?? '' ?>">
          <input type="text" class="form-control mb-2" name="address2" placeholder="Address Line 2" required
                 value="<?= $_SESSION['address2'] ?? '' ?>">
          <input type="text" class="form-control" name="address3" placeholder="Address Line 3" required
                 value="<?= $_SESSION['address3'] ?? '' ?>">
        </div>

        <!-- State + Pincode -->
        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <select class="form-select" name="state" required>
              <option value="">Select State</option>
              <option <?= (($_SESSION['state'] ?? '') == 'Maharashtra') ? 'selected' : '' ?>>Maharashtra</option>
              <option <?= (($_SESSION['state'] ?? '') == 'Gujarat') ? 'selected' : '' ?>>Gujarat</option>
              <option <?= (($_SESSION['state'] ?? '') == 'Delhi') ? 'selected' : '' ?>>Delhi</option>
              <option <?= (($_SESSION['state'] ?? '') == 'Karnataka') ? 'selected' : '' ?>>Karnataka</option>
            </select>
          </div>
          <div class="col-md-6">
            <input type="text" class="form-control" name="pincode" placeholder="Pincode" required
                   value="<?= $_SESSION['pincode'] ?? '' ?>">
          </div>
        </div>

        <!-- Languages + Hobbies -->
        <div class="row g-3 mb-4">
          <div class="col-md-6">
            <input type="text" class="form-control" name="languages" placeholder="Languages Known" required
                   value="<?= $_SESSION['languages'] ?? '' ?>">
          </div>
          <div class="col-md-6">
            <input type="text" class="form-control" name="hobbies" placeholder="Hobbies" required
                   value="<?= $_SESSION['hobbies'] ?? '' ?>">
          </div>
        </div>

        <!-- Next Button -->
        <div class="text-end">
          <button type="submit" name="nextBtn"  class="btn btn-primary px-4 rounded-3 shadow-sm">
            Next →
          </button>
        </div>
		</form>
      </div>

    <?php elseif ($step == 2): ?>
      <!-- ================= ACADEMIC SECTION ================= -->
      <div id="academicSection">
       <h4 class="text-center text-primary fw-bold mb-4">Academic Details</h4>

<div id="academicRows">

    <?php if (!empty($_SESSION['academic'])): ?>

        <?php foreach ($_SESSION['academic'] as $i => $row): ?>
            <div class="row mb-3 academic-row">
                <div class="col-md-6">
                    <input type="text" class="form-control"
                           name="academic[<?= $i ?>][school]"
                           value="<?= $row['school'] ?>" required>
                </div>

                <div class="col-md-3">
                    <input type="number" class="form-control"
                           name="academic[<?= $i ?>][year]"
                           value="<?= $row['year'] ?>" required>
                </div>

                <div class="col-md-3">
                    <input type="text" class="form-control"
                           name="academic[<?= $i ?>][marks]"
                           value="<?= $row['marks'] ?>" required>
                </div>
            </div>
        <?php endforeach; ?>

    <?php else: ?>

        <!-- DEFAULT TWO ROWS ONLY WHEN SESSION IS EMPTY -->
        <div class="row mb-3 academic-row">
            <div class="col-md-6">
                <input type="text" class="form-control"
                       name="academic[0][school]" placeholder="School/College Name" required>
            </div>
            <div class="col-md-3">
                <input type="number" class="form-control"
                       name="academic[0][year]" placeholder="Year" required>
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control"
                       name="academic[0][marks]" placeholder="Marks/Percentage" required>
            </div>
        </div>

        <div class="row mb-3 academic-row">
            <div class="col-md-6">
                <input type="text" class="form-control"
                       name="academic[1][school]" placeholder="School/College Name" required>
            </div>
            <div class="col-md-3">
                <input type="number" class="form-control"
                       name="academic[1][year]" placeholder="Year" required>
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control"
                       name="academic[1][marks]" placeholder="Marks/Percentage" required>
            </div>
        </div>

    <?php endif; ?>

</div>


        <div class="d-flex justify-content-end">
            <button type="button" class="btn btn-outline-primary add-btn" id="addRowBtn">+ Add</button>
        </div>
<!-- =============================================================================================================== -->
		<input type="hidden" name="academicData" id="academicData">

        <div class="mt-4 d-flex justify-content-between">
          <button type="submit" name="prevBtn" class="btn btn-secondary px-4 rounded-3 shadow-sm">← Previous</button>
          <button type="submit" name="nextBtn1" class="btn btn-dark px-4 rounded-3 shadow-sm" onclick="saveAcademicData()">Next →</button>
        </div>
      </div>
	  


	<?php elseif ($step == 3): ?>
    <!-- ================= Skills and projects ================= -->
<div id="skillsandprojects">
  <h4 class="text-center text-primary fw-bold mb-4">Skills and Projects</h4>

  <!-- Skills Section -->
  <div class="mb-4">
    <label class="form-label fw-semibold">Skills</label>
    <textarea class="form-control" name="skills" rows="3" placeholder="Enter your skills (e.g., HTML, CSS, Java, Python)" required>
			<?= $_SESSION['skills'] ?? '' ?></textarea>
  </div>

  <!-- Projects Section -->
  <div class="mb-3">
    <label class="form-label fw-semibold">Projects</label>

<div id="projectContainer">

<?php if (!empty($_SESSION['projects'])): ?>

    <?php foreach ($_SESSION['projects'] as $p): ?>

        <div class="projectRow border rounded-3 p-3 mb-3 bg-light">
            <div class="row g-3">
                <div class="col-md-4">
                    <input type="text" class="form-control"
                           name="project_name[]" value="<?= $p['name'] ?>" required>
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control"
                           name="project_tech[]" value="<?= $p['tech'] ?>" required>
                </div>
                <div class="col-md-4">
                    <textarea class="form-control" name="project_desc[]" rows="1" required><?= $p['desc'] ?></textarea>
                </div>
            </div>
        </div>

    <?php endforeach; ?>

<?php else: ?>
    <!-- default 1 row -->
    <div class="projectRow border rounded-3 p-3 mb-3 bg-light">
        <div class="row g-3">
            <div class="col-md-4">
                <input type="text" class="form-control" name="project_name[]" placeholder="Project Name" required>
            </div>
            <div class="col-md-4">
                <input type="text" class="form-control" name="project_tech[]" placeholder="Technologies Used" required>
            </div>
            <div class="col-md-4">
                <textarea class="form-control" name="project_desc[]" rows="1" placeholder="Short Description" required></textarea>
            </div>
        </div>
    </div>
<?php endif; ?>

</div>


    <!-- Add More Button -->
	<div class="d-flex justify-content-end">
    <button type="button" id="addProjectBtn" class="btn btn-outline-primary mt-2">+ Add Another Project</button>
	</div>
  </div>
<!-- =============================================================================================================== -->
	 <input type="hidden" name="projectData" id="projectData">

	  <div class="mt-4 d-flex justify-content-between">
          <button type="submit" name="prevBtn1" class="btn btn-secondary px-4 rounded-3 shadow-sm">← Previous</button>
          <button type="submit" name="nextBtn2" onclick="saveProjectData()" class="btn btn-dark px-4 rounded-3 shadow-sm">Next →</button>
        </div>
	  </div>
   
   	<?php elseif ($step == 4): ?>
    <!-- ================= work experience ================= -->
	<div id="workexperience">
	<h4 class="text-center text-primary fw-bold mb-4">Work Experience</h4>
  
  <!-- Work Experience Container -->
<div id="experienceContainer">

<?php if (!empty($_SESSION['experience'])&& is_array($_SESSION['experience'])): ?>
    <?php foreach ($_SESSION['experience'] as $i => $exp): ?>
        <div class="experienceRow border rounded-3 p-3 mb-3">
            
            <div class="mb-3">
                <label class="form-label fw-semibold">Job Profile</label>
                <input type="text" class="form-control"
                    name="experience[<?= $i ?>][job_profile]"
                    value="<?= $exp['job_profile'] ?>" >
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Company Name</label>
                <input type="text" class="form-control"
                    name="experience[<?= $i ?>][company]"
                    value="<?= $exp['company'] ?>" >
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Start Date</label>
                    <input type="date" class="form-control"
                        name="experience[<?= $i ?>][start_date]"
                        value="<?= $exp['start_date'] ?>" >
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">End Date</label>
                    <input type="date" class="form-control"
                        name="experience[<?= $i ?>][end_date]"
                        value="<?= $exp['end_date'] ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Job Description</label>
                <textarea class="form-control" name="experience[<?= $i ?>][description]" rows="3" ><?= $exp['description'] ?></textarea>
            </div>

        </div>
    <?php endforeach; ?>

<?php else: ?>
    <!-- DEFAULT FIRST ROW -->
    <div class="experienceRow border rounded-3 p-3 mb-3">
        <div class="mb-3">
            <label class="form-label fw-semibold">Job Profile</label>
            <input type="text" class="form-control" name="experience[1][job_profile]" >
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Company Name</label>
            <input type="text" class="form-control" name="experience[1][company]" >
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Start Date</label>
                <input type="date" class="form-control" name="experience[1][start_date]" >
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">End Date</label>
                <input type="date" class="form-control" name="experience[1][end_date]">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Job Description</label>
            <textarea class="form-control" name="experience[1][description]" rows="3" ></textarea>
        </div>
    </div>
<?php endif; ?>

</div>

<!-- experienceContainer END -->


    <!-- Add New Experience Button -->
    <div class="text-end mb-4">
        <button type="button" id="addExperienceBtn" class="btn btn-outline-primary px-4 rounded-3 shadow-sm">
            + Add Experience
        </button>
    </div>

<!-- =============================================================================================================== -->
	  <input type="hidden" name="experienceData" id="experienceData">

	  
	  <div class="mt-4 d-flex justify-content-between">
		<button type="submit" name="prevBtn2" class="btn btn-secondary px-4 rounded-3 shadow-sm">← Previous</button>
		<button type="submit" name="saveBtn" class="btn btn-success px-4 rounded-3 shadow-sm">Save</button>

	  </div>
	</div>
   
   <?php endif; ?>

    </form>
</div>

<script>

document.getElementById("profilePic").addEventListener("change", function () {
    const file = this.files[0];
    const maxSize = 40 * 1024; // 20 KB

    if (file && file.size > maxSize) {
	  var err = document.getElementById("txterr");
	  err.textContent = "Image should be of only 20kb.";      
	  this.value = "";  // Clears the file input
	  return false;
    }
});

</script>

<script>


let rowCount = document.querySelectorAll('.academic-row').length;

document.getElementById('addRowBtn')?.addEventListener('click', () => {
    const container = document.getElementById('academicRows');
    const newRow = document.createElement('div');
    newRow.classList.add('row', 'mb-3', 'academic-row');

    newRow.innerHTML = `
        <div class="col-md-6">
            <input type="text" class="form-control" name="academic[${rowCount}][school]"
                   placeholder="School/College Name" required>
        </div>
        <div class="col-md-3">
            <input type="number" class="form-control" name="academic[${rowCount}][year]"
                   placeholder="Year" required>
        </div>
        <div class="col-md-3">
            <input type="text" class="form-control" name="academic[${rowCount}][marks]"
                   placeholder="Marks/Percentage" required>
        </div>
    `;

    container.appendChild(newRow);
    rowCount++;
});


function saveAcademicData() {
    let academic = [];

    document.querySelectorAll('.academic-row').forEach((row, index) => {
        academic.push({
            school: row.querySelector('[name^="academic"][name$="[school]"]').value,
            year: row.querySelector('[name^="academic"][name$="[year]"]').value,
            marks: row.querySelector('[name^="academic"][name$="[marks]"]').value
        });
    });

    document.getElementById("academicData").value = JSON.stringify(academic);
}

function saveProjectData() {
    let projectList = [];

    document.querySelectorAll('.projectRow').forEach(row => {
        projectList.push({
            name: row.querySelector('[name="project_name[]"]').value,
            tech: row.querySelector('[name="project_tech[]"]').value,
            desc: row.querySelector('[name="project_desc[]"]').value
        });
    });

    document.getElementById("projectData").value = JSON.stringify(projectList);
}


  // Project Add Button
  document.getElementById('addProjectBtn')?.addEventListener('click', function () {
      const container = document.getElementById('projectContainer');
      const newRow = document.createElement('div');
      newRow.classList.add('projectRow', 'border', 'rounded-3', 'p-3', 'mb-3', 'bg-light');

      newRow.innerHTML = `
        <div class="row g-3">
          <div class="col-md-4">
            <input type="text" class="form-control" name="project_name[]" placeholder="Project Name" required>
          </div>
          <div class="col-md-4">
            <input type="text" class="form-control" name="project_tech[]" placeholder="Technologies Used" required>
          </div>
          <div class="col-md-4">
            <textarea class="form-control" name="project_desc[]" rows="1" placeholder="Short Description" required></textarea>
          </div>
        </div>
      `;
      container.appendChild(newRow);
  });



document.querySelector("form").addEventListener("submit", function () {
    const rows = document.querySelectorAll(".experienceRow, #experienceContainer > div");
    let experienceArray = {};
    let count = 1;

    rows.forEach(row => {
        const job_profile = row.querySelector("[name*='job_profile']").value;
        const company = row.querySelector("[name*='company']").value;
        const start_date = row.querySelector("[name*='start_date']").value;
        const end_date = row.querySelector("[name*='end_date']").value;
        const description = row.querySelector("[name*='description']").value;

        experienceArray[count] = {
            job_profile,
            company,
            start_date,
            end_date,
            description
        };
        count++;
    });

    document.getElementById("experienceData").value = JSON.stringify(experienceArray);
});




  // Experience Add Button
  let experienceCount = 1;

  document.getElementById("addExperienceBtn")?.addEventListener("click", function () {
      experienceCount++;

      const container = document.getElementById("experienceContainer");

      const newRow = document.createElement("div");
      newRow.classList.add("experienceRow", "border", "rounded-3", "p-3", "mb-3");

      newRow.innerHTML = `
          <div class="mb-3">
              <label class="form-label fw-semibold">Job Profile</label>
              <input type="text" class="form-control" name="experience[${experienceCount}][job_profile]" placeholder="Job Role / Position" >
          </div>

          <div class="mb-3">
              <label class="form-label fw-semibold">Company Name</label>
              <input type="text" class="form-control" name="experience[${experienceCount}][company]" placeholder="Company Name" >
          </div>

          <div class="row mb-3">
              <div class="col-md-6">
                  <label class="form-label fw-semibold">Start Date</label>
                  <input type="date" class="form-control" name="experience[${experienceCount}][start_date]" >
              </div>
              <div class="col-md-6">
                  <label class="form-label fw-semibold">End Date</label>
                  <input type="date" class="form-control" name="experience[${experienceCount}][end_date]">
              </div>
          </div>

          <div class="mb-3">
              <label class="form-label fw-semibold">Job Description</label>
              <textarea class="form-control" name="experience[${experienceCount}][description]" rows="3" ></textarea>
          </div>
      `;

      container.appendChild(newRow);
  });
</script>

</body>
</html>
