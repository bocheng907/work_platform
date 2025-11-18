<?php include("db.php"); session_start(); ?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="utf-8">
  <title>登入系統</title>
  <style>
    * {
      box-sizing: border-box;
    }
    body {
      font-family: "Microsoft JhengHei", sans-serif;
      margin: 0;
      display: flex;
      height: 100vh;
      overflow: hidden;
    }

    /* 左邊背景區 */
    .left {
      flex: 1;
      background: url('https://images.unsplash.com/photo-1503264116251-35a269479413?auto=format&fit=crop&w=1200&q=80') center/cover no-repeat;
      color: white;
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 80px;
    }
    .left h1 {
      font-size: 48px;
      margin: 0 0 10px;
      font-weight: 800;
      text-shadow: 2px 2px 6px rgba(0,0,0,0.3);
    }
    .left p {
      max-width: 400px;
      font-size: 15px;
      line-height: 1.8;
      opacity: 0.9;
      text-shadow: 1px 1px 4px rgba(0,0,0,0.3);
    }

    /* 右邊登入區 */
    .right {
      flex: 1;
      background-color: #fff;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }
    .login-box {
      width: 340px;
      text-align: center;
    }
    h2 {
      font-size: 30px;
      font-weight: 800;
      color: #222;
      margin-bottom: 30px;
    }
    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 14px;
      margin: 10px 0;
      border: 1px solid #ddd;
      border-radius: 50px;
      font-size: 15px;
      background: #f8f8f8;
      outline: none;
      transition: 0.3s;
    }
    input:focus {
      border-color: #e53935;
      background: #fff;
    }
    button {
      width: 100%;
      padding: 14px;
      background-color: #e53935;
      color: white;
      border: none;
      border-radius: 50px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
      margin-top: 5px;
    }
    button:hover {
      background-color: #c62828;
    }
    .error {
      color: #e53935;
      font-weight: bold;
      margin-top: 10px;
    }
    .bottom-link {
      margin-top: 25px;
      font-size: 14px;
    }
    .bottom-link a {
      color: #222;
      font-weight: bold;
      text-decoration: none;
    }
    .bottom-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <!-- 左邊圖片介紹 -->
  <div class="left">
    <h1>Ignore Alien Orders</h1>
    <p>這是一個登入範例設計，展示了簡潔與現代感的介面結合。妳可以在右側登入進入系統。</p>
  </div>

  <!-- 右邊登入表單 -->
  <div class="right">
    <div class="login-box">
      <h2>登入系統</h2>
      <form method="POST">
        <input type="text" name="username" placeholder="帳號" required><br>
        <input type="password" name="password" placeholder="密碼" required><br>
        <button type="submit" name="login">登入</button>
      </form>

      <?php
      if(isset($_POST['login'])){
        $username = $_POST['username'];
        $password = $_POST['password'];
        $sql = "SELECT * FROM users WHERE username='$username'";
        $result = $conn->query($sql);

        if($result->num_rows > 0){
          $row = $result->fetch_assoc();
          if(password_verify($password, $row['password'])){
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];
            if($row['role'] == 'client'){
              header("Location: dashboard_client.php");
            } else {
              header("Location: dashboard_worker.php");
            }
          } else {
            echo "<div class='error'>❌ 密碼錯誤</div>";
          }
        } else {
          echo "<div class='error'>❌ 帳號不存在</div>";
        }
      }
      ?>
      <div class="bottom-link">
        還沒有帳號嗎？ <a href="register.php">註冊</a>
      </div>
    </div>
  </div>
</body>
</html>



