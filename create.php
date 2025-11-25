<?php
require 'config.php';
if(!isset($_SESSION['user'])){ header("Location: login.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    if ($title !== '' && $content !== '') {
        $stmt = mysqli_prepare($conn, "INSERT INTO posts (title, content, created_at) VALUES (?, ?, NOW())");
        mysqli_stmt_bind_param($stmt, "ss", $title, $content);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        header("Location: index.php");
        exit;
    } else {
        $error = "Please provide title and content.";
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Create Post</title></head>
<body>
<h2>Create Post</h2>
<?php if(!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form method="POST">
    Title:<br><input name="title" required><br><br>
    Content:<br><textarea name="content" rows="6" cols="60" required></textarea><br><br>
    <button type="submit">Create</button>
</form>
</body>
</html>
