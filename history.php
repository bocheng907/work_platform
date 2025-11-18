<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
include("db.php");

if(!isset($_SESSION['username'])){
    echo "<p>⚠️ 請先登入以查看歷史紀錄。</p>";
    exit;
}

$username = trim($_SESSION['username']);
$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'client';
?>

<!DOCTYPE html>
<html lang="zh-Hant">
<head>
<meta charset="utf-8">
<title>歷史專案紀錄</title>
<style>
  body {
    margin: 0;
    font-family: "Microsoft JhengHei", sans-serif;
    background: linear-gradient(135deg, #e0f7fa 0%, #fff 100%);
    display: flex;
    min-height: 100vh;
  }

  .sidebar {
    width: 240px;
    background: #ffffffcc;
    box-shadow: 2px 0 10px rgba(0,0,0,0.05);
    padding: 30px 20px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }

  .logo {
    text-align: center;
    margin-bottom: 30px;
  }

  .logo h2 {
    color: #00796b;
    font-size: 22px;
    margin-bottom: 5px;
  }

  .menu {
    display: flex;
    flex-direction: column;
    gap: 10px;
  }

  .menu a {
    display: block;
    padding: 10px 15px;
    background: #e0f2f1;
    color: #004d40;
    text-decoration: none;
    border-radius: 8px;
    font-weight: bold;
    transition: 0.3s;
  }

  .menu a:hover {
    background: #80cbc4;
    color: white;
  }

  .content {
    flex: 1;
    padding: 50px;
    background: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
    background-attachment: fixed;
    display: flex;
    justify-content: center;
    align-items: flex-start;
  }

  .card {
    background: rgba(255,255,255,0.95);
    border-radius: 16px;
    padding: 40px 60px;
    width: 80%;
    max-width: 900px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
  }

  h2 {
    color: #004d40;
    font-size: 28px;
    display: flex;
    align-items: center;
    gap: 10px;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 25px;
    background: white;
    border-radius: 10px;
    overflow: hidden;
  }

  th, td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #ddd;
  }

  th {
    background: #b2dfdb;
    color: #004d40;
    font-weight: bold;
  }

  tr:nth-child(even) {
    background-color: #f9f9f9;
  }

  a.download {
    color: #1976d2;
    text-decoration: none;
  }

  a.download:hover {
    text-decoration: underline;
  }

  /* 狀態顏色樣式 */
  .status {
    font-weight: bold;
    padding: 4px 10px;
    border-radius: 8px;
    color: white;
  }
  .open { background: #0288d1; }
  .bidding { background: #fbc02d; }
  .accepted { background: #7cb342; }
  .submitted { background: #f57c00; }
  .completed { background: #2e7d32; }
  .rejected { background: #c62828; }
  .unset { background: #b0bec5; }

  .back {
    display: inline-block;
    margin-top: 15px;
    color: #00796b;
    font-weight: bold;
    text-decoration: none;
  }

  .back:hover {
    text-decoration: underline;
  }
</style>
</head>
<body>
  <div class="sidebar">
    <div>
      <div class="logo">
        <h2>🌿 Work Platform</h2>
        <p>使用者：<?php echo htmlspecialchars($username); ?></p>
      </div>
      <div class="menu">
        <a href="<?php echo $role=='client' ? 'dashboard_client.php' : 'dashboard_worker.php'; ?>">← 返回主頁</a>
        <a href="logout.php">🚪 登出</a>
      </div>
    </div>
    <p style="font-size: 12px; color:#555; text-align:center;">© 2025 Work Platform</p>
  </div>

  <div class="content">
    <div class="card">
      <h2>📜 歷史專案紀錄</h2>
      <hr>

      <p style="color:#00796b;font-weight:bold;">
        Debug：目前角色 = <?php echo $role; ?>，
        帳號 = "<?php echo $username; ?>"
      </p>

      <table>
        <tr>
          <th>專案名稱</th>
          <th>描述</th>
          <th>預算</th>
          <th>狀態</th>
          <th>結案檔案</th>
        </tr>

        <?php
        $query = ($role=='client') 
          ? "SELECT * FROM projects WHERE client='$username' ORDER BY id DESC"
          : "SELECT * FROM projects WHERE worker='$username' ORDER BY id DESC";

        $res = $conn->query($query);

        if(!$res || $res->num_rows == 0){
            echo "<tr><td colspan='5'>目前沒有歷史紀錄。</td></tr>";
        } else {
          while($r = $res->fetch_assoc()){
              $status = trim($r['status']);
              if(empty($status)) { $status = '未設定'; $statusClass = 'unset'; }
              else { $statusClass = $status; }

              // 中文化顯示
              switch($status){
                case 'open': $statusText='開放中'; break;
                case 'bidding': $statusText='投標中'; break;
                case 'accepted': $statusText='已接案'; break;
                case 'submitted': $statusText='已提交'; break;
                case 'completed': $statusText='已結案'; break;
                case 'rejected': $statusText='已退件'; break;
                default: $statusText='未設定';
              }

              echo "<tr>";
              echo "<td>{$r['title']}</td>";
              echo "<td>{$r['description']}</td>";
              echo "<td>{$r['budget']}</td>";
              echo "<td><span class='status {$statusClass}'>{$statusText}</span></td>";

              if(!empty($r['report_file'])){
                  echo "<td><a class='download' href='{$r['report_file']}' target='_blank'>📂 檢視 / 下載</a></td>";
              } else {
                  echo "<td>-</td>";
              }

              echo "</tr>";
          }
        }
        ?>
      </table>
    </div>
  </div>
</body>
</html>





