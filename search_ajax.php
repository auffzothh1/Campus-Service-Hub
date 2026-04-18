<?php
include 'db.php';

$q = $_GET['q'];


$result = $conn->query("SELECT * FROM services WHERE title LIKE '%$q%'");

if($result->num_rows > 0) {
    while($row = $result->fetch_assoc()){
        ?>
        <div class="col-md-6 mb-3">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title fw-bold text-primary"><?php echo htmlspecialchars($row['title']); ?></h5>
                    <p class="card-text text-muted small">RM <?php echo number_format($row['price'], 2); ?></p>
                    <a href="dashboard.php" class="btn btn-sm btn-outline-primary">View in Dashboard</a>
                </div>
            </div>
        </div>
        <?php
    }
} else {
    echo '<div class="text-center text-danger w-100">No services found for "' . htmlspecialchars($q) . '"</div>';
}
?>