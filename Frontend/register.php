<?php
// Start session for messages
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register | Eco Point</title>
  <style>
    body {
      background-color: #fff;
      color: #145A32;
      font-family: "Poppins", sans-serif;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    header {
      background-color: #145A32;
      padding: 20px;
      text-align: center;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }

    .logo {
      color: white;
      font-size: 30px;
      font-weight: 600;
    }

    .register-section {
      flex-grow: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px 20px;
      position: relative;
    }

    .register-section::before {
      content: "";
      position: absolute;
      width: 600px;
      height: 400px;
      background-color: #A9DFBF;
      border-radius: 20px;
      box-shadow: 0 0 60px rgba(169, 223, 191, 0.6);
      z-index: 0;
    }

    .register-box {
      position: relative;
      z-index: 1;
      background-color: #E9F7EF;
      border-radius: 12px;
      padding: 40px 50px;
      width: 400px;
      max-width: 90%;
      text-align: center;
      color: #145A32;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
      animation: fadeIn 1s ease-in-out;
    }

    h2 {
      margin-bottom: 20px;
    }

    .error {
      color: red;
      font-weight: 600;
      background: #f9d6d5;
      padding: 10px;
      border-radius: 6px;
      margin-bottom: 10px;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    input {
      padding: 10px;
      border: 1px solid #58D68D;
      border-radius: 8px;
      font-size: 16px;
      transition: 0.3s;
    }

    input:focus {
      border-color: #27AE60;
      outline: none;
      box-shadow: 0 0 5px rgba(39, 174, 96, 0.5);
    }

    button {
      background-color: #145A32;
      color: white;
      border: none;
      padding: 12px;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      background-color: #0E3D21;
    }

    p {
      margin-top: 10px;
      font-size: 14px;
    }

    a {
      color: #0B5345;
      font-weight: 600;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
    }

    footer {
      background-color: #145A32;
      text-align: center;
      padding: 15px;
      color: white;
      font-size: 14px;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>

<body>
  <header>
    <h1 class="logo">Eco Point 🌿</h1>
  </header>

  <section class="register-section">
    <div class="register-box">
      <h2>Create Account</h2>

      <?php if (isset($_GET['error']) && $_GET['error'] === 'exists') { ?>
        <p class="error">⚠️ Email already registered.</p>
      <?php } ?>

      <form action="../Backend/register.php" method="POST">
        <input type="text" name="name" placeholder="Full Name" required />
        <input type="email" name="email" placeholder="Email Address" required />
        <input type="password" name="password" placeholder="Password" required />
        <button type="submit">Register</button>
        <p>Already have an account? <a href="login.php">Login</a></p>
      </form>
    </div>
  </section>

  <footer>
    <p>© 2025 Eco Point | Green Habit Tracker</p>
  </footer>
</body>
</html>
