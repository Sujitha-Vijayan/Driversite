<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $identifier = $_POST['identifier'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=? OR phone=?");
    $stmt->bind_param("ss", $identifier, $identifier);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user['id'];
        header("Location: index.html");
        exit;
    } else {
        echo "Invalid login!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In</title>
</head>
<body>
  
 <link rel="stylesheet" href="assets/css/bootstrap.min.css">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <style>
    body {
      background-color: #f6efff;
      font-family: 'Segoe UI', sans-serif;
    }

    .boxy{
      position: relative;
      top: 90px;
        
    }

    .navbar {
      background-color: #fff;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }

    .btn-signup {
      background-color: #8000ff;
      color: #fff;
      font-weight: 500;
      border-radius: 8px;
      padding: 6px 16px;
    }

    .login-card {
      background-color: #fff;
      border-radius: 12px;
      padding: 55px;
      max-width: 500px;
      margin: auto;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    }

    .form-control {
      border-radius: 10px;
    }

    .btn-login {
      background-color: #8000ff;
      color: white;
      font-weight: 600;
      border-radius: 8px;
    }

    .form-check-label,
    .forgot {
      font-size: 0.9rem;
    }

    .forgot {
      text-decoration: none;
      color: #333;
    }

    .forgot:hover {
      text-decoration: underline;
    }

    @media (max-width: 576px) {
      .login-card {
        padding: 25px;
      }
    }
  </style>
</head>
<body>

  <nav class="navbar navbar-light px-4 py-3">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="#">LOGO</a>
      <a href="#" class="btn btn-signup">Sign up</a>
    </div>
  </nav>


  <div class="container flex justify-content-center align-items-center min-vh-100 boxy">
    <div class="login-card">
      <h2 class="text-center fw-bold mb-2">Welcome !</h2>
      <h4 class="mb-3">Login</h4>
      <p class="text-muted">Already have an Account? <a href="signin.php" class="fw-semibold text-dark">Register</a></p>

      <form    method="POST">
        <div class="mb-2">
          <label for="email" class="form-label">Number / E-mail ID</label>
            <input type="text" class="form-control" name="identifier" id="email" placeholder="Enter your user name" required>
        </div>

        <div class="mb-3">
  <label for="password" class="form-label">Password</label>
  <div class="input-group">
    <input type="password"  name="password"class="form-control" id="password" placeholder="Enter your Password" required>
    <span class="input-group-text bg-white" onclick="togglePassword()">
      <i class="bi bi-eye-slash" id="toggleIcon"></i>
    </span>
  </div>
</div>

        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="form-check">
            <input type="checkbox" class="form-check-input" id="rememberMe">
            <label class="form-check-label" for="rememberMe">Remember me</label>
          </div>
          <a href="#" class="forgot">Forgot Password?</a>
        </div>

        <button type="submit" class="btn btn-login w-100 py-2">Login</button>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
  function togglePassword() {
    const passwordField = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');

    const isPasswordVisible = passwordField.type === 'text';

    passwordField.type = isPasswordVisible ? 'password' : 'text';
    toggleIcon.classList.toggle('bi-eye');
    toggleIcon.classList.toggle('bi-eye-slash');
  }
</script>
</body>
</html>

</body>
</html>