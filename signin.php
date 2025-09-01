<?php
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $pass = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt = $conn->prepare("INSERT INTO users (fullname, email, phone, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $phone, $pass);
    $stmt->execute();
    echo "User Registered. <a href='login.php'>Login here</a>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sign Up</title>

  <link rel="stylesheet" href="assets/css/bootstrap.min.css">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />

  <style>
    body {
      background-color: #f6efff;
      font-family: 'Segoe UI', sans-serif;
    }

    .navbar {
      background-color: #fff;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }

       .boxy{
      position: relative;
      top: 100px;  
    }

    .btn-signup {
      background-color: #8000ff;
      color: #fff;
      font-weight: 500;
      border-radius: 8px;
      padding: 6px 16px;
    }

    .signup-card {
      background-color: #fff;
      border-radius: 12px;
      padding: 40px;
      max-width: 500px;
      margin: auto;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    }

    .form-control {
      border-radius: 6px;
    }

    .btn-register {
      background-color: #8000ff;
      color: white;
      font-weight: 600;
      border-radius: 8px;
    }

    .agreement-text {
      font-size: 0.75rem;
      text-align: center;
      margin-top: 10px;
    }

    @media (max-width: 576px) {
      .signup-card {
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


  <div class="container  justify-content-center align-items-center min-vh-100 boxy">
    <div class="signup-card">
      <h3 class="fw-bold mb-1">Sign Up</h3>
      <p class="text-muted">Already Registered? <a href="login.php" class="text-primary fw-semibold">Login</a> here</p>



 
      <form  method="POST">
        <div class="mb-3">
          <label for="fullname" class="form-label">Full Name</label>
          <input type="text"  name="fullname" class="form-control" id="fullname" placeholder="Enter your user name">
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">E-mail Id</label>
          <div class="input-group">
            <input type="email" name="email" class="form-control" id="email" placeholder="Enter your Email">
            <span class="input-group-text bg-white" onclick="toggleVisibility('email', 'emailIcon')">
              <i class="bi bi-eye-slash" id="emailIcon"></i>
            </span>
          </div>
        </div>

        <div class="mb-3">
          <label for="phone" class="form-label">Phone Number</label>
          <input type="tel" name="phone" class="form-control" id="phone" placeholder="Enter your Phone Number">
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <div class="input-group">
            <input type="password"  name="password" class="form-control" id="password" placeholder="Enter your Password">
            <span class="input-group-text bg-white" onclick="toggleVisibility('password', 'passwordIcon')">
              <i class="bi bi-eye-slash" id="passwordIcon"></i>
            </span>
          </div>
        </div>

        <button type="submit" class="btn btn-register w-100 py-2 fw-bold">Register Now</button>
        <p class="agreement-text mt-3">
          By clicking Register, you agree to the Terms and <br> Conditions & Privacy Policy
        </p>
      </form>
    </div>
  </div>

  <!-- JavaScript -->
  <script>
    function toggleVisibility(inputId, iconId) {
      const input = document.getElementById(inputId);
      const icon = document.getElementById(iconId);

      if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
      } else {
        input.type = "password";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
      }
    }
  </script>

 
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
