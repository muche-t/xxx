<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Restaurants</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body { font-family: Arial, sans-serif; margin: 30px; background: #f4f4f4; }
    h1 { text-align: center; margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; background: #fff; box-shadow: 0 0 5px rgba(0,0,0,0.1); }
    th, td { padding: 12px; border: 1px solid #ccc; text-align: left; vertical-align: middle; }
    th { background: #333; color: white; }
    .actions button { padding: 6px 10px; border: none; border-radius: 4px; cursor: pointer; margin-right: 5px; }
    .edit-btn { background-color: #007bff; color: white; }
    .delete-btn { background-color: #dc3545; color: white; }
    .view-link { color: #28a745; font-weight: bold; text-decoration: none; }
    .restaurant-image { max-width: 80px; max-height: 80px; border-radius: 4px; }
  </style>
</head>
<body>

<h1>Manage Restaurants</h1>

<table>
  <thead>
    <tr>
      <th>Name</th>
      <th>Location</th>
      <th>Description</th>
      <th>Type</th>
      <th>Admin</th>
      <th>Image</th>
      <th>Links</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody id="restaurant-table-body">
    <!-- Restaurants will be populated here -->
  </tbody>
</table>

<script>
const tableBody = document.getElementById('restaurant-table-body');

// Fetch all restaurants from backend
async function fetchRestaurants() {
  try {
    const res = await fetch('../../backend/restaurant/restaurant.php?action=list');
    const restaurants = await res.json();
    tableBody.innerHTML = '';

    restaurants.forEach(r => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>${r.r_name || ''}</td>
        <td>${r.r_address || ''}</td>
        <td>${r.r_description || ''}</td>
        <td>${r.t_name || ''}</td>
        <td>${r.admin_uname || ''}</td>
        <td>${r.r_image ? `<img src="../../backend/restaurant/${r.r_image}" class="restaurant-image">` : ''}</td>
        <td><a href="../user/resturant"${encodeURIComponent(r.r_name)}.php" class="view-link">View</a></td>
        <td class="actions">
          <button class="edit-btn" data-id="${r.r_id}"><i class="fas fa-edit"></i> Edit</button>
          <button class="delete-btn" data-id="${r.r_id}"><i class="fas fa-trash"></i> Delete</button>
        </td>
      `;
      tableBody.appendChild(tr);
    });

    // Add event listeners for delete
    document.querySelectorAll('.delete-btn').forEach(btn => {
      btn.addEventListener('click', deleteRestaurant);
    });

    // Add event listeners for edit
    document.querySelectorAll('.edit-btn').forEach(btn => {
      btn.addEventListener('click', editRestaurant);
    });

  } catch (err) {
    console.error('Error fetching restaurants:', err);
    alert('Failed to load restaurants.');
  }
}

// Delete restaurant
async function deleteRestaurant(e) {
  const r_id = e.target.dataset.id;
  if (!confirm('Delete this restaurant?')) return;

  try {
    const formData = new FormData();
    formData.append('r_id', r_id);

    const res = await fetch('../../backend/restaurant/restaurant.php?action=delete', {
      method: 'POST',
      body: formData
    });
    const result = await res.json();
    if (res.ok) {
      alert(result.message);
      fetchRestaurants();
    } else {
      alert(result.error || 'Failed to delete');
    }
  } catch (err) {
    console.error(err);
    alert('Error deleting restaurant');
  }
}

// Edit restaurant (basic prompt example)
async function editRestaurant(e) {
  const r_id = e.target.dataset.id;
  const newName = prompt('Enter new restaurant name:');
  if (!newName) return;

  const formData = new FormData();
  formData.append('r_id', r_id);
  formData.append('r_name', newName);

  try {
    const res = await fetch('../../backend/restaurant/restaurant.php?action=update', {
      method: 'POST',
      body: formData
    });
    const result = await res.json();
    if (res.ok) {
      alert(result.message || 'Updated');
      fetchRestaurants();
    } else {
      alert(result.error || 'Failed to update');
    }
  } catch (err) {
    console.error(err);
    alert('Error updating restaurant');
  }
}

// Initial fetch
fetchRestaurants();
</script>

</body>
</html>
