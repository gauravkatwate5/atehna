<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Careers</title>
<meta name="robots" content="index,  follow">
  <!-- responsive tag -->
<link rel="shortcut icon" type="image/x-icon" href="assets/imgs/fav.png">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php include 'classes/links.php'?>
<script src='https://www.google.com/recaptcha/api.js'></script>

</head>
<body>
<!--<div id="preloader"></div>-->
<div class="up"> <a href="#" class="scrollup text-center"><i class="fas fa-chevron-up"></i></a> </div>
<?php include 'includes/top.php'?>
<section id="ft-breadcrumb" class="ft-breadcrumb-section position-relative"  > <span class="background_overlay"></span> <span class="design-shape position-absolute"></span>
  <div class="container">
    <div class="ft-breadcrumb-content headline text-center position-relative">
      <h2>Careers</h2>
      <div class="ft-breadcrumb-list ul-li">
        <ul>
          <li><a href="index.php">Home</a></li>
          <li>About AGL </li>
          <li>Careers</li>
        </ul>
      </div>
    </div>
  </div>
</section>
<section id="ft-service-details" class="ft-service-details-section page-padding">
  <div class="container">
    <div class="ft-service-details-content">
       <div id="apply-here" class="rts-make-an-appoinemtn-area career rts-section-gapBottom">
  <div class="container">
    <div class="row align-items-center g-0 bg-appoinment">
      <div class="col-xl-6 col-lg-12 pr--80 pr_md--0 pr_sm--0">
        <!-- appoinment thumbnail area start -->
        <div class="thumbnail appoinment-m-thumb"> <img src="assets/imgs/service-5.jpg" alt="appoinment-area" class="img-responsive"> </div>
        <!-- appoinment thumbnail area end -->
      </div>
      <div class="col-xl-6 col-lg-12">
        <!-- appoinment inner content area start -->
        <div class="ft-contact-page-form-wrapper headline">
          <h3 class="title" style="font-size:25px;"> Apply To Join Our Team </h3>
          <form action="sendemail.php" method="post" enctype="multipart/form-data" class="appoinment-form mt--40">
            <div class="input-half-wrapper">
              <div class="single-input">
                <input type="text" name="name" placeholder="Your Name" required>
              </div>
              <div class="single-input">
                <input type="email" name="email" placeholder="Email Address" required>
              </div>
            </div>
            <div class="input-half-wrapper">
              <div class="single-input phone">
                <input type="number" name="mobile" placeholder="Phone Number" required>
              </div>
              
              <input type="text" name="position" placeholder="Enter Position" required>
              
            </div>
            <div class="input-half-wrapper mt--25 mb--30">
              <div class="single-input file">
                <input type="file" placeholder="" name="resume" required  onchange="validateImageFile(this)" />
              </div>
            </div>
             <div class="col-md-6 col-sm-6 col-xs-12">
                <p class="textarea-block"> </p>
                <div class="g-recaptcha" data-sitekey="6Lf47IkrAAAAAOa_XGwxujqVJjpSCwhDTel6LFxf" style="transform:scale(0.7);transform-origin:0;-webkit-transform:scale(0.7);
transform:scale(0.7);-webkit-transform-origin:0 0;transform-origin:0 0;"></div>
                <p></p>
              </div>
            <textarea class="form-control mb--30" id="message" name="message" placeholder="Your message Here" required=""></textarea>
            <button type="submit" name="btnSubmit" class="rts-btn btn-primary">SUBMIT NOW</button>
          </form>
        </div>
        <!-- appoinment inner content area end -->
      </div>
    </div>
  </div>
</div>
    </div>
  </div>
</section>
 <?php include 'includes/bottom1.php'?>
<?php include 'classes/bottom-links.php'?>
</body>
</html>
<script>
        function validateImageFile(input) {
        // Check if a file is selected
        if (input.files.length === 0) {
            alert("No file selected.");
            return;
        }

        const file = input.files[0];

        // Validate file type (extension)
        var allowedExtensions = /(\.pdf|\.doc|\.docx|\.pdf)$/i;
       
					
        if (file.type !="application/pdf" && file.type !="application/vnd.openxmlformats-officedocument.wordprocessingml.document") {
            alert("Invalid file type. Only PDF, doc, and docx files are allowed.");
            input.value = ''; // Clear the input field
            return;
        }

        // Validate file size (e.g., limit to 5MB)
        const maxSizeMB = 5;
        const maxSizeBytes = maxSizeMB * 1024 * 1024;
        if (file.size > maxSizeBytes) {
            alert(`File size exceeds the limit of ${maxSizeMB}MB.`);
            input.value = ''; // Clear the input field
            return;
        }

        // If all validations pass, you can proceed with further actions,
        // such as displaying a preview or preparing for upload.
        console.log("Image file is valid:", file.name);
    }
</script>