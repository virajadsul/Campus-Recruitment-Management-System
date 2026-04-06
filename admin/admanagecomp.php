<?php
$query = "
	SELECT 
		COUNT(*) AS total,
		SUM(comp_status='Approved') AS approved,
		SUM(comp_status='Pending') AS pending,
		SUM(comp_status='Blocked') AS blocked
	FROM company
	";
$result = mysqli_query($conn, $query);
	if (!$result) {
		die("Query Failed: " . mysqli_error($conn));
	}
$counts = mysqli_fetch_assoc($result);
$totalCompanies    = $counts['total'];
$approvedCompanies = $counts['approved'];
$pendingCompanies  = $counts['pending'];
$blockedCompanies  = $counts['blocked'];


if (isset($_POST['action'], $_POST['comp_id'])) {

    $comp_id = (int)$_POST['comp_id'];

    if ($_POST['action'] == 'approve') {
        $update = "UPDATE company SET comp_status='Approved' WHERE comp_id=$comp_id";
    } 
    elseif ($_POST['action'] == 'block') {
        $update = "UPDATE company SET comp_status='Blocked' WHERE comp_id=$comp_id";
    }

    mysqli_query($conn, $update);
}


$filter = $_POST['filter'] ?? 'all';
if ($filter == 'approved') {
    $sql = "SELECT * FROM company WHERE comp_status='Approved'";
} 
elseif ($filter == 'pending') {
    $sql = "SELECT * FROM company WHERE comp_status='Pending'";
} 
elseif ($filter == 'blocked') {
    $sql = "SELECT * FROM company WHERE comp_status='Blocked'";
} 
else {
    $sql = "SELECT * FROM company"; // ALL companies
}


$res = mysqli_query($conn, $sql);
if (!$res) {
    die("Query Failed: " . mysqli_error($conn));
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
            <h4 class="fw-bold mb-1">Manage Companies</h4>
            <small class="text-muted">Approve, block and manage registered companies</small>
        </div>
</div>

    <!-- SUMMARY CARDS -->
    <div class="row text-center mb-4">

		<div class="col-md-3">
			<form method="POST" action="">
				<input type="hidden" name="filter" value="all">

				<button type="submit" class="card border-primary text-center w-100">
					<div class="card-body bg-info">
						<h3 class="fw-bold">
							<?php echo $totalCompanies; ?>
						</h3>
						<h5 class="mb-0">Total Companies</h5>
					</div>
				</button>
			</form>
		</div>

		<div class="col-md-3">
			<form method="POST" action="">
				<input type="hidden" name="filter" value="approved">

				<button type="submit" class="card border-success text-center w-100">
					<div class="card-body bg-success">
						<h3 class="fw-bold">
							<?php echo $approvedCompanies; ?>
						</h3>
						<h5 class="mb-0">Approved Companies</h5>
					</div>
				</button>
			</form>
		</div>
		
		<div class="col-md-3">
			<form method="POST" action="">
				<input type="hidden" name="filter" value="pending">

				<button type="submit" class="card border-primary text-center w-100">
					<div class="card-body bg-warning">
						<h3 class="fw-bold">
							<?php echo $pendingCompanies; ?>
						</h3>
						<h5 class="mb-0">Pending Companies</h5>
					</div>
				</button>
			</form>
		</div>
		
		<div class="col-md-3">
			<form method="POST" action="">
				<input type="hidden" name="filter" value="blocked">

				<button type="submit" class="card border-primary text-center w-100">
					<div class="card-body bg-danger">
						<h3 class="fw-bold">
							<?php echo $blockedCompanies; ?>
						</h3>
						<h5 class="mb-0">Blocked Companies</h5>
					</div>
				</button>
			</form>
		</div>
		
		    </div>
<div class="row mb-3 ">
  <div class="col-md-12 ">
    <input 
      type="text" 
      id="companySearch"
	  class="form-control border border-secondary border-2"
      placeholder="Search company name or email..."
    >
  </div>
</div>

<div class="table-responsive">
<table class="table table-hover align-middle shadow-sm">
<thead class="table-dark">
<tr>
  <th>Company ID</th>
  <th>Company Name</th>
  <th>Email</th>
  <th>HR Name</th>
  <th>Contact</th>
  <th>Website</th>
  <th>Status</th>
  <th>Actions</th>
</tr>
</thead>
<tbody id="companyTable">

<?php while ($row = mysqli_fetch_assoc($res)): ?>
<tr class="company-row">
  <td><?= htmlspecialchars($row['comp_id']) ?></td>
  <td><?= htmlspecialchars($row['comp_name']) ?></td>
  <td><?= htmlspecialchars($row['comp_email']) ?></td>
  <td><?= htmlspecialchars($row['comp_hrname']) ?></td>
  <td><?= htmlspecialchars($row['comp_phone']) ?></td>
  <td><?= htmlspecialchars($row['comp_website']) ?></td>
  <td>
    <?php
      if ($row['comp_status'] == 'Approved')
        echo '<span class="badge bg-success">Approved</span>';
      elseif ($row['comp_status'] == 'Pending')
        echo '<span class="badge bg-warning text-dark">Pending</span>';
	  elseif ($row['comp_status'] == 'Rejected')
        echo '<span class="badge bg-secondary text-dark">Rejected</span>';
      else
        echo '<span class="badge bg-danger">Blocked</span>';
    ?>
  </td>
  <td>
<?php if ($row['comp_status'] == 'Pending'): ?>

    <form method="POST" style="display:inline">
        <input type="hidden" name="comp_id" value="<?= $row['comp_id'] ?>">
        <input type="hidden" name="action" value="approve">
        <button class="btn btn-sm btn-success">Approve</button>
    </form>

    <form method="POST" style="display:inline">
        <input type="hidden" name="comp_id" value="<?= $row['comp_id'] ?>">
        <input type="hidden" name="action" value="block">
        <button class="btn btn-sm btn-danger">Block</button>
    </form>

<?php elseif ($row['comp_status'] == 'Approved'): ?>

    <form method="POST">
        <input type="hidden" name="comp_id" value="<?= $row['comp_id'] ?>">
        <input type="hidden" name="action" value="block">
        <button class="btn btn-sm btn-danger">Block</button>
    </form>

<?php elseif ($row['comp_status'] == 'Blocked'): ?>

    <form method="POST">
        <input type="hidden" name="comp_id" value="<?= $row['comp_id'] ?>">
        <input type="hidden" name="action" value="approve">
        <button class="btn btn-sm btn-success">Unblock</button>
    </form>
	
<?php elseif ($row['comp_status'] == 'Rejected'): ?>

<form method="POST">
	<input type="hidden" name="comp_id" value="<?= $row['comp_id'] ?>">
	<input type="hidden" name="action" value="approve">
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
document.getElementById('companySearch').addEventListener('keyup', function () {
    const searchValue = this.value.toLowerCase();
    const rows = document.querySelectorAll('.company-row');

    rows.forEach(row => {
        const companyName = row.children[1].textContent.toLowerCase();
        const companyEmail = row.children[2].textContent.toLowerCase();

        if (
            companyName.includes(searchValue) ||
            companyEmail.includes(searchValue)
        ) {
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