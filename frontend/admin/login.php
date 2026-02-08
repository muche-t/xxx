<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>
  <style>
    body {
       font-family: Arial, sans-serif; 
       margin: 50px;
     }
    form {
       max-width: 300px; 
       margin: auto; 
       padding: 20px; 
       border: 1px solid #ccc; 
       background: #f9f9f9; 
      }
    input { 
      width: 100%; 
      padding: 10px; 
      margin: 10px 0; 
    }
    button { 
      padding: 10px; 
      background: #007bff; 
      color: white; border: none; 
      cursor: pointer; }
    button:hover { 
      background: #0056b3; 
    }
  </style>
</head>
<body>
  <h2 style="text-align:center;">Admin Login</h2>
  <form action="login.php" method="POST">
    <label>Email:</label>
    <input type="email" name="email" required>
    <button type="submit">Login</button>
  </form>
</body>
</html>
