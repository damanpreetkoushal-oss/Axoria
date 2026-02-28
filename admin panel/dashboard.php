

<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="dashboard-container">

  <!-- Header -->
  <header class="dashboard-header">
    <h1>Admin Dashboard</h1>
    <a href="logout.php" class="logout-btn">Logout</a>
  </header>

  <!-- Cards -->
  <div class="dashboard-cards">
    <div class="card">
      <h3>Products</h3>
      <p><?= $totalProducts ?></p>
    </div>

    <div class="card">
      <h3>Orders</h3>
      <p><?= $totalOrders ?></p>
    </div>

    <div class="card">
      <h3>Revenue</h3>
      <p>₹<?= $revenue ?></p>
    </div>
  </div>

  <!-- Chart -->
  <div class="chart-box">
    <canvas id="statsChart"></canvas>
  </div>

  <!-- Recent Orders -->
  <div class="table-box">
    <h2>Recent Orders</h2>
    <table>
      <tr>
        <th>ID</th>
        <th>Product</th>
        <th>Price</th>
        <th>Status</th>
      </tr>
      <?php while($row=mysqli_fetch_assoc($orders)){ ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['product_name'] ?></td>
        <td>₹<?= $row['price'] ?></td>
        <td><?= $row['status'] ?></td>
      </tr>
      <?php } ?>
    </table>
  </div>

</div>

<script>
new Chart(document.getElementById("statsChart"), {
  type: 'bar',
  data: {
    labels: ['Products', 'Orders', 'Revenue'],
    datasets: [{
      data: [<?= $totalProducts ?>, <?= $totalOrders ?>, <?= $revenue ?>],
    }]
  }
});
</script>

</body>
</html>