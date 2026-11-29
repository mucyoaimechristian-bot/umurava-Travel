<?php require_once '../includes/functions.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: ../index.php');exit;}
csrf_check();
$n=trim($_POST['full_name']??'');$em=filter_var(trim($_POST['email']??''),FILTER_VALIDATE_EMAIL);$ph=trim($_POST['phone']??'');
$d=(int)($_POST['destination_id']??0)?:null;$pk=(int)($_POST['package_id']??0)?:null;$dt=$_POST['travel_date']??'';$tr=(int)($_POST['travelers']??0);$msg=trim($_POST['message']??'');
$ok=$n&&$em&&preg_match('/^[0-9+\s()-]{7,20}$/',$ph)&&$dt&&strtotime($dt)>=strtotime('today')&&$tr>=1&&$tr<=100;
if(!$ok){$_SESSION['flash']=['err','Please complete all required fields with valid details (future date, valid email and phone).'];header('Location: ../index.php#booking');exit;}
$ref='UMV-'.strtoupper(bin2hex(random_bytes(4)));
$pdo->prepare("INSERT INTO bookings(booking_reference,full_name,email,phone,destination_id,package_id,travel_date,travelers,message) VALUES(?,?,?,?,?,?,?,?,?)")->execute([$ref,$n,$em,$ph,$d,$pk,$dt,$tr,mb_substr($msg,0,2000)]);
$_SESSION['flash']=['ok',"Thank you, $n. Your request reference is $ref. This is a request, not a confirmed reservation. Our team will contact you soon."];
header('Location: ../index.php#booking');
