<?php include("db.php"); ?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="utf-8">
  <title>註冊</title>
  <style>
    body {
      margin: 0;
      font-family: "Poppins", "Microsoft JhengHei", sans-serif;
      background: url('https://images.unsplash.com/photo-1484704849700-f032a568e944?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
      background-attachment: fixed;
      color: white;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
    }

    .overlay {
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 20, 0.55);
      backdrop-filter: blur(6px);
    }

    .form-container {
      position: relative;
      z-index: 2;
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 20px;
      padding: 50px 80px;
      text-align: center;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }

    h2 {
      font-size: 28px;
      margin-bottom: 30px;
      letter-spacing: 1px;
      color: #ffffff;
    }

    input, select {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: none;
      border-radius: 6px;
      background: rgba(255,255,255,0.15);
      color: white;
      font-size: 16px;
      outline: none;
    }

    select option {
      color: black;
    }

    button {
      width: 100%;
      padding: 12px;
      background: #00bcd4;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 18px;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      background: #0097a7;
    }

    a {
      color: #00e5ff;
      text-decoration: none;
      font-weight: bold;
    }

    a:hover {
      text-decoration: underline;
    }

    p {
      margin-top: 20px;
      color: #bbdefb;
      font-size: 15px;
    }
  </style>
</head>
<body>
  <div class="overlay"></div>

  <div class="form-container">
    <h2>🚀 註冊帳號</h2>
    <form method="POST">
      <input type="text" name="username" placeholder="使用者名稱" required><br>
      <input type="password" name="password" placeholder="密碼" required><br>
      <select name="role">
        <option value="client">委託人</option>
        <option value="worker">接案人</option>
      </select><br>
      <button type="submit" name="register">註冊</button>
    </form>

    <?php
    if(isset($_POST['register'])){
      $username = $_POST['username'];
      $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
      $role = $_POST['role'];
      $check = $conn->query("SELECT * FROM users WHERE username='$username'");
      if($check->num_rows > 0){
        echo "<p>⚠️ 此帳號已存在，請換一個名稱。</p>";
      } else {
        $sql = "INSERT INTO users (username, password, role) VALUES ('$username','$password','$role')";
        if($conn->query($sql)){
          echo "<p>✅ 註冊成功！<a href='login.php'>前往登入</a></p>";
        } else {
          echo "<p>❌ 註冊失敗：" . $conn->error . "</p>";
        }
      }
    }
    ?>
  </div>
</body>
</html>


