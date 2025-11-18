<?php
session_start();
include("db.php");

if(!isset($_SESSION['username']) || $_SESSION['role'] != 'worker'){
  header("Location: login.php");
  exit;
}

$username = $_SESSION['username'];
$pid = $_GET['pid'];
?>

<!DOCTYPE html>
<html lang="zh-Hant">
<head>
<meta charset="utf-8">
<title>上傳結案檔案</title>
<style>
  body {
    font-family: "Poppins", "Microsoft JhengHei", sans-serif;
    margin: 0;
    background: linear-gradient(135deg, #f1f8ff, #ffffff);
    text-align: center;
  }
  header {
    background: #1565c0;
    color: white;
    padding: 15px 40px;
    text-align: left;
  }
  a {
    color: #1565c0;
    text-decoration: none;
    font-weight: 600;
  }
  a:hover {
    color: #0d47a1;
    text-decoration: underline;
  }
  .container {
    width: 90%;
    max-width: 600px;
    margin: 40px auto;
    background: #fff;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
  }
  h2 {
    color: #0d47a1;
    margin-bottom: 20px;
  }
  input, button {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 15px;
  }
  button {
    background: #1565c0;
    color: white;
    font-weight: bold;
    border: none;
    cursor: pointer;
    transition: 0.3s;
  }
  button:hover {
    background: #0d47a1;
  }
  .msg {
    font-weight: bold;
    margin-top: 15px;
  }
  .success { color: #2e7d32; }
  .error { color: #c62828; }
</style>
</head>

<body>
  <header>
    <a href="dashboard_worker.php" style="color:white;">← 返回接案首頁</a>
  </header>

  <div class="container">
    <h2>📤 上傳結案檔案</h2>
    <form method="POST" enctype="multipart/form-data">
      <label>選擇檔案（PDF / ZIP）：</label>
      <input type="file" name="file" accept=".pdf,.zip" required><br>
      <button type="submit" name="upload">上傳</button>
    </form>

    <?php
    if(isset($_POST['upload'])){
      $fileName = basename($_FILES['file']['name']);
      $temp = $_FILES['file']['tmp_name'];
      $folder = "uploads/" . time() . "_" . $fileName;

      if(move_uploaded_file($temp, $folder)){
        // ✅ 更新專案狀態成 submitted，等待委託人審核
        $conn->query("UPDATE projects SET report_file='$folder', status='submitted' WHERE id=$pid");
        echo "<p class='msg success'>✅ 上傳成功！已送出結案等待審核。</p>";
      } else {
        echo "<p class='msg error'>❌ 上傳失敗，請再試一次。</p>";
      }
    }

    // ✅ 如果該專案已有上傳紀錄
    $check = $conn->query("SELECT report_file, status FROM projects WHERE id=$pid");
    if($check->num_rows > 0){
      $p = $check->fetch_assoc();
      if(!empty($p['report_file'])){
        echo "<hr><p>📁 已上傳檔案：<a href='{$p['report_file']}' target='_blank'>點此下載</a></p>";
        echo "<p>🔹 當前狀態：<b>{$p['status']}</b></p>";
      }
    }
    ?>
  </div>
</body>
</html>

