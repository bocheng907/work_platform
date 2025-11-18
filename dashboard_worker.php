<?php
// ✅ 確保 session 啟動
if (session_status() == PHP_SESSION_NONE) { session_start(); }
include("db.php");

// ✅ 登入與角色檢查
if(!isset($_SESSION['username']) || $_SESSION['role'] != 'worker'){
  header("Location: login.php");
  exit;
}

$username = $_SESSION['username'];

// ✅ 接受 / 拒絕 指定案件
if(isset($_GET['accept_task'])){
  $pid = intval($_GET['accept_task']);
  $conn->query("UPDATE projects SET worker='$username', status='accepted' WHERE id=$pid AND (assigned_worker='$username' OR assigned_worker IS NULL)");
  echo "<p style='color:green;font-weight:bold;text-align:center;'>✅ 已接受專案 (ID=$pid)</p>";
}
if(isset($_GET['reject_task'])){
  $pid = intval($_GET['reject_task']);
  $conn->query("UPDATE projects SET status='rejected' WHERE id=$pid AND assigned_worker='$username'");
  echo "<p style='color:red;font-weight:bold;text-align:center;'>❌ 已拒絕專案 (ID=$pid)</p>";
}
?>

<!DOCTYPE html>
<html lang="zh-Hant">
<head>
<meta charset="utf-8">
<title>接案人後台</title>
<style>
  body {
    margin: 0;
    font-family: "Poppins", "Microsoft JhengHei", sans-serif;
    background: url('https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
    background-attachment: fixed;
    color: #1a237e;
  }

  header {
    background: rgba(255,255,255,0.9);
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 60px;
    position: sticky;
    top: 0;
    z-index: 100;
    backdrop-filter: blur(10px);
  }

  header h1 {
    font-size: 20px;
    font-weight: 700;
    color: #0d47a1;
    margin: 0;
  }

  header nav a {
    text-decoration: none;
    color: #0d47a1;
    margin-left: 25px;
    font-weight: 600;
    transition: 0.2s;
  }

  header nav a:hover { color: #1565c0; }

  .container {
    width: 90%;
    max-width: 1000px;
    margin: 60px auto;
    background: rgba(255,255,255,0.95);
    padding: 50px 60px;
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.08);
  }

  h2 { color: #0d47a1; font-size: 26px; font-weight: 700; margin-bottom: 10px; }
  h3 { color: #1565c0; margin-top: 40px; }

  a { color: #1976d2; text-decoration: none; font-weight: 600; }
  a:hover { text-decoration: underline; }

  hr { border: none; height: 2px; background-color: #e3f2fd; margin: 25px 0; }

  table {
    border-collapse: collapse;
    width: 100%;
    margin-top: 10px;
    background: #fafafa;
    border-radius: 10px;
    overflow: hidden;
  }

  th, td {
    border: 1px solid #e0e0e0;
    text-align: center;
    padding: 12px;
  }

  th {
    background-color: #e3f2fd;
    color: #0d47a1;
    font-weight: bold;
  }

  tr:nth-child(even) { background-color: #f9f9f9; }
</style>
</head>

<body>
  <header>
    <h1>🧰 接案人後台</h1>
    <nav>
      <a href="history.php">📜 歷史紀錄</a>
      <a href="logout.php">🚪 登出</a>
    </nav>
  </header>

  <div class="container">
    <h2>👨‍🔧 接案人：<?php echo htmlspecialchars($username); ?></h2>
    <hr>

    <h3>📋 可接專案</h3>
    <table>
      <tr><th>專案名稱</th><th>描述</th><th>預算</th><th>狀態</th><th>動作</th></tr>
      <?php
      // ✅ 顯示「公開專案」或「指派給自己」的專案
      $res = $conn->query("
        SELECT * FROM projects
        WHERE status='open'
        AND (assigned_worker IS NULL OR assigned_worker='$username')
      ");
      if($res && $res->num_rows > 0){
        while($r=$res->fetch_assoc()){
          echo "<tr>
          <td>{$r['title']}</td>
          <td>{$r['description']}</td>
          <td>{$r['budget']}</td>
          <td>" . ($r['assigned_worker'] ? "指派給你" : "公開中") . "</td>
          <td>";

          // ✅ 若是被指派的專案，可「接受 / 拒絕」或「報價」
          if($r['assigned_worker'] == $username){
            echo "<a href='?accept_task={$r['id']}'>✅ 接受</a> |
                  <a href='?reject_task={$r['id']}'>❌ 拒絕</a> |
                  <a href='bids.php?pid={$r['id']}'>💰 我要報價</a>";
          } else {
            echo "<a href='bids.php?pid={$r['id']}'>我要報價</a>";
          }

          echo "</td></tr>";
        }
      } else {
        echo "<tr><td colspan='5'>目前沒有可接的專案。</td></tr>";
      }
      ?>
    </table>

    <hr>
    <h3>📦 我接的專案</h3>
    <table>
      <tr><th>名稱</th><th>描述</th><th>預算</th><th>狀態</th><th>動作</th></tr>
      <?php
      $res2 = $conn->query("SELECT * FROM projects WHERE worker='$username'");
      if($res2 && $res2->num_rows > 0){
        while($r=$res2->fetch_assoc()){
          echo "<tr>
          <td>{$r['title']}</td>
          <td>{$r['description']}</td>
          <td>{$r['budget']}</td>
          <td>{$r['status']}</td>
          <td>";
          if($r['status']=='accepted'){
            echo "<a href='upload_report.php?pid={$r['id']}'>上傳結案檔案</a>";
          } elseif($r['status']=='submitted'){
            echo "⏳ 已上傳，等待委託人審核";
          } elseif($r['status']=='completed'){
            echo "✅ 已完成結案";
          } elseif($r['status']=='rejected'){
            echo "❌ 已退件";
          }
          echo "</td></tr>";
        }
      } else {
        echo "<tr><td colspan='5'>目前沒有接案紀錄。</td></tr>";
      }
      ?>
    </table>
  </div>
</body>
</html>





