<?php 
include("../conn.php");

header("Location: compdashboard.php?page=compjobposting");



use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../mailer/Exception.php';
require '../mailer/PHPMailer.php';
require '../mailer/SMTP.php';

if (!file_exists('../mailer/PHPMailer.php')) {
    die('PHPMailer not found');
}


echo '<br>'; print_r($_SESSION['job_title'] ?? '');
echo '<br>'; print_r($_SESSION['job_role'] ?? '');
echo '<br>'; print_r($_SESSION['company_name'] ?? '');
echo '<br>'; print_r($_SESSION['job_location'] ?? '');
echo '<br>'; print_r($_SESSION['job_type'] ?? '');
echo '<br>'; print_r($_SESSION['job_desc'] ?? '');
echo '<br>'; print_r($_SESSION["skills"]);
echo '<br>'; print_r($_SESSION["experience"]);
echo '<br>'; print_r($_SESSION["salary"]);
echo '<br>'; print_r($_SESSION["openings"]);
echo '<br>'; print_r($_SESSION["deadline"]);


$jtitle = $_SESSION["job_title"];
$jrole = $_SESSION["job_role"];
$cname = $_SESSION["company_name"];
$jlocation = $_SESSION["job_location"];
$jtype = $_SESSION["job_type"];	
$jdesc = $_SESSION["job_desc"];
$skill = $_SESSION["skills"];	
$exp = $_SESSION["job_experience"];
$salary = $_SESSION["salary"];	
$opening = $_SESSION["openings"];
$deadlines = $_SESSION["deadline"];

$email = $_SESSION["remail"];
$jtype = implode(", ", $_SESSION["job_type"]);
$ctype = implode(", ", $_SESSION["course_type"]);

/*
echo '<br>'; print_r($_SESSION["remail"]);
*/

$sql1 = "SELECT `comp_id` FROM `company` WHERE `comp_email`='".$email."'";
$res1 = mysqli_query($conn,$sql1); 
$data = mysqli_fetch_assoc($res1);

$cid = $data['comp_id'];

$sql4 = "INSERT INTO `job_posting`(`comp_id`, `comp_name`,`jp_name`, `jp_role`, `jb_type`, `jp_courses`, `jp_requriments`, `jp_locations`, `jp_salary`, `jp_expreq`, `jb_openings`, `jp_deadline`, `jp_desc`) VALUES ('".$cid."','".$cname."','".$jtitle."','".$jrole."','".$jtype."','".$ctype."','".$skill."','".$jlocation."','".$salary."','".$exp."','".$opening."','".$deadlines."','".$jdesc."')";
$res4 = mysqli_query($conn,$sql4);

if (!$res4) {
		die("Query Failed: " . mysqli_error($conn));
	}

if ($res4) {

	$jpid = mysqli_insert_id($conn);

 if ($jpid == 0) {
        die("Job ID not generated");
    }
    // 2. SEND NOTIFICATION TO ALL STUDENTS
    $students = "SELECT stu_id,stu_sapid FROM student";
	$res5 = mysqli_query($conn,$students);

	
    while ($s = mysqli_fetch_assoc($res5)) {
        $sid = $s['stu_id'];
		$sap = $s['stu_sapid'];
		$noti_msg = $cname . " - " . $jtitle;

        $sql6 = "INSERT INTO notification (stu_id, jp_id, noti_title, noti_msg, noti_type)
            VALUES (
                '$sid',
				'$jpid',
                'New Job Posted',
                '$noti_msg',
                'JOB'
            )";
        $res6 = mysqli_query($conn,$sql6);
		 if (!$res6) {
			die("Notification insert failed: " . mysqli_error($conn));
		}
		
		$stuEmailSql = "SELECT stu_email FROM student WHERE stu_id='$sid'";
		$stuEmailRes = mysqli_query($conn, $stuEmailSql);

		$data = mysqli_fetch_assoc($stuEmailRes);
		$student_email = $data['stu_email'];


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
			$mail->Subject = "New Job Opportunity: $jtitle";
			$mail->Body    = "
				<h3>Hello $sap</h3>
				<p><b>$cname</b> has posted a new job:</p>
				<p><b>$jtitle</b></p>
				<p><b>Role: $jrole</b></p>
				<p><b>Location: $jlocation</b></p>
				<p><b>Type: $jtype</b></p>
				<p>Login to Placify to apply.</p>
				
				<p><b>Regards,</b></p>
				<p><b>Placify Team</b></p>
			";
$mail->SMTPDebug = 2;
$mail->Debugoutput = 'html';

			$mail->send();
		} catch (Exception $e) {
echo "Mailer Error: {$mail->ErrorInfo}";
    exit;
		}
    }
}

?>