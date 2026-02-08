<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resturan Review</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f0f4ff;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .reset-box {
        background: white;
        padding: 25px;
        width: 320px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        text-align: center;
    }

    .reset-box h2 {
        margin-bottom: 20px;
        color: #333;
    }

    .reset-box input {
        width: 100%;
        padding: 12px;
        margin: 8px 0;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 16px;
    }

    .reset-btn {
        width: 100%;
        padding: 12px;
        background: #007bff;
        color: white;
        font-size: 16px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        margin-top: 10px;
    }

    .reset-btn:hover {
        background: #005fcc;
    }
</style>
</head>
<body>

<div class="reset-box">
    <h2>Reset Password</h2>

    <form action="../backend/user/auth.php?reset_password" method="POST">
      


        <input type="password" name="new_password" placeholder="Enter new password" required>
        <input type="password" name="confirm_password" placeholder="Confirm new password" required>

        <button class="reset-btn" type="submit">Reset Password</button>
    </form>
    <div class="login-link">
    <p>back to login page <a href="login.php">login</a></p>
    </div>
</div>

</body>
</html>



