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
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Latest Blogs | Athena Global Logistics</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #fff; font-family: 'Poppins', sans-serif; }
    .ft-blog-feed-img img { width: 100%; height: 200px; object-fit: cover; border-radius: 6px; }
    .ft-blog-feed-text h3 { font-size: 18px; font-weight: 600; color: #222; }
    .ft-blog-feed-text p { color: #555; }
    .ft-blog-section { padding: 60px 0; }
    .sub-title { color: #990000; font-weight: 600; }
    a { text-decoration: none; }
  </style>
</head>
<body>

<section id="ft-blog" class="ft-blog-section">
  <div class="container">
    <div class="ft-blog-top-content d-flex justify-content-between align-items-end flex-wrap mb-4">
      <div class="ft-section-title headline pera-content">
        <span class="sub-title">Blogs</span>
        <h2>Latest Blogs</h2>
      </div>
      <div class="ft-thx-btn text-center">
        <a class="btn btn-outline-danger" href="blogs.php" target="_blank">Read More</a>
      </div>
    </div>

    <div class="ft-blog-feed-content">
      <div class="row g-4">

        <!-- Left Column (Main Blog) -->
        <div class="col-lg-6">
          <div class="ft-blog-feed-wrapper">
            <div class="ft-blog-news-feed-innerbox">
              <div class="ft-blog-feed-img">
                <img src="assets/imgs/blogs/blog1.jpg" alt="Exploring the Future of Logistics">
              </div>
              <div class="ft-blog-feed-text headline pera-content mt-3">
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
                  <a href="blog1.php" style="color:#990000">read more &raquo;</a>
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Column (Other Blogs) -->
        <div class="col-lg-6">
          <div class="ft-blog-feed-wrapper-2">

            <!-- Blog 2 -->
            <div class="ft-blog-news-feed-innerbox row m-0 mb-3">
              <div class="ft-blog-feed-img col-lg-5">
                <img src="assets/imgs/blogs/blog2.jpg" alt="5 Ways to Improve Supply Chain Management">
              </div>
              <div class="ft-blog-feed-text col-lg-7 headline pera-content">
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
                  <a href="blog2.php" style="color:#990000">read more &raquo;</a>
                </p>
              </div>
            </div>

          </div>
        </div>

      </div>
    </div>
  </div>
</section>

</body>
</html>
