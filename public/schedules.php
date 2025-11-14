<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Tracking - Schedules</title>
<meta name="robots" content="index,  follow">
  <!-- responsive tag -->
<link rel="shortcut icon" type="image/x-icon" href="assets/imgs/fav.png">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php include 'classes/links.php'?>
 <link rel="stylesheet"   href="style.css">

<style>

.fa-arrow-alt-square-right{margin-right:15px; color:#FF0000;margin-top:6px}
</style>
</head>
<body>
<!--<div id="preloader"></div>-->
<div class="up"> <a href="#" class="scrollup text-center"><i class="fas fa-chevron-up"></i></a> </div>
<?php include 'includes/top.php'?>
<section id="ft-breadcrumb" class="ft-breadcrumb-section position-relative"  > <span class="background_overlay"></span> <span class="design-shape position-absolute"></span>
  <div class="container">
    <div class="ft-breadcrumb-content headline text-center position-relative">
      <h2>Ship Schedules

</h2>
      <div class="ft-breadcrumb-list ul-li">
        <ul>
          <li><a href="index.php">Home</a></li>
          <li>Resources</li>
          <li>Ship Schedules

 </li>
        </ul>
      </div>
    </div>
  </div>
</section>
 <div class="flat-row pad-top65px pad-bottom0px" style="padding:100px 0px">
  <div class="container">
    <div class="row">
          <div class="flat-row pad-top65px pad-bottom0px">
  <div class="container">
    <div class="row">
      <div id="schedule" data-filter='{"platform":3630}'></div>
      <script src="https://www.searates.com/schedules/widget"></script>
    </div>
  </div>
</div>
    </div>
  </div>
</div>
<?php include 'includes/bottom1.php'?> 
<script src="https://www.searates.com/platform/filter/"></script>
 

<?php include 'classes/bottom-links.php'?>
 

</body>
</html>
