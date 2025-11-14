<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../vendor/phpmailer/src/Exception.php';
require __DIR__ . '/../vendor/phpmailer/src/PHPMailer.php';
require __DIR__ . '/../vendor/phpmailer/src/SMTP.php';
	if(isset($_POST['btnSubmit'])) {
		$name = str_replace("'", "''", $_POST['name']);
		$email = str_replace("'", "''", $_POST['email']);
		$mobile = str_replace("'", "''", $_POST['mobile']);
		$position = str_replace("'", "''", $_POST['position']);
		$message = str_replace("'", "''", $_POST['message']);
		 
		$scaptcha=  $_POST['g-recaptcha-response'];
		 $ip = $_SERVER['REMOTE_ADDR'];
		 

		$data = array(
			'secret' => "6Lf47IkrAAAAADw5SrLBnQwF4GMrQmMLhptPSNVp",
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

		if(intval($response->success) !== 1 && !isset($_GET['p'])) {				
				echo("<script>alert('Oops You are spammer!')</script>");echo "<script>history.go(-1)</script>";
			} else {
		    
			$strBody="Following are details from Career Form:<br><br>";
			$strBody=$strBody."Name: $name<br>";
			$strBody=$strBody."email: $email<br>";
			$strBody=$strBody."mobile: $mobile<br>";
			$strBody=$strBody."position: $position<br>";
			$strBody=$strBody."message: $message<br>";
			SendEmail($strBody);
			 
				echo("<script>alert('Mail sent successfully. We will get back to you soon')</script>");echo "<script>window.location.href='index.php'</script>";
			 exit;
		}  
	 
	}
	
	function SendEmail($strBody){
	    
        $mail = new PHPMailer($strBody);
        
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'athenalogistics.com@gmail.com';
            $mail->Password   = 'egiq zfoi wijr kdmd'; // App password here
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;
        
            $mail->setFrom('athenalogistics.com@gmail.com', 'mail');
            $mail->addAddress('athenagloballogisticspvtltd@gmail.com');
            $file_tmp  = $_FILES['resume']['tmp_name'];
            $file_name = $_FILES['resume']['name'];
            $mail->AddAttachment($file_tmp, $file_name);
            $mail->isHTML(true);
            $mail->Subject = 'Career Form :: athena-logistics.com';
            $mail->Body    =$strBody;
            //$mail->AltBody = 'This is the plain text message body <br>';
            $mail->isHTML(true);
            $mail->send();
            //echo 'Message has been sent';exit;
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";exit;
        }
	}
?>