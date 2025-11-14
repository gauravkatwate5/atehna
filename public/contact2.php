<?php session_start();

function sendemail($toemailid,$subjecttosend,$messagetosent,$sendtoname){
	    require __DIR__ . '/../vendor/phpmailer/PHPMailerAutoload.php';
	    $mail = new PHPMailer;
           // $mail->isSMTP();
			$mail->SMTPDebug = 2;
			$mail->Debugoutput = 'html';
		//	$mail->Host = 'athena-logistics.com';
			$mail->Host = "smtp.gmail.com";
			$mail->Port = 465;
			$mail->SMTPSecure = 'tls';
		
			$mail->SMTPAuth = true;
		
		//	$mail->Username = "mail@athena-logistics.com";  // SMTP username
		//	$mail->Password = "5DVk4Woorc;N"; // SMTP password//Set who the //message is to be sent from
		
		
		    $mail->Username = "athenalogistics.com@gmail.com"; 
		    $mail->Password = "athena123456@#@#"; // SMTP
		    
			$mail->setFrom('athenalogistics.com@gmail.com', 'athenalogistics');
			$mail->addAddress('mahekahuja06@gmail.com', '');
			//$mail->addAddress('elangovan.rajamanickam4@gmail.com', '');
			  
			$mail->Subject = $subjecttosend;
			$mail->msgHTML($messagetosent);
			//Replace the plain text body with one created manually
			 
	    	if(!$mail->Send())
    		{
    		   echo "Message could not be sent. <p>";
    		   echo "Mailer Error: " . $mail->ErrorInfo;
    		   exit;
    		}
			  
			 
	    return true;
	}
	
	if(isset($_REQUEST['submit'])){
		$name_contact = trim(str_replace("'", "", $_REQUEST['name_contact']));
	
		$email = trim(str_replace("'", "", $_REQUEST['email']));
		$phone = trim(str_replace("'", "", $_REQUEST['phone']));
	    $address = trim(str_replace("'", "", $_REQUEST['address']));
		$message = trim(str_replace("'", "", $_REQUEST['message']));
		$subject = trim(str_replace("'", "", $_REQUEST['subject']));
  	 
  
 $scaptcha=  $_POST['g-recaptcha-response'];
 $ip = $_SERVER['REMOTE_ADDR'];
 

$data = array(
	'secret' => "6LfAXdAcAAAAACrQgr4XdunUXDY1zOyfedahM8EO",
	'response' => $scaptcha,
	'remoteip' => $ip
);

$verify = curl_init();
curl_setopt($verify, CURLOPT_URL, "https://www.google.com/recaptcha/api/siteverify");
curl_setopt($verify, CURLOPT_POST, true);
curl_setopt($verify, CURLOPT_POSTFIELDS, http_build_query($data));
curl_setopt($verify, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($verify, CURLOPT_RETURNTRANSFER, true);
$response = json_decode(curl_exec($verify));
//curl_close($curl);
 

//echo "Seccode".$_SESSION['security_code'];

		$body="<table width='500px' align='center' cellpadding='15' border='1' style='background:#fff;font-size: 16px;
    font-weight: bold;
    font-family: Roboto '> <tr style='background: #fff;'><td colspan='2' align='center'> <img src='https://www.athena-logistics.com/images/logo.png' >
		</td></tr> 
		<tr>
		    <td colspan='2' >
		        Following are the details from Contact Us
		    </td>
		</tr>
		   
		<tr><td style='width:155px'>Full Name:</td><td style='font-weight:normal'>".$name_contact."</td></tr>  
		<tr><td>Email Id:</td><td style='font-weight:normal'>".$email."</td></tr>  
		<tr><td>Mobile No:</td><td style='font-weight:normal'>".$phone."</td></tr> 
<tr><td>Subject:</td><td style='font-weight:normal'>".$subject."</td></tr> 
		 
		<tr><td>Message:</td><td style='font-weight:normal'>".$message."</td></tr> </table>";
		 
	 
	 
		$toemailid ="mail@athena-logistics.com";
		$subjecttosend ="athena-logistics.com :: Quick Contact";
		$messagetosent = $body;
		$sendtoname = "info";
		
		 
		if(intval($response->success) !== 1) {			
			echo"<script>alert('Oops You are spammer!');window.history.go(-1);</script>";
		} else {

			if(sendemail($toemailid,$subject,$messagetosent,$sendtoname)){
				echo"<script>alert('Mail Sent Sucussfully.');  window.location.href='https://www.athena-logistics.com/new/index.php';</script>";
			}else{
				echo"<script>alert('Mail not Sent Sucussfully, Please try again!');  window.history.go(-1);</script>";
			}
		}
	}
	
	?>