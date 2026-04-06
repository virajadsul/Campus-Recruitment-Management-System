<?php
	$studentsap = $_SESSION['sapid'];
	$sql1 = "SELECT stu_id FROM student WHERE stu_sapid='$studentsap'";
	$res1 = mysqli_query($conn, $sql1);
		if (!$res1) {
			die("Student fetch failed: " . mysqli_error($conn));
		}
		$data1 = mysqli_fetch_assoc($res1);
		$stu_id = $data1['stu_id'];

	$sql = "SELECT * FROM notification 
			WHERE stu_id='$stu_id'
			ORDER BY noti_created_at DESC";
	$res = mysqli_query($conn, $sql);
		if (!$res) {
			die("Query Failed: " . mysqli_error($conn));
		}
		
	$sql2 = "UPDATE notification n
	JOIN student s ON n.stu_id = s.stu_id
	SET n.noti_is_read = 1
	WHERE s.stu_id = '$stu_id'";
	$res2 = mysqli_query($conn,$sql2);

		if (!$res2) {
			die("Update Failed: " . mysqli_error($conn));
		}
?>



<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Notifications</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color:#f8f9fa;">
<div class="container-fluid p-4" style="background-color:#fff; border-radius:10px; min-height:100%">

<?php while ($row = mysqli_fetch_assoc($res)): ?>
    <div class="card mb-3 <?= $row['noti_is_read'] ? 'opacity-75' : 'border-primary' ?>">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <h6 class="mb-0 <?= $row['noti_is_read'] ? '' : 'fw-bold' ?>">
                    <?= $row['noti_title'] ?>
                </h6>
                <small class="text-muted">
                    <?= date('d M Y h:i A', strtotime($row['noti_created_at'])) ?>
                </small>
            </div>

            <p class="mb-0 text-secondary">
                <?= $row['noti_msg'] ?>
            </p>

            <?php if (!$row['noti_is_read']): ?>
                <span class="badge bg-primary mt-2">New</span>
            <?php endif; ?>
        </div>
    </div>
<?php endwhile; ?>

</div>
  <!-- Bootstrap JS -->
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous">
  </script>
</body>
</html>