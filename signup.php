<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name     = $_POST['name'];
  $email    = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

  $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("sss", $name, $email, $password);

  if ($stmt->execute()) {
    header("Location: login.php?success=1");
    exit();
  } else {
    $error = "Error: " . $conn->error;
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Signup | Smart Study Scheduler</title>
  <link rel="stylesheet" href="style.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="d-flex align-items-center justify-content-center vh-100 bg-light">
  <div class="card p-4 shadow-lg" style="max-width: 450px; width: 100%; border-radius: 20px;">
    <div class="text-center mb-4">
      <i class="bi bi-person-plus-fill display-3 text-success"></i>
      <h2 class="fw-bold mt-2">Create Account</h2>
      <p class="text-muted">Join Smart Study Scheduler</p>
    </div>

    <?php if (!empty($error)) echo "<div class='alert alert-danger text-center'>$error</div>"; ?>

    <form method="POST" action="">
      <div class="mb-3 input-group">
        <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
        <input type="text" name="name" class="form-control" placeholder="Full Name" required />
      </div>

      <div class="mb-3 input-group">
        <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
        <input type="email" name="email" class="form-control" placeholder="Email Address" required />
      </div>

      <div class="mb-3 input-group">
        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
        <input type="password" name="password" class="form-control" placeholder="Password" required />
      </div>

      <button type="submit" class="btn btn-success w-100 d-flex align-items-center justify-content-center gap-2">
        <i class="bi bi-person-check-fill"></i> Signup
      </button>
    </form>

    <p class="text-center mt-3">
      Already have an account?
      <a href="login.php" class="text-decoration-none">Login</a>
    </p>
  </div>
</body>

</html>