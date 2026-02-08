<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Restaurant</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 30px;
    }
    form {
      max-width: 400px;
      padding: 20px;
      border: 1px solid #ccc;
      background: #f9f9f9;
    }
    label {
      display: block;
      margin-bottom: 10px;
    }
    input, textarea {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    button {
      padding: 10px 15px;
      background: #007bff;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    button:hover {
      background: #0056b3;
    }
  </style>
</head>
<body>
  <h1>Edit Restaurant</h1>

  <!-- Example form for editing -->
  <form action="../../backend/restaurant/restaurant.php?action=update" method="POST">
    <!-- Hidden field to carry the restaurant ID -->
    <input type="hidden" name="id" value="1">

    <label>
      Name:
      <input type="text" name="name" value=" " required>
    </label>

    <label>
      Location:
      <input type="text" name="location" value=" ">
    </label>

    <label>
      Description:
      <textarea name="description" rows="4"> </textarea>
    </label>

    <button type="submit">Save Changes</button>
  </form>
</body>
</html>
