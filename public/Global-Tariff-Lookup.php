<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>INCO Terms</title>
<meta name="robots" content="index,  follow">
<!-- responsive tag -->
<link rel="shortcut icon" type="image/x-icon" href="assets/imgs/fav.png">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php include 'classes/links.php'?>
</head>
<body>
<!--<div id="preloader"></div>-->
<div class="up"> <a href="#" class="scrollup text-center"><i class="fas fa-chevron-up"></i></a> </div>
<?php include 'includes/top.php'?>
<section id="ft-breadcrumb" class="ft-breadcrumb-section position-relative"  style="display:none" > <span class="background_overlay"></span> <span class="design-shape position-absolute"></span>
  <div class="container">
    <div class="ft-breadcrumb-content headline text-center position-relative">
      <h2>Adamftd</h2>
      <div class="ft-breadcrumb-list ul-li">
        <ul>
          <li><a href="index.php">Home</a></li>
          <li>Adamftd</li>
          <li>Global Tariff Lookup</li>
        </ul>
      </div>
    </div>
  </div>
</section>
<section id="ft-service-details" class="ft-service-details-section page-padding">
  <div class="container">
    <div class="ft-service-details-content">
      <div class="row">
  <div style="width: 1200px; height: 1000px; margin:auto;" id="adamftd-embedded-container"></div>
<script defer src="https://adamftd.org/cdn/embed.js"></script>
<script>
window.addEventListener("DOMContentLoaded", function () {
window.adamftd_embedded.load({
apiKey: "3VE3A8bEyqwIz4Ot6NN9B3Atjt6LYCso02PvWJnWdAQ",
affiliateCode: "athenaglpl16",
containerId: "adamftd-embedded-container",
url: "https://adamftd.org/public/tariffs_and_rules"
});
});
</script>
        
      </div>
    </div>
  </div>
</section>
<?php include 'includes/bottom1.php'?>
<?php include 'classes/bottom-links.php'?>
</body>
</html>
