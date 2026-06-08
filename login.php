<?php
	session_start();

	if (isset($_SESSION['loggedIn'])) {
		header('Location: index.php');
		exit();
	}

	require_once('inc/config/constants.php');
	require_once('inc/config/db.php');
	require_once('inc/header.html');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Warehouse System</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Anton&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: url('assets/img/warehouse-background-pzkv8y7kvdmmnyej.jpg') no-repeat center center/cover;
      color: white;
      padding-top: 80px;
    }

    h1.typing {
      font-family: 'Anton', sans-serif;
      text-align: center;
      font-size: 2rem;
      color: #98c8e2;
      white-space: nowrap;
      overflow: hidden;
      width: 0;
      animation: typing 3s steps(30, end) forwards;
	  margin-left: 600px;
    }

    @keyframes typing {
      from { width: 0; }
      to { width: 30ch; }
    }

    .container {
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
      flex-direction: column;
    }

    .card {
      background-color: rgba(0, 0, 0, 0.8);
      border-radius: 8px;
      width: 100%;
      max-width: 450px;
      padding: 20px;
      margin: 20px 0;
    }

    .card-header {
      font-size: 1.5rem;
      margin-bottom: 15px;
      border-bottom: 1px solid #444;
      padding-bottom: 10px;
    }

    label {
      font-weight: bold;
    }

    input.form-control {
      width: 100%;
      padding: 10px;
      margin: 8px 0 16px;
      border-radius: 4px;
      border: none;
    }

    .btn {
      padding: 10px 16px;
      border: none;
      border-radius: 4px;
      margin-right: 8px;
      cursor: pointer;
      font-weight: bold;
    }

    .btn-primary { background-color: #007bff; color: white; }
    .btn-success { background-color: #28a745; color: white; }
    .btn-warning { background-color: #ffc107; color: black; }
    .btn-clear { background-color: #ccc; }

    @media (max-width: 600px) {
      h1.typing {
        font-size: 1.4rem;
		margin-left: 40px;
      }

      .card {
        width: 90%;
        padding: 15px;
      }

      .btn {
        width: 100%;
        margin-bottom: 10px;
      }
    }
  </style>
</head>
<body>

<h1 class="typing">Warehouse Management System</h1>

<?php
$action = isset($_GET['action']) ? $_GET['action'] : '';
if ($action === 'register') {
?>
  <div class="container">
    <div class="card">
      <div class="card-header">Register</div>
      <div class="card-body">
        <form>
          <div id="registerMessage"></div>
          <label for="registerFullName">Name*</label>
          <input type="text" class="form-control" id="registerFullName" name="registerFullName">

          <label for="registerUsername">Username*</label>
          <input type="email" class="form-control" id="registerUsername" name="registerUsername">

          <label for="registerPassword1">Password*</label>
          <input type="password" class="form-control" id="registerPassword1" name="registerPassword1">

          <label for="registerPassword2">Re-enter Password*</label>
          <input type="password" class="form-control" id="registerPassword2" name="registerPassword2">

          <a href="login.php" class="btn btn-primary">Login</a>
          <button type="button" id="register" class="btn btn-success">Register</button>
          <a href="login.php?action=resetPassword" class="btn btn-warning">Reset Password</a>
          <button type="reset" class="btn btn-clear">Clear</button>
        </form>
      </div>
    </div>
  </div>
<?php
	require 'inc/footer.php';
	echo '</body></html>';
	exit();
} elseif ($action === 'resetPassword') {
?>
  <div class="container">
    <div class="card">
      <div class="card-header">Reset Password</div>
      <div class="card-body">
        <form>
          <div id="resetPasswordMessage"></div>
          <label for="resetPasswordUsername">Username</label>
          <input type="text" class="form-control" id="resetPasswordUsername" name="resetPasswordUsername">

          <label for="resetPasswordPassword1">New Password</label>
          <input type="password" class="form-control" id="resetPasswordPassword1" name="resetPasswordPassword1">

          <label for="resetPasswordPassword2">Confirm Password</label>
          <input type="password" class="form-control" id="resetPasswordPassword2" name="resetPasswordPassword2">

          <a href="login.php" class="btn btn-primary">Login</a>
          <a href="login.php?action=register" class="btn btn-success">Register</a>
          <button type="button" id="resetPasswordButton" class="btn btn-warning">Reset Password</button>
          <button type="reset" class="btn btn-clear">Clear</button>
        </form>
      </div>
    </div>
  </div>
<?php
	require 'inc/footer.php';
	echo '</body></html>';
	exit();
}
?>

<!-- Default Login Form -->
<div class="container">
  <div class="card">
    <div class="card-header">Login</div>
    <div class="card-body">
      <form>
        <div id="loginMessage"></div>
        <label for="loginUsername">Username</label>
        <input type="text" class="form-control" id="loginUsername" name="loginUsername">

        <label for="loginPassword">Password</label>
        <input type="password" class="form-control" id="loginPassword" name="loginPassword">

        <button type="button" id="login" class="btn btn-primary">Login</button>
        <a href="login.php?action=register" class="btn btn-success">Register</a>
        <a href="login.php?action=resetPassword" class="btn btn-warning">Reset Password</a>
        <!-- <button type="reset" class="btn btn-clear">Clear</button> -->
      </form>
    </div>
  </div>
</div>

<?php require 'inc/footer.php'; ?>
</body>
</html>
