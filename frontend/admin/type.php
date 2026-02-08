<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Type Management</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 30px;
      background: #f4f4f4;
    }
    form {
      max-width: 300px;
      padding: 10px;
      border: 1px solid #ccc;
      background: #f9f9f9;
      margin-bottom: 20px;
    }
    label {
      display: block;
      margin-bottom: 10px;
    }
    input {
      width: 100%;
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 3px;
    }
    button {
      padding: 10px 15px;
      background: #007bff;
      color: white;
      border: none;
      border-radius: 3px;
      cursor: pointer;
    }
    button:hover {
      background: #0056b3;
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
    .edit-btn {
      background-color: #28a745;
      color: white;
      margin-right: 5px;
    }
    .delete-btn {
      background-color: #dc3545;
      color: white;
    }
  </style>
</head>
<body>
  <h1>Type Management</h1>

  <!-- Add Type Form -->
  <form action="../../backend/type/type.php?action=add" method="POST">
    <label>
      Type Name:
      <input type="text" name="t_name" required>
    </label>
    <button type="submit">Add Type</button>
  </form>

  <!-- Type List Table -->
  <table>
    <tr>
      <th>Type</th>
      <th>Actions</th>
    </tr>
    <?php
      include "../../backend/config/db.php";

      $res = $conn->query("SELECT t_id, t_name FROM type");
      while ($row = $res->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['t_name']) . "</td>";
        echo "<td>
          <form style='display:inline;' action='../../backend/type/type.php?action=update' method='POST'>
            <input type='hidden' name='t_id' value='{$row['t_id']}'>
            <input type='text' name='t_name' placeholder='New Name'>
            <button type='submit' class='edit-btn'>Edit</button>
          </form>
          <form style='display:inline;' action='../../backend/type/type.php?action=delete' method='POST' onsubmit='return confirm(\"Delete this type?\");'>
            <input type='hidden' name='t_id' value='{$row['t_id']}'>
            <button type='submit' class='delete-btn'>Delete</button>
          </form>
        </td>";
        echo "</tr>";
      }
    ?>
  </table>
</body>
</html>
