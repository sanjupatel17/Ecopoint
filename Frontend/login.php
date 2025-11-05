<?php
session_start();

// If user already logged in, redirect to index.php
if (isset($_SESSION['user_id'])) {
  header("Location: index.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Eco Point</title>
  <style>
    /* Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      background-color: #ffffff;
      color: #145A32;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* Header */
    header {
      background-color: #145A32;
      color: #fff;
      text-align: center;
      padding: 20px 0;
      font-size: 28px;
      font-weight: 600;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }

    /* Login container */
    .login-section {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
      overflow: hidden;
    }

    /* Glowing animation background */
    .login-section::before {
      content: "";
      position: absolute;
      width: 600px;
      height: 400px;
      background-color: #A9DFBF;
      border-radius: 30px;
      box-shadow: 0 0 60px rgba(169, 223, 191, 0.7);
      animation: pulse 3s infinite alternate;
      z-index: 0;
    }

    @keyframes pulse {
      from { transform: scale(1); opacity: 0.8; }
      to { transform: scale(1.1); opacity: 1; }
    }

    .login-card {
      position: relative;
      z-index: 1;
      background-color: #E9F7EF;
      padding: 40px 50px;
      border-radius: 16px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
      text-align: center;
      width: 380px;
      max-width: 90%;
      animation: fadeIn 1s ease-in-out;
    }

    .login-card h2 {
      margin-bottom: 25px;
      color: #145A32;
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
      box-shadow: 0 0 6px rgba(39, 174, 96, 0.5);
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
      font-size: 14px;
      color: #145A32;
      margin-top: 8px;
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
      color: white;
      text-align: center;
      padding: 15px;
      font-size: 14px;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(25px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 480px) {
      header {
        font-size: 22px;
        padding: 15px;
      }
      .login-card {
        padding: 30px;
        width: 90%;
      }
      .login-section::before {
        width: 90%;
        height: 300px;
      }
    }
  </style>
</head>

<body>
  <?php if (isset($_GET['registered'])): ?>
  <div style="text-align:center; background:#d4edda; color:#155724; padding:10px; border-radius:5px; margin-bottom:15px;">
    ✅ Registration successful! Please log in.
  </div>
<?php endif; ?>

  <header>Eco Point 🌿</header>

  <section class="login-section">
    <div class="login-card">
      <h2>Login to Eco Point</h2>
      <form action="../Backend/login.php" method="POST">
        <input type="email" name="email" placeholder="Enter your email" required>
        <input type="password" name="password" placeholder="Enter your password" required>
        <button type="submit">Login</button>

        <?php
        if (isset($_GET['error'])) {
          echo "<p style='color:red; margin-top:10px;'>Invalid email or password!</p>";
        }
        ?>
      </form>
      <p>Don't have an account? <a href="register.php">Register here</a></p>
    </div>
  </section>

  <footer>
    <p>© 2025 Eco Point | Green Habit Tracker</p>
  </footer>
</body>
</html>
