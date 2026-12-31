<?php
// Defino la cabecera UTF-8 para procesar correctamente tildes, eñes y símbolos en el registro
header('Content-Type: text/html; charset=utf-8');
date_default_timezone_set('Africa/Dar_es_salaam');

if (isset($_POST['reg_mode'])) {
checkemail();	
}else{
header("location:../");		
}


function checkemail() {
	
try {
	require '../constants/db_config.php';
    // Uso charset=utf8mb4 para validar el correo sin problemas de codificación
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	$email = trim($_POST['email']);
	$account_type = $_POST['acctype'];
	
    $stmt = $conn->prepare("SELECT * FROM tbl_users WHERE email = :email");
	$stmt->bindParam(':email', $email);
    $stmt->execute();
    $result = $stmt->fetchAll();
	$records = count($result);
	
	if ($account_type == "101") {
	$role = "Employee";	
	}else{
	$role = "Employer";	
	}
	
	if ($records > 0) {
	header("location:../register.php?p=$role&r=0927");	
		
	}else{
	
	if ($account_type == "101") {
	register_as_employee();
	}else{
	register_as_employer();
	}
	
		
	}
					  
	}catch(PDOException $e)
    {
    header("location:../register.php?p=$role&r=4568");
    }
}

function register_as_employee() {

try {
	require '../constants/db_config.php';
	require '../constants/uniques.php';
	$role = 'employee';
    $account_type = $_POST['acctype'];
    $last_login = date('d-m-Y h:m A [T P]');
	$member_no = 'EM'.get_rand_numbers(9).'';
    // Uso mb_convert_case en UTF-8 para respetar tildes y eñes al capitalizar nombres y apellidos
    $fname = mb_convert_case(trim($_POST['fname']), MB_CASE_TITLE, 'UTF-8');
    $lname = mb_convert_case(trim($_POST['lname']), MB_CASE_TITLE, 'UTF-8');
    $email = trim($_POST['email']);
    $login = md5($_POST['password']);
	
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $conn->prepare("INSERT INTO tbl_users (first_name, last_name, email, last_login, login, role, member_no) 
	VALUES (:fname, :lname, :email, :lastlogin, :login, :role, :memberno)");
    $stmt->bindParam(':fname', $fname);
    $stmt->bindParam(':lname', $lname);
    $stmt->bindParam(':email', $email);
	$stmt->bindParam(':lastlogin', $last_login);
    $stmt->bindParam(':login', $login);
    $stmt->bindParam(':role', $role);
	$stmt->bindParam(':memberno', $member_no);
    $stmt->execute();
	header("location:../welcome.php");				  
	}catch(PDOException $e)
    {
    header("location:../welcome.php");
    }	
	
}

function register_as_employer() {
try {
	require '../constants/db_config.php';
	require '../constants/uniques.php';
	$role = 'employer';
    $account_type = $_POST['acctype'];
    $last_login = date('d-m-Y h:m A [T P]');
    $comp_no = 'CM'.get_rand_numbers(9).'';
    // Uso mb_convert_case en UTF-8 para respetar caracteres especiales en el nombre de la empresa y tipo
    $cname = mb_convert_case(trim($_POST['company']), MB_CASE_TITLE, 'UTF-8');
    $ctype = mb_convert_case(trim($_POST['type']), MB_CASE_TITLE, 'UTF-8');
    $email = trim($_POST['email']);
    $login = md5($_POST['password']);
	
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $conn->prepare("INSERT INTO tbl_users (first_name, title, email, last_login, login, role, member_no) 
	VALUES (:fname, :title, :email, :lastlogin, :login, :role, :memberno)");
    $stmt->bindParam(':fname', $cname);
    $stmt->bindParam(':title', $ctype);
    $stmt->bindParam(':email', $email);
	$stmt->bindParam(':lastlogin', $last_login);
    $stmt->bindParam(':login', $login);
    $stmt->bindParam(':role', $role);
	$stmt->bindParam(':memberno', $comp_no);
    $stmt->execute();
	header("location:../register.php?p=Employer&r=1123");				  
	}catch(PDOException $e)
    {
    header("location:../register.php?p=Employer&r=4568");
    }	
	
}

?>