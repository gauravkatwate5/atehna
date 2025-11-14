<?php
// Include database connection
require_once __DIR__ . '/../config/db.php';

// Page identifier
$page_id = 'blog1';
$page_title = 'Exploring the Future of Logistics';

// Create blog_comments table if it doesn't exist
$table_check = "CREATE TABLE IF NOT EXISTS blog_comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    blog_id VARCHAR(50) NOT NULL,
    parent_id INT DEFAULT NULL,
    author_name VARCHAR(100) NOT NULL,
    author_email VARCHAR(100),
    comment_text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(20) DEFAULT 'approved',
    FOREIGN KEY (parent_id) REFERENCES blog_comments(id) ON DELETE CASCADE,
    INDEX (blog_id),
    INDEX (parent_id)
)";

if (!$conn->query($table_check)) {
    error_log("Failed to create blog_comments table: " . $conn->error);
}

// Increment view count for this page
$increment_query = "INSERT INTO page_views (page_id, page_title, view_count) 
                   VALUES ('$page_id', '$page_title', 1)
                   ON DUPLICATE KEY UPDATE 
                   view_count = view_count + 1";

if (!$conn->query($increment_query)) {
    error_log("Failed to update page views: " . $conn->error);
}

// Get current view count
$view_count = 0;
$get_count = "SELECT view_count FROM page_views WHERE page_id = '$page_id'";
$result = $conn->query($get_count);
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $view_count = $row['view_count'];
}

// Handle comment submission
$comment_success = '';
$comment_error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_comment'])) {
    $author_name = trim($_POST['author_name'] ?? '');
    $author_email = trim($_POST['author_email'] ?? '');
    $comment_text = trim($_POST['comment_text'] ?? '');
    $parent_id = intval($_POST['parent_id'] ?? 0);
    
    if (empty($author_name) || empty($comment_text)) {
        $comment_error = 'Name and comment are required!';
    } else {
        $parent_id_sql = ($parent_id > 0) ? $parent_id : 'NULL';
        $insert_comment = "INSERT INTO blog_comments (blog_id, parent_id, author_name, author_email, comment_text) 
                          VALUES ('$page_id', $parent_id_sql, '$author_name', '$author_email', '$comment_text')";
        
        if ($conn->query($insert_comment)) {
            $comment_success = 'Comment posted successfully!';
        } else {
            $comment_error = 'Failed to post comment: ' . $conn->error;
        }
    }
}

// Fetch comments and replies
function get_comments_tree($conn, $blog_id, $parent_id = NULL) {
    $parent_condition = ($parent_id === NULL) ? "IS NULL" : "= $parent_id";
    $query = "SELECT * FROM blog_comments 
              WHERE blog_id = '$blog_id' AND parent_id $parent_condition AND status = 'approved'
              ORDER BY created_at DESC";
    $result = $conn->query($query);
    $comments = [];
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $row['replies'] = get_comments_tree($conn, $blog_id, $row['id']);
            $comments[] = $row;
        }
    }
    return $comments;
}

