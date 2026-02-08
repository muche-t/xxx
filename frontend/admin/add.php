<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add New Restaurant</title>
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
      background: #28a745;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    button:hover {
      background: #218838;
    }
  </style>
</head>
<body>
  <h1>Add Restaurant</h1>
  <form action="../../backend/restaurant/restaurant.php?action=add" 
      method="POST" 
      enctype="multipart/form-data">

    <label>
      Name:
      <input type="text" name="r_name" required>
    </label>

    <label>
      Phone Number:
      <input type="text" name="r_phonenumber1" required>
    </label>

    <label>
      Optional Phone Number:
      <input type="text" name="r_phonumber2">
    </label>

    <label>
      Location:
      <input type="text" name="r_address" required>
    </label>

    <label for="Type">Type:</label>
    <select name="r_type" id="Type" required>
        <option value="">-- Select Type --</option>
        <option value="1">Casual</option>
        <option value="2">Fast Food</option>
        <option value="3">Classic</option>
        <option value="4">Dinner</option>
    </select>

    <label>
      Description:
      <textarea name="r_description" rows="4"></textarea>
    </label>

    <label>
      Image:
      <input type="file" name="r_image">
    </label>

    <button type="submit">Add Restaurant</button>

</form>

</body>
</html>
