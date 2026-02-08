<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Users</title>
<style>
    body { font-family: Arial, sans-serif; margin: 30px; background: #f4f4f4; }
    h1 { text-align: center; margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; background: #fff; box-shadow: 0 0 5px rgba(0,0,0,0.1); }
    th, td { padding: 12px; border: 1px solid #ccc; text-align: left; }
    th { background: #333; color: white; }
    .delete-btn { padding: 6px 10px; border: none; border-radius: 4px; cursor: pointer; color: white; background-color: #dc3545; }
</style>
</head>
<body>

<h1>Manage Users</h1>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody id="user-table-body">
        <!-- Users will be populated here by JS -->
    </tbody>
</table>

<script>
const tableBody = document.getElementById('user-table-body');
const apiURL = '../../backend/user/user.php'; // Path to your backend

// Fetch all users and populate the table
async function fetchUsers() {
    try {
        const res = await fetch(apiURL);
        if (!res.ok) throw new Error('Network response not ok');
        const users = await res.json();

        tableBody.innerHTML = '';
        users.forEach(u => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${u.u_id}</td>
                <td>${u.u_uname}</td>
                <td>${u.u_email}</td>
                <td>${u.u_role}</td>
                <td>
                    <button class="delete-btn" data-id="${u.u_id}">Delete</button>
                </td>
            `;
            tableBody.appendChild(tr);
        });

        // Add delete event listeners
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', deleteUser);
        });

    } catch (err) {
        console.error('Error fetching users:', err);
        alert('Failed to load users.');
    }
}

// Delete user
async function deleteUser(e) {
    const u_id = e.target.dataset.id;
    if (!confirm(`Are you sure you want to delete user ID ${u_id}?`)) return;

    try {
        const formData = new FormData();
        formData.append('id', u_id);

        const res = await fetch(`${apiURL}?action=delete`, {
            method: 'POST',
            body: formData
        });

        const result = await res.json();

        if (res.ok && result.message) {
            alert(result.message);
            fetchUsers(); // Refresh the table
        } else {
            alert(result.error || 'Failed to delete user.');
        }

    } catch (err) {
        console.error(err);
        alert('Error deleting user.');
    }
}

// Initial fetch
fetchUsers();
</script>

</body>
</html>
