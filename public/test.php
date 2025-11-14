<?php

require __DIR__ . '/../vendor/phpmailer/PHPMailerAutoload.php';

 
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'athenalogistics.com@gmail.com';
    $mail->Password   = 'egiq zfoi wijr kdmd'; // App password here
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->setFrom('athenalogistics.com@gmail.com', 'mail');
    $mail->addAddress('kanchmadhu@gmail.com');

    $mail->isHTML(true);
    $mail->Subject = 'Test Subject';
    $mail->Body    = '<b>This is the HTML message body</b><br><bR>sdfsdf';
    //$mail->AltBody = 'This is the plain text message body <br>';
    $mail->isHTML(true);
    $mail->send();
    echo 'Message has been sent';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}

/*$toEmail="kanchmadhu@gmail.com";
 	 
			$mail = new PHPMailer();
			 $mail->isSMTP();
		 	$mail->Host = "smtp.gmail.com";  // specify main and backup server
        	$mail->Port = 587;	
        	$mail->SMTPAuth = true;     // turn on SMTP authentication
        	$mail->SMTPSecure = "tls"; 
        	$mail->Username = "athenalogistics.com@gmail.com";  // SMTP username
        	$mail->Password = "egiq zfoi wijr kdmd";//athena123456@#@#"; // SMTP
			$mail->SetFrom('athenalogistics.com@gmail.com', 'mail');
			$mail->AddReplyTo('athenalogistics.com@gmail.com', 'mail');

			$mail->AddAddress( $toEmail,"");
			//$mail->SetLanguage("en", 'language/');
			 
			$mail->IsHTML(true);                                  // set email format to HTML
			
			$mail->Subject =  "test test";
			$mail->Body    = "test test etseststs";


			if(!$mail->Send())
			{
			   echo "Message could not be sent. <p>";
			   echo "Mailer Error: " . $mail->ErrorInfo;
			   exit;
			}
			echo $toEmail;*/
/*require __DIR__ . '/../vendor/phpmailer/PHPMailerAutoload.php';
	    $mail = new PHPMailer;
 
			//Tell PHPMailer to use SMTP
			$mail->isSMTP();
			//Enable SMTP debugging
			// 0 = off (for production use)
			// 1 = client messages
			// 2 = client and server messages
			$mail->SMTPDebug =1;
			//Ask for HTML-friendly debug output
			$mail->Debugoutput = 'html';
			//Set the hostname of the mail server
			$mail->Host = 'athena-logistics.com';
			// use
			// $mail->Host = gethostbyname('smtp.gmail.com');
			// if your network does not support SMTP over IPv6
			//Set the SMTP port number - 587 for authenticated TLS, a.k.a. RFC4409 SMTP submission
			$mail->Port = 587;
			//Set the encryption system to use - ssl (deprecated) or tls
	    	$mail->SMTPSecure = 'tls';
			//Whether to use SMTP authentication
			$mail->SMTPAuth = true;
			//Username to use for SMTP authentication - use full email address for gmail
			$mail->Username = "mail@athena-logistics.com";  // SMTP username
			$mail->Password = "5DVk4Woorc;N"; // SMTP password//Set who the message is to be sent from
			$mail->setFrom('mail@athena-logistics.com', 'mail');
			$mail->addAddress('madhuramrakhyani@gmail.com', '');
			//sales@athena-logistics.com
			  
			$mail->Subject ="test";
			$mail->msgHTML("tes");
			//Replace the plain text body with one created manually
			 
	    	if(!$mail->Send())
    		{
    		   //echo "Message could not be sent. <p>";
    		  // echo "Mailer Error: " . $mail->ErrorInfo;
    		   exit;
    		}
			  
			  echo "sent";
			 
	    */
	  ?>