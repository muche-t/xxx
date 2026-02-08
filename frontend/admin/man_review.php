<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Reviews</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 30px; background: #f4f4f4; }
    table { width: 100%; border-collapse: collapse; background: #fff; box-shadow: 0 0 5px rgba(0,0,0,0.1); }
    th, td { padding: 12px; border: 1px solid #ccc; text-align: left; vertical-align: middle; }
    th { background: #333; color: white; }
    .delete-btn { background-color: #dc3545; color: white; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer; }
    .review-image { max-width: 80px; max-height: 80px; border-radius: 4px; }
  </style>
</head>
<body>
  <h1>Manage Reviews</h1>

  <table id="reviews-table">
    <thead>
      <tr>
        <th>User</th>
        <th>Restaurant</th>
        <th>Rating</th>
        <th>Comment</th>
        <th>Description</th>
        <th>Image</th>
        <th>Date</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody></tbody>
  </table>

  <script>
    const tableBody = document.querySelector('#reviews-table tbody');

    async function fetchReviews() {
      try {
        const res = await fetch('review.php?action=list');
        const reviews = await res.json();

        tableBody.innerHTML = '';
        reviews.forEach(r => {
          const tr = document.createElement('tr');
          tr.innerHTML = `
            <td>${r.customer_uname || 'Unknown'}</td>
            <td>${r.restaurant_name || 'Unknown'}</td>
            <td>${r.re_reating}</td>
            <td>${r.re_comment}</td>
            <td>${r.re_descrioption || ''}</td>
            <td>${r.re_customerimage ? `<img src="../${r.re_customerimage}" class="review-image">` : ''}</td>
            <td>${r.re_date}</td>
            <td><button class="delete-btn" data-id="${r.re_id}">Delete</button></td>
          `;
          tableBody.appendChild(tr);
        });

        document.querySelectorAll('.delete-btn').forEach(btn => {
          btn.addEventListener('click', deleteReview);
        });
      } catch (err) {
        console.error('Error fetching reviews:', err);
        alert('Failed to load reviews.');
      }
    }

    async function deleteReview(e) {
      const id = e.target.dataset.id;
      if (!confirm('Delete this review?')) return;

      try {
        const formData = new FormData();
        formData.append('re_id', id);

        const res = await fetch('review.php?action=delete', {
          method: 'POST',
          body: formData
        });
        const result = await res.json();
        if (res.ok) {
          alert(result.message);
          fetchReviews();
        } else {
          alert(result.error || 'Failed to delete');
        }
      } catch (err) {
        console.error(err);
        alert('Error deleting review');
      }
    }

    fetchReviews();
  </script>
</body>
</html>
