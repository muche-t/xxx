<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Restaurants</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 30px;
      background: #f4f4f4;
    }
    h1 {
      text-align: center;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0 0 5px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 12px;
      border: 1px solid #ccc;
      text-align: left;
    }
    th {
      background: #333;
      color: white;
    }
    .actions form {
      display: inline;
      margin-right: 5px;
    }
    .actions button {
      padding: 6px 10px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    .edit-btn {
      background-color: #007bff;
      color: white;
    }
    .delete-btn {
      background-color: #dc3545;
      color: white;
    }
    .view-link {
      color: #28a745;
      font-weight: bold;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <h1>Edit Type</h1>

  <table>
    <tr>
      <th>Name</th>
      <th>Location</th>
      <th>Description</th>
      <th>Link</th>
      <th>Actions</th>
    </tr>

    <!-- Example row: replace with dynamic PHP later -->
    <tr>
      <td>Burger Palace</td>
      <td>Addis Ababa</td>
      <td>Best burgers in town</td>
      <td><a href="../user/restaurant/burger.php" class="view-link" target="_blank">View Page</a></td>
      <td class="actions">
        <form action="edit.php" method="POST">
          <input type="hidden" name="id" value="1">
          <button type="submit" class="edit-btn">Edit</button>
        </form>
        <form action="delete.php" method="POST" onsubmit="return confirm('Delete this restaurant?');">
          <input type="hidden" name="id" value="1">
          <button type="submit" class="delete-btn">Delete</button>
        </form>
      </td>
    </tr>

    <!-- Add more rows for pizza.php, dashen.php, etc. -->
  </table>
</body>
</html>
