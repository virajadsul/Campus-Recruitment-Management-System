<div class="col-md-12" >
  <div class="list-group" >
    <a href="studashboard.php?page=stuprofile" 
       class="list-group-item list-group-item-action py-3 fw-semibold custom-list">
      <i class="bi bi-person me-2"></i> Profile
    </a>

    <a href="studashboard.php?page=stujobposting" 
       class="list-group-item list-group-item-action py-3 fw-semibold custom-list">
      <i class="bi bi-briefcase me-2"></i> Job Postings
    </a>

    <a href="studashboard.php?page=stuapplications" 
       class="list-group-item list-group-item-action py-3 fw-semibold custom-list">
      <i class="bi bi-file-earmark-text me-2"></i> My Applications
    </a>  
	<?php
		$stusap = $_SESSION['sapid'];
		$sql1 = "SELECT stu_id FROM student WHERE stu_sapid ='$stusap'";
		$res1 = mysqli_query($conn, $sql1);
		$data1 = mysqli_fetch_assoc($res1);

		$stusapid = $data1['stu_id'];

		$sqlNotif = "
		SELECT COUNT(*) AS total
		FROM notification n
		JOIN student s ON n.stu_id = s.stu_id
		WHERE s.stu_id = '$stusapid'
		AND n.noti_is_read = 0
		";
		
		$notifCount = 0;
		
		$resNotif = mysqli_query($conn, $sqlNotif);
		if(($resNotif)){
		$dataNotif = mysqli_fetch_assoc($resNotif);
		$notifCount = $dataNotif['total'];
		}
	?>
	<a href="studashboard.php?page=stunotifications" 
       class="list-group-item list-group-item-action py-3 fw-semibold custom-list">
      <i class="bi bi-bell me-2"></i> Notifications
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