$all_comments = get_comments_tree($conn, $page_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Exploring the Future of Logistics | Athena Global Logistics Network</title>
<meta name="robots" content="index, follow">
<link rel="shortcut icon" type="image/x-icon" href="assets/imgs/fav.png">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php include 'classes/links.php'; ?>
<link rel="stylesheet" href="stylesheets/ekko-lightbox.css">

<style>
  .ft-blog-feed-img img {
    width: 100%;
    height: auto;
    border-radius: 10px;
    margin-bottom: 20px;
  }
  .ft-blog-feed-text h2 {
    color: #222;
    font-weight: 700;
    margin-bottom: 20px;
  }
  .ft-blog-feed-text p {
    color: #555;
    line-height: 1.8;
    font-size: 16px;
  }
  .back-btn {
    margin-bottom: 30px;
  }
  /* Comments Section */
  .comments-section {
    margin-top: 50px;
    padding-top: 30px;
    border-top: 2px solid #f0f0f0;
  }
  .comments-section h3 {
    color: #222;
    font-weight: 700;
    margin-bottom: 30px;
    font-size: 22px;
  }
  .comment-form {
    background: #f9f9f9;
    padding: 25px;
    border-radius: 8px;
    margin-bottom: 40px;
  }
  .comment-form h4 {
    color: #222;
    font-weight: 600;
    margin-bottom: 20px;
    font-size: 16px;
  }
  .form-group {
    margin-bottom: 15px;
  }
  .form-group label {
    display: block;
    color: #555;
    font-weight: 500;
    margin-bottom: 5px;
    font-size: 14px;
  }
  .form-group input,
  .form-group textarea {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    color: #555;
  }
  .form-group textarea {
    resize: vertical;
    min-height: 120px;
  }
  .form-group input:focus,
  .form-group textarea:focus {
    outline: none;
    border-color: #f22728;
    box-shadow: 0 0 0 3px rgba(242, 39, 40, 0.1);
  }
  .btn-submit {
    background-color: #f22728;
    color: white;
    padding: 10px 30px;
    border: none;
    border-radius: 5px;
    font-weight: 600;
    cursor: pointer;
    font-size: 14px;
    transition: 0.3s;
  }
  .btn-submit:hover {
    background-color: #d91f20;
  }
  .alert {
    padding: 12px 15px;
    border-radius: 5px;
    margin-bottom: 20px;
    font-size: 14px;
  }
  .alert-success {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
  }
  .alert-error {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
  }
  /* Comments List */
  .comments-list {
    margin-top: 30px;
  }
  .comment {
    background: #f9f9f9;
    padding: 20px;
    border-left: 4px solid #f22728;
    border-radius: 4px;
    margin-bottom: 20px;
  }
  .comment-author {
    font-weight: 600;
    color: #222;
    font-size: 15px;
    margin-bottom: 5px;
  }
  .comment-date {
    font-size: 12px;
    color: #999;
    margin-bottom: 10px;
  }
  .comment-text {
    color: #555;
    line-height: 1.6;
    font-size: 14px;
    margin-bottom: 10px;
  }
  .reply-btn {
    background-color: #f22728;
    color: white;
    padding: 6px 15px;
    border: none;
    border-radius: 3px;
    font-size: 12px;
    cursor: pointer;
    font-weight: 500;
    transition: 0.3s;
  }
  .reply-btn:hover {
    background-color: #d91f20;
  }
  .reply-form {
    display: none;
    background: #fff;
    padding: 15px;
    border: 1px solid #ddd;
    border-radius: 4px;
    margin-top: 10px;
  }
  .reply-form.show {
    display: block;
  }
  .replies {
    margin-left: 30px;
    margin-top: 20px;
  }
  .reply {
    background: #ffffff;
    border-left: 3px solid #ddd;
    padding: 15px;
    border-radius: 4px;
    margin-bottom: 15px;
  }
  .no-comments {
    color: #999;
    text-align: center;
    padding: 30px;
    font-style: italic;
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
      <h2>Exploring the Future of Logistics</h2>
      <div class="ft-breadcrumb-list ul-li">
        <ul>
          <li><a href="index.php">Home</a></li>
          <li>Blog</li>
          <li>Exploring the Future of Logistics</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- Blog Details -->
<section id="ft-team-page" class="ft-team-page-section page-padding">
  <div class="container">
    <div class="ft-blog-feed-wrapper">
      <div class="ft-blog-feed-img">
        <img src="assets/imgs/blogs/blog1.jpg" alt="Exploring the Future of Logistics">
      </div>

      <div class="ft-blog-feed-text headline pera-content">
        <span class="sub-title text-danger">Blog</span>
        <h2>Exploring the Future of Logistics</h2>
        <div style="display: flex; gap: 30px; align-items: center; margin: 10px 0 20px 0; font-size: 14px; color: #777;">
          <span style="font-size:14px">
            🕒 September 2025
          </span>
          <span style="border-left: 1px solid #ddd; padding-left: 30px; display: flex; align-items: center; gap: 8px;">
            <i class="far fa-eye" style="color: #f22728; font-weight: bold;"></i>
            <strong style="color: #222;"><?php echo $view_count; ?></strong> Views
          </span>
        </div>
        <p>Technology is transforming the logistics sector through automation, AI, and smart tracking systems that enhance efficiency and reduce costs.</p>
      </div>

      <!-- Comments Section -->
      <div class="comments-section">
        <h3>Comments (<?php echo count($all_comments); ?>)</h3>

        <?php if ($comment_success): ?>
          <div class="alert alert-success"><?php echo $comment_success; ?></div>
        <?php endif; ?>
        <?php if ($comment_error): ?>
          <div class="alert alert-error"><?php echo $comment_error; ?></div>
        <?php endif; ?>

        <!-- Comment Form -->
        <div class="comment-form">
          <h4>Leave a Comment</h4>
          <form method="POST">
            <div class="form-group">
              <label for="author_name">Name *</label>
              <input type="text" id="author_name" name="author_name" placeholder="Your Name" required>
            </div>
            <div class="form-group">
              <label for="author_email">Email</label>
              <input type="email" id="author_email" name="author_email" placeholder="Your Email (optional)">
            </div>
            <div class="form-group">
              <label for="comment_text">Comment *</label>
              <textarea id="comment_text" name="comment_text" placeholder="Write your comment here..." required></textarea>
            </div>
            <input type="hidden" name="parent_id" id="parent_id" value="0">
            <button type="submit" name="submit_comment" class="btn-submit">Post Comment</button>
          </form>
        </div>

        <!-- Display Comments -->
        <div class="comments-list">
          <?php if (empty($all_comments)): ?>
            <div class="no-comments">No comments yet. Be the first to comment!</div>
          <?php else: ?>
            <?php foreach ($all_comments as $comment):

              ?>
              <div class="comment">
                <div class="comment-author"><?php echo htmlspecialchars($comment['author_name']); ?></div>
                <div class="comment-date"><?php echo date('F j, Y \a\t g:i A', strtotime($comment['created_at'])); ?></div>
                <div class="comment-text"><?php echo nl2br(htmlspecialchars($comment['comment_text'])); ?></div>
                <?php if(count($comment['replies']) == 0){?>
                <button class="reply-btn" onclick="toggleReplyForm(<?php echo $comment['id']; ?>)">Reply</button>
                <?php } ?>

                <!-- Reply Form -->
                <div class="reply-form" id="reply-form-<?php echo $comment['id']; ?>">
                  <form method="POST">
                    <div class="form-group" style="margin-bottom: 10px;">
                      <input type="text" name="author_name" placeholder="Your Name" required style="margin-bottom: 8px; display: block;">
                      <input type="email" name="author_email" placeholder="Email (optional)" style="margin-bottom: 8px; display: block;">
                      <textarea name="comment_text" placeholder="Write a reply..." style="min-height: 80px; margin-bottom: 8px;"></textarea>
                      <input type="hidden" name="parent_id" value="<?php echo $comment['id']; ?>">
                      <button type="submit" name="submit_comment" class="btn-submit" style="font-size: 12px; padding: 8px 15px;">Post Reply</button>
                      <button type="button" onclick="toggleReplyForm(<?php echo $comment['id']; ?>)" style="background: #999; color: white; padding: 8px 15px; border: none; border-radius: 3px; font-size: 12px; cursor: pointer; margin-left: 5px;">Cancel</button>
                    </div>
                  </form>
                </div>

                <!-- Replies -->
                <?php if (!empty($comment['replies'])): ?>
                  <div class="replies">
                    <?php foreach ($comment['replies'] as $reply): ?>
                      <div class="reply">
                        <div class="comment-author" style="font-size: 14px;"><?php echo htmlspecialchars($reply['author_name']); ?></div>
                        <div class="comment-date"><?php echo date('F j, Y \a\t g:i A', strtotime($reply['created_at'])); ?></div>
                        <div class="comment-text"><?php echo nl2br(htmlspecialchars($reply['comment_text'])); ?></div>
                      </div>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
  function toggleReplyForm(commentId) {
    const form = document.getElementById('reply-form-' + commentId);
    form.classList.toggle('show');
  }
</script>

<?php include 'includes/bottom1.php'; ?>
<?php include 'classes/bottom-links.php'; ?>

</body>
</html>
