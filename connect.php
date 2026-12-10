
<?php
	
	$servername = "localhost:3306";
	$username = "kujcomng_admin";
	$password= "@Enoch1992";
	$dbname = "kujcomng_kuj";
	
	/*$servername = "localhost";
	$username = "root";
	$password= "";
	$dbname = "kujcomng_kuj";*/
	
		//create connection
	
	$conn = new mysqli ($servername,$username,$password);
	//check connection
	
	if ($conn->connect_error)
	{
		die ("connection failed:".$conn->connect_error);
	}
	

	$conn = new mysqli ($servername,$username,$password,$dbname);
	
		
	$fname = $_POST['fname'];
	$lname = $_POST['lname'];
	$dob = $_POST['dob'];
	$nationality = $_POST['nationality'];
	$residence = $_POST['state'];
	$email = $_POST['email'];
	$phone = $_POST['phone'];
	$gender = $_POST['gender'];
	$religion = $_POST['rel'];
	$region = $_POST['region'];
	$insta = $_POST['insta'];
	$x = $_POST['x'];
	$fbook = $_POST['fbook'];
	$you = $_POST['you'];
	$tik = $_POST['tik'];
	$spot = $_POST['spot'];
	
	
	$sqlinsert="INSERT INTO `reg` (f_name, l_name,_email,_nation,_residence,_phone,_gender,_religion,_region,_insta,_x,_fbook,_you,_tik,_spotify,_dob,cart) VALUES ('$fname','$lname','$email','$nationality','$residence','$phone','$gender','$religion','$region','$insta','$x','$fbook','$you','$tik','$spot','$dob','Participant')";
		
	
	if ($conn->query($sqlinsert)===true)
	{
		echo "<br><br><br><br><br><center><h2>participant Record Saved Successfuly</h2></center><br><br><br><center><a href='reg.php'><h3>New Registration</h3></a>
		<a href='participants.pdf'><h5><h2>Download Contract Form</h2></center></h5></a>";
	}
	else{
		echo "error saving record". $conn->error;
	}
	
	$conn->close();	

?>
