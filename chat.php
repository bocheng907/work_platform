<?php
session_start();
include("db.php");
if(!isset($_SESSION['username'])){ header("Location: login.php"); exit; }

$username = $_SESSION['username'];
$role = $_SESSION['role'];
$pid = $_GET['pid'];
?>

<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>聊天室</title></head>
<body>
<h2>💬 專案 #<?php echo $pid; ?> 聊天室</h2>
<a href="<?php echo $role=='client'?'dashboard_client.php':'dashboard_worker.php'; ?>">⬅ 返回</a>
<hr>

<form method="POST">
  訊息內容：<br>
  <textarea name="content" required></textarea><br>
  <button type="submit" name="send">送出</button>
</form>

<?php
if(isset($_POST['send'])){
  $content = $_POST['content'];
  $conn->query("INSERT INTO messages (project_id, sender, content) VALUES ($pid,'$username','$content')");
  echo "<p>✅ 已發送。</p>";
}
?>

<hr>
<h3>📜 聊天紀錄</h3>
<table border="1" cellpadding="5">
<tr><th>發送者</th><th>內容</th><th>時間</th></tr>
<?php
$res = $conn->query("SELECT * FROM messages WHERE project_id=$pid ORDER BY send_time ASC");
while($row = $res->fetch_assoc()){
  echo "<tr><td>{$row['sender']}</td><td>{$row['content']}</td><td>{$row['send_time']}</td></tr>";
}
?>
</table>
</body>
</html>
