<div class="col-md-12" >
  <div class="list-group" >
    <a href="compdashboard.php?page=compprofile" 
       class="list-group-item list-group-item-action py-3 fw-semibold custom-list">
      <i class="bi bi-person me-2"></i> Profile
    </a>

    <a href="compdashboard.php?page=comppostjob" 
       class="list-group-item list-group-item-action py-3 fw-semibold custom-list">
      <i class="bi bi-plus-square-dotted me-2"></i> Post Job
    </a>

    <a href="compdashboard.php?page=compjobposting" 
       class="list-group-item list-group-item-action py-3 fw-semibold custom-list">
      <i class="bi bi-briefcase me-2"></i> Job Postings
    </a>
	<?php
		$compemail = $_SESSION['remail'];
		$sql1 = "SELECT comp_id FROM company WHERE comp_email ='$compemail'";
		$res1 = mysqli_query($conn, $sql1);
		$data1 = mysqli_fetch_assoc($res1);

		$compid = $data1['comp_id'];

		$sqlNotif = "
		SELECT COUNT(*) AS total
		FROM application a
		JOIN job_posting j ON a.jp_id = j.jp_id
		WHERE j.comp_id = '$compid'
		AND a.app_status = 'Applied'
		AND a.seenbycompany = 0
		";
		
		$notifCount = 0;
		
		$resNotif = mysqli_query($conn, $sqlNotif);
		if(($resNotif)){
		$dataNotif = mysqli_fetch_assoc($resNotif);
		$notifCount = $dataNotif['total'];
		}
	?>
	<a href="compdashboard.php?page=compapplication" 
	   class="list-group-item list-group-item-action py-3 fw-semibold custom-list">
	   <i class="bi bi-file-earmark-person me-2"></i> Applications
	   <?php if ($notifCount > 0): ?>
	   <span class="badge bg-danger"><?= $notifCount ?></span>
	   <?php endif; ?>
	</a>
  </div>
</div>

<!-- Bootstrap 5 icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
.custom-list {
  border-radius: 0.5rem;
  margin-bottom: 0.6rem;
  background-color: #f8f9fa;
  transition: all 0.3s ease;
}
.custom-list:hover {
  background-color: #B0C4DE;
  color: #000;
  transform: translateY(-2px);
  box-shadow: 0 3px 8px rgba(13,110,253,0.3);
}
</style>
