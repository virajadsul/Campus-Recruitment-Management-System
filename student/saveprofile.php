<?php 
include("../conn.php");

header("Location: studashboard.php");


 echo '<br>'; print_r( $_SESSION["firstName"]);
 echo '<br>'; print_r( $_SESSION["middleName"]);
 echo '<br>'; print_r( $_SESSION["lastName"]);
 echo '<br>'; print_r( $_SESSION["bio"]);
 echo '<br>'; print_r( $_SESSION["mobile"]);
 echo '<br>'; print_r( $_SESSION["email"]);
 echo '<br>'; print_r( $_SESSION["dob"]);
 echo '<br>'; print_r( $_SESSION["address1"]);
 echo '<br>'; print_r( $_SESSION["address2"]);
 echo '<br>'; print_r( $_SESSION["address3"]);
 echo '<br>'; print_r( $_SESSION["state"]);
 echo '<br>'; print_r( $_SESSION["pincode"]);
 echo '<br>'; print_r( $_SESSION["languages"]);
 echo '<br>'; print_r( $_SESSION["hobbies"]);
 echo '<br>'; print_r( $_SESSION["academic"]);
 echo '<br>'; print_r( $_SESSION["skills"]);
 echo '<br>'; print_r( $_SESSION["projects"]);
 echo '<br>'; print_r( $_SESSION["experience"]);

$stusapid = $_SESSION["sapid"];	
$stufirstName =  $_SESSION["firstName"];
$stumiddleName =  $_SESSION["middleName"];
$stulastName =  $_SESSION["lastName"];
$stubio =  $_SESSION["bio"];
$stumobile =  $_SESSION["mobile"];
$stuemail =  $_SESSION["email"];
$studob =  $_SESSION["dob"];
$stuaddress1 =  $_SESSION["address1"];
$stuaddress2 =  $_SESSION["address2"];
$stuaddress3 =  $_SESSION["address3"];
$stustate =  $_SESSION["state"];
$stupincode =  $_SESSION["pincode"];
$stulanguages =  $_SESSION["languages"];
$stuhobbies =  $_SESSION["hobbies"];
$stuacademic =  $_SESSION["academic"];
$stuskills =  $_SESSION["skills"];
$stuprojects =  $_SESSION["projects"];
$stuexperience =  $_SESSION["experience"];

$name = $stufirstName." ".$stumiddleName." ".$stulastName;
$address = $stuaddress1." ".$stuaddress2." ".$stuaddress3." ".$stustate." ".$stupincode;

$sql1 = "UPDATE `student` SET `stu_name`='".$name."',`stu_mobile`='".$stumobile."',`stu_email`='".$stuemail."',`stu_address`='".$address."',`is_active`=1 WHERE `stu_sapid` = '".$stusapid."'";
$res1 = mysqli_query($conn,$sql1); 
 
 
$sql2 = "SELECT `stu_id` FROM `student` WHERE `stu_sapid`='".$stusapid."'";
$res2 = mysqli_query($conn,$sql2); 
$data = mysqli_fetch_assoc($res2);

$student_id = $data['stu_id'];

$sql3 = "SELECT * FROM `resume` WHERE `stu_id`='".$student_id."'";
$res3 = mysqli_query($conn,$sql3);

if(mysqli_num_rows($res3) > 0){
	 $sql4 = "UPDATE `resume` SET `r_language`='".$stulanguages."',`r_hobbies`='".$stuhobbies."',`r_dob`='".$studob."',`r_bio`='".$stubio."' WHERE `stu_id`='".$student_id."'";
	 $res4 = mysqli_query($conn,$sql4) or die(mysqli_error($conn));
} else {
    $sql5 = "INSERT INTO `resume`(`stu_id`,`r_language`,`r_hobbies`,`r_dob`,`r_bio`) VALUES ('".$student_id."','".$stulanguages."','".$stuhobbies."','".$studob."','".$stubio."')";
	$res5 = mysqli_query($conn,$sql5);
}
 



$stuacademic = $_SESSION["academic"];

if (!empty($stuacademic)) {
/*<!--=============================================================================================================================-->*/
	$sql6 = "DELETE FROM resume_education WHERE stu_id='$student_id'";
	$res6 = mysqli_query($conn,$sql6);

    foreach ($stuacademic as $row) {

        $school = $row['school'];
        $year   = $row['year'];
        $marks  = $row['marks'];

        $sql7 = "INSERT INTO `resume_education` (`stu_id`, `ed_institution`, `ed_year`, `ed_cgpa`) VALUES ('".$student_id."', '".$school."', '".$year."', '".$marks."')";
		$res7 = mysqli_query($conn,$sql7);
	/*	echo $sql;
        if (!mysqli_query($conn, $sql)) {
            echo "SQL Error: " . mysqli_error($conn);
        }*/
    }
}


$stuprojects =  $_SESSION["projects"];

if (!empty($stuprojects)) {
/*<!--=============================================================================================================================-->*/
	$sql8 = "DELETE FROM resume_project WHERE stu_id='$student_id'";
	$res8 = mysqli_query($conn,$sql8); 

    foreach ($stuprojects as $row) {

        $pname = $row['name'];
        $ptech   = $row['tech'];
        $pdesc  = $row['desc'];

        $sql9 = "INSERT INTO `resume_project` (`stu_id`, `proj_name`, `proj_tech`, `proj_desc`) VALUES ('".$student_id."', '".$pname."', '".$ptech."', '".$pdesc."')";
		$res9 = mysqli_query($conn,$sql9);
	/*	echo $sql;
        if (!mysqli_query($conn, $sql)) {
            echo "SQL Error: " . mysqli_error($conn);
        }*/
    }
}

 
 
$stuexperience =  $_SESSION["experience"];

if (!empty($stuexperience)) {
/*<!--=============================================================================================================================-->*/
	$sql10 = "DELETE FROM resume_experience WHERE stu_id='$student_id'";
	$res10 = mysqli_query($conn,$sql10); 

    foreach ($stuexperience as $row) {

        $cmpname = $row['company'];
        $profile   = $row['job_profile'];
        $startdate  = $row['start_date'];
        $enddate  = $row['end_date'];
        $jobdesc  = $row['description'];

        $sql11 = "INSERT INTO `resume_experience` (`stu_id`, `exp_company`, `exp_jobrole`, `exp_startdate`, `exp_enddate`,`exp_desc`) VALUES ('".$student_id."', '".$cmpname."', '".$profile."', '".$startdate."', '".$enddate."','".$jobdesc."')";
		$res11 = mysqli_query($conn,$sql11);
	/*	echo $sql;
        if (!mysqli_query($conn, $sql)) {
            echo "SQL Error: " . mysqli_error($conn);
        }*/
    }
}
 
$sql11 = "SELECT * FROM `resume_skills` WHERE `stu_id`='".$student_id."'";
$res11 = mysqli_query($conn,$sql11); 
 
if(mysqli_num_rows($res11) > 0){
	 $sql12 = "UPDATE `resume_skills` SET `sk_name`='".$stuskills."' WHERE `stu_id`='".$student_id."'";
	 $res12 = mysqli_query($conn,$sql12) or die(mysqli_error($conn));
} else {
    $sql13 = "INSERT INTO `resume_skills`(`stu_id`,`sk_name`) VALUES ('".$student_id."','".$stuskills."')";
	$res13 = mysqli_query($conn,$sql13);
} 
?>