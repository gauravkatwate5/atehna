<?php
// Include database connection
require_once __DIR__ . '/../config/db.php';

// Fetch view counts for all blogs
$blogs_data = [
    'blog1' => ['title' => 'Exploring the Future of Logistics', 'date' => 'October 2025'],
    'blog2' => ['title' => '5 Ways to Improve Supply Chain Management', 'date' => 'September 2025']
];

$view_counts = [];
foreach ($blogs_data as $page_id => $blog_info) {
    $query = "SELECT view_count FROM page_views WHERE page_id = '$page_id'";
    $result = $conn->query($query);
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $view_counts[$page_id] = $row['view_count'];
    } else {
        $view_counts[$page_id] = 0;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Blogs | Athena Global Logistics</title>
<meta name="robots" content="index, follow">
<link rel="shortcut icon" type="image/x-icon" href="assets/imgs/fav.png">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php include 'classes/links.php'?>
<style>
  .ft-blog-feed-img img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 8px;
  }
  .ft-blog-feed-text h3 {
    font-size: 18px;
    font-weight: 600;
    color: #222;
  }
  .ft-blog-feed-text p {
    color: #555;
  }
  .ft-service-details-section {
    padding: 60px 0;
  }
</style>
</head>

<body>
<!-- Scroll to top -->
<div class="up"> 
  <a href="#" class="scrollup text-center"><i class="fas fa-chevron-up"></i></a> 
</div>

<?php include 'includes/top.php'?>

<!-- Breadcrumb -->
<section id="ft-breadcrumb" class="ft-breadcrumb-section position-relative"> 
  <span class="background_overlay"></span> 
  <span class="design-shape position-absolute"></span>
  <div class="container">
    <div class="ft-breadcrumb-content headline text-center position-relative">
      <h2>Blogs</h2>
      <div class="ft-breadcrumb-list ul-li">
        <ul>
          <li><a href="index.php">Home</a></li>
          <li>Resources</li>
          <li>Blogs</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- Blog Section -->
<section id="ft-service-details" class="ft-service-details-section page-padding">
  <div class="container">
    <div class="ft-service-details-content">
      <div class="row">

        <!-- Blog 1 -->
        <div class="col-lg-6 mb-4">
          <div class="ft-blog-news-feed-innerbox wow fadeInUp row m-0" data-wow-delay="200ms" data-wow-duration="1500ms">
            <div class="ft-blog-feed-img col-lg-5">
              <img src="assets/imgs/blogs/blog1.jpg" alt="Exploring the Future of Logistics">
            </div>
            <div class="ft-blog-feed-text headline pera-content col-lg-7">
              <h3>Exploring the Future of Logistics</h3>
              <div style="display: flex; gap: 20px; align-items: center; margin: 8px 0 12px 0; font-size: 13px; color: #777;">
                <span>
                  🕒 October 2025
                </span>
                <span style="border-left: 1px solid #ddd; padding-left: 20px; display: flex; align-items: center; gap: 6px;">
                  <i class="far fa-eye" style="color: #f22728;"></i>
                  <strong style="color: #222;"><?php echo $view_counts['blog1']; ?></strong>
                </span>
              </div>
              <p>
                Technology is transforming the logistics sector through automation...
                <br>
                <a href="blog1.php" target="_blank" style="color:#990000">read more &raquo;</a>
              </p>
            </div>
          </div>
        </div>

        <!-- Blog 2 -->
        <div class="col-lg-6 mb-4">
          <div class="ft-blog-news-feed-innerbox wow fadeInUp row m-0" data-wow-delay="400ms" data-wow-duration="1500ms">
            <div class="ft-blog-feed-img col-lg-5">
              <img src="assets/imgs/blogs/blog2.jpg" alt="5 Ways to Improve Supply Chain Management">
            </div>
            <div class="ft-blog-feed-text headline pera-content col-lg-7">
              <h3>5 Ways to Improve Supply Chain Management</h3>
              <div style="display: flex; gap: 20px; align-items: center; margin: 8px 0 12px 0; font-size: 13px; color: #777;">
                <span>
                  🕒 September 2025
                </span>
                <span style="border-left: 1px solid #ddd; padding-left: 20px; display: flex; align-items: center; gap: 6px;">
                  <i class="far fa-eye" style="color: #f22728;"></i>
                  <strong style="color: #222;"><?php echo $view_counts['blog2']; ?></strong>
                </span>
              </div>
              <p>
                Effective supply chain management requires visibility...
                <br>
                <a href="blog2.php" target="_blank" style="color:#990000">read more &raquo;</a>
              </p>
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
