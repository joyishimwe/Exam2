
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Dashboard</title></head>
<body>
  <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_firstname']); ?></h1>
  <p>This is a placeholder dashboard.</p>
  <p><a href="index.php">Home</a></p>
</body>
</html>