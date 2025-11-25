<?php
require 'config.php';
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

// search and pagination variables (optional -- basic)
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$start = ($page - 1) * $limit;

// total count for pagination
$countRes = mysqli_query($conn, "SELECT COUNT(*) AS total FROM posts WHERE title LIKE '%$search%' OR content LIKE '%$search%'");
$rowCount = mysqli_fetch_assoc($countRes);
$total_posts = (int)$rowCount['total'];
$total_pages = ceil($total_posts / $limit);

// posts query
$query = "SELECT * FROM posts WHERE title LIKE '%$search%' OR content LIKE '%$search%' ORDER BY id DESC LIMIT $start, $limit";
$posts = mysqli_query($conn, $query);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Welcome to Dashboard</h1>

<a href="create.php">Create New Post</a> |
<a href="logout.php">Logout</a>

<form method="GET" style="margin-top:10px;">
    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search posts...">
    <button type="submit">Search</button>
</form>

<hr>

<?php while($p = mysqli_fetch_assoc($posts)): ?>
    <div class="post-box">
      <h3><?= htmlspecialchars($p['title']) ?></h3>
      <p><?= nl2br(htmlspecialchars($p['content'])) ?></p>
      <a href="edit.php?id=<?= $p['id'] ?>">Edit</a>
      <a href="delete.php?id=<?= $p['id'] ?>">Delete</a>
    </div>
<?php endwhile; ?>

<div style="margin-top:10px;">
<?php if($page > 1): ?>
    <a href="?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>">Previous</a>
<?php endif; ?>
<?php if($page < $total_pages): ?>
    <a href="?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>">Next</a>
<?php endif; ?>
</div>

</body>
</html>
