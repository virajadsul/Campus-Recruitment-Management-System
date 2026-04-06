<?php 
include("../conn.php");




echo '<br>'; print_r($_SESSION['company_name'] ?? '');
echo '<br>'; print_r($_SESSION['company_website'] ?? '');
echo '<br>'; print_r($_SESSION['company_email'] ?? '');
echo '<br>'; print_r($_SESSION['company_phone'] ?? '');
echo '<br>'; print_r($_SESSION['company_hr_name'] ?? '');
echo '<br>'; print_r($_SESSION['company_desc'] ?? '');

echo '<br>'; print_r($_SESSION["remail"]);

$email = $_SESSION["remail"];
$cname = $_SESSION["company_name"];
$cwebsite = $_SESSION["company_website"];
$cmobile = $_SESSION["company_phone"];
$chrname = $_SESSION["company_hr_name"];	
$cdesc = $_SESSION["company_desc"];


$sql1 = "UPDATE `company` SET `comp_name`='".$cname."',`comp_website`='".$cwebsite."',`comp_hrname`='".$chrname."',`comp_phone`='".$cmobile."',`comp_desc`='".$cdesc."' WHERE `comp_email` = '".$email."'";
$res1 = mysqli_query($conn,$sql1); 

if($res1){
    // Redirect AFTER success
    header("Location: compdashboard.php");
    exit;
}else{
    echo "Error updating profile: " . mysqli_error($conn);
}

?>