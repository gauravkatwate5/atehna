<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Newsletter | Athena Global Logistics Network</title>
<meta name="robots" content="index, follow">
<link rel="shortcut icon" type="image/x-icon" href="assets/imgs/fav.png">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php include 'classes/links.php'; ?>
<link rel="stylesheet" href="stylesheets/ekko-lightbox.css">

<style>
  .img-container {
    margin: 0;
    padding: 0;
    line-height: 0; /* Removes white space between images */
    overflow-x: hidden;
  }

  .newsletter-img {
    display: block;
    width: 90%;
    max-width: 90%;
    height: auto;
    margin: 0;
    padding: 0;
    transform: translateX(6%);
  }

  /* Mobile responsive fix */
  @media (max-width: 768px) {
    .newsletter-img {
      width: 100%;
      max-width: 100%;
      transform: none;
    }
  }

  .page-padding {
    padding: 50px 0px;
}
</style>
</head>

<body>
<!-- Scroll to top -->
<div class="up">
  <a href="#" class="scrollup text-center"><i class="fas fa-chevron-up"></i></a>
</div>

<?php include 'includes/top.php'; ?>

<!-- Breadcrumb -->
<section id="ft-breadcrumb" class="ft-breadcrumb-section position-relative">
  <span class="background_overlay"></span>
  <span class="design-shape position-absolute"></span>
  <div class="container">
    <div class="ft-breadcrumb-content headline text-center position-relative">
      <h2>Newsletter</h2>
      <div class="ft-breadcrumb-list ul-li">
        <ul>
          <li><a href="index.php">Home</a></li>
          <li>Newsletter</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- Blog Details -->
<section id="ft-team-page" class="ft-team-page-section page-padding">
  <div class="container-fluid px-0"> <!-- Full-width container -->
    <div class="ft-blog-feed-wrapper mt-5">

      <!-- Continuous Image Display -->
      <div class="img-container">
        <img src="assets/newsletter/october_newsletter_issue_1_page_1.png" alt="Newsletter Page 1" class="newsletter-img">
        <img src="assets/newsletter/october_newsletter_issue_1_page_2.png" alt="Newsletter Page 2" class="newsletter-img">
        <img src="assets/newsletter/october_newsletter_issue_1_page_3.png" alt="Newsletter Page 3" class="newsletter-img">
        <img src="assets/newsletter/october_newsletter_issue_1_page_4.png" alt="Newsletter Page 4" class="newsletter-img">
      </div>

    </div>
  </div>
</section>

<?php include 'includes/bottom1.php'; ?>
<?php include 'classes/bottom-links.php'; ?>

</body>
</html>
