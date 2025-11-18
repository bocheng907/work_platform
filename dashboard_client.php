<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
global $username, $role;
include("db.php");

$username = isset($_SESSION['username']) ? trim($_SESSION['username']) : '';
$role = isset($_SESSION['role']) ? $_SESSION['role'] : '';

if(empty($username) || $role != 'client'){
  header("Location: login.php");
  exit;
}

$conn->autocommit(TRUE);
?>

<!DOCTYPE html>
<html lang="zh-Hant">
<head>
<meta charset="utf-8">
<title>委託人後台</title>
<style>
  body {font-family: "Poppins", "Microsoft JhengHei", sans-serif; margin: 0; padding: 0;
    background: linear-gradient(180deg, #f5f8ff 0%, #eaf2ff 100%); color: #1a237e;}
  header {background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.05); padding: 20px 60px;
    display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 100;}
  header h1 { font-size: 22px; font-weight: 700; color: #0d47a1; margin: 0; }
  header nav a { text-decoration: none; color: #0d47a1; margin-left: 25px; font-weight: 600; transition: 0.2s; }
  header nav a:hover { color: #1565c0; }
  .hero { background: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
    height: 280px; display: flex; align-items: center; justify-content: center; color: white; text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
    font-size: 36px; font-weight: 700; letter-spacing: 1px; }
  .container { width: 90%; max-width: 1000px; margin: 40px auto; background: #fff; padding: 40px 60px; border-radius: 16px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.05); }
  h2 { color: #0d47a1; font-size: 22px; margin-bottom: 10px; }
  h3 { color: #1565c0; margin-top: 40px; }
  a { color: #1976d2; font-weight: 600; text-decoration: none; }
  a:hover { color: #0d47a1; }
  hr { border: none; height: 2px; background-color: #e3f2fd; margin: 25px 0; }
  form input, form textarea, form button, form select {
    width: 100%; margin: 8px 0 14px; padding: 12px 14px;
    border: 1px solid #cfd8dc; border-radius: 8px; font-size: 15px; box-sizing: border-box;
  }
  form textarea { resize: vertical; min-height: 80px; }
  form button {
    background-color: #1976d2; color: white; border: none;
    font-size: 16px; font-weight: 600; border-radius: 8px;
    cursor: pointer; transition: 0.3s;
  }
  form button:hover { background-color: #0d47a1; }
  table { border-collapse: collapse; width: 100%; margin-top: 10px; }
  th, td { border: 1px solid #e0e0e0; text-align: center; padding: 12px; }
  th { background-color: #e3f2fd; color: #0d47a1; font-weight: 700; }
  tr:nth-child(even) { background-color: #fafafa; }
  .msg { font-weight: bold; margin-top: 10px; }
  .success { color: #2e7d32; }
  .error { color: #c62828; }
  .status { font-weight: bold; padding: 4px 10px; border-radius: 8px; color: white; }
  .open { background: #0288d1; } .bidding { background: #fbc02d; } .accepted { background: #7cb342; }
  .submitted { background: #f57c00; } .completed { background: #2e7d32; } .rejected { background: #c62828; } .unset { background: #b0bec5; }
</style>
</head>

<body>
  <header>
    <h1>🌊 Work Platform</h1>
    <nav>
      <a href="history.php">歷史紀錄</a>
      <a href="logout.php">登出</a>
    </nav>
  </header>

  <div class="hero">委託人後台管理系統</div>

  <div class="container">
    <h2>👩‍💼 歡迎回來，<?php echo htmlspecialchars($username); ?>！</h2>
    <p style="color:#00796b;font-weight:bold;">Debug：目前帳號 = "<?php echo $username; ?>"</p>
    <hr>

    <h3>➕ 新增委託專案</h3>
    <form method="POST">
      專案名稱：<input type="text" name="title" required><br>
      專案描述：<textarea name="description" required></textarea><br>
      預算金額：<input type="number" name="budget" required><br>

      指定接案人（可留空代表公開）：
      <select name="assigned_worker">
        <option value="">不指定（公開給所有接案人）</option>
        <?php
          $workers = $conn->query("SELECT username FROM users WHERE role='worker'");
          while($w = $workers->fetch_assoc()){
            echo "<option value='{$w['username']}'>{$w['username']}</option>";
          }
        ?>
      </select><br>

      <button type="submit" name="add">建立專案</button>
    </form>

    <?php
    if(isset($_POST['add'])){
      $t = trim($_POST['title']);
      $d = trim($_POST['description']);
      $b = intval($_POST['budget']);
      $aw = $_POST['assigned_worker'];
      $sql = "INSERT INTO projects (title, description, budget, client, assigned_worker, status)
              VALUES ('$t', '$d', '$b', '$username', " . ($aw ? "'$aw'" : "NULL") . ", 'open')";
      if($conn->query($sql)){
        echo "<p class='msg success'>✅ 專案建立成功！</p>";
        echo "<meta http-equiv='refresh' content='1'>";
      } else {
        echo "<p class='msg error'>❌ 錯誤: {$conn->error}</p>";
      }
    }
    ?>

    <hr>
    <h3>📂 我的專案</h3>
    <table>
      <tr><th>名稱</th><th>描述</th><th>預算</th><th>指定對象</th><th>狀態</th><th>動作</th></tr>

      <?php
      $res = $conn->query("SELECT * FROM projects WHERE client='$username' ORDER BY id DESC");
      if(!$res || $res->num_rows == 0){
        echo "<tr><td colspan='6'>目前沒有專案。</td></tr>";
      } else {
        while($row = $res->fetch_assoc()){

          switch($row['status']){
            case 'open': $statusText='公開中'; break;
            case 'bidding': $statusText='報價中'; break;
            case 'accepted': $statusText='已接受'; break;
            case 'submitted': $statusText='已提交（等待審核）'; break;
            case 'completed': $statusText='已完成'; break;
            case 'rejected': $statusText='已退件'; break;
            default: $statusText='未設定';
          }

          $statusClass = !empty($row['status']) ? $row['status'] : 'unset';
          $assigned = !empty($row['assigned_worker']) ? $row['assigned_worker'] : '（公開）';

          echo "<tr>
          <td>{$row['title']}</td>
          <td>{$row['description']}</td>
          <td>{$row['budget']}</td>
          <td>{$assigned}</td>
          <td><span class='status {$statusClass}'>{$statusText}</span></td>
          <td>";

          echo "<a href='bids.php?pid={$row['id']}'>查看報價</a>";

          if($row['status']=='submitted'){
            echo " | <a href='?complete={$row['id']}'>✅ 確認結案</a> |
                  <a href='?reject={$row['id']}'>❌ 退回修改</a>";
          } elseif($row['status']=='accepted'){
            echo " | <a href='?complete={$row['id']}'>✅ 結案</a> |
                  <a href='?reject={$row['id']}'>❌ 退件</a>";
          }

          echo "</td></tr>";
        }
      }
      ?>
    </table>

    <?php
    if(isset($_GET['complete']) || isset($_GET['reject'])){
        $id = isset($_GET['complete']) ? intval($_GET['complete']) : intval($_GET['reject']);
        $newStatus = isset($_GET['complete']) ? 'completed' : 'rejected';
        $sql = "UPDATE projects SET status='$newStatus' WHERE id='$id' AND client='$username'";
        $update = $conn->query($sql);
        $conn->commit();

        echo "<hr><p style='font-weight:bold;'>Debug SQL：$sql</p>";

        if($update){
            if($conn->affected_rows > 0){
                echo "<p class='msg success'>✅ 專案 (ID=$id) 已成功更新為 {$newStatus}。</p>";
                echo "<meta http-equiv='refresh' content='1'>";
            } else {
                echo "<p class='msg error'>⚠️ 找不到符合條件的專案（id=$id, client=$username）。</p>";
            }
        } else {
            echo "<p class='msg error'>❌ SQL 錯誤：{$conn->error}</p>";
        }
    }
    ?>
  </div>
</body>
</html>
















