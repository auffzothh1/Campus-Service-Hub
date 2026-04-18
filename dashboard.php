<?php
include 'protect.php';
include 'db.php';
include 'header.php';

$result = $conn->query("SELECT services.*, users.name FROM services JOIN users ON services.user_id = users.id");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Available Services</h2>
    <?php if($_SESSION['role'] == 'admin'){ ?>
        <a href="add_service.php">
            
        </a>
    <?php } ?>
</div>

<div class="row">
    <?php while($row = $result->fetch_assoc()){ ?>
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm border-0">
            <img src="uploads/<?php echo $row['image']; ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
            <div class="card-body">
                <h5 class="card-title fw-bold"><?php echo htmlspecialchars($row['title']); ?></h5>
                <span class="badge bg-success mb-2">RM <?php echo number_format($row['price'], 2); ?></span>
                <p class="card-text text-muted small"><?php echo htmlspecialchars($row['description']); ?></p>
                <hr>
                <p class="small"><i class="fas fa-user me-2"></i>By: <?php echo htmlspecialchars($row['name']); ?></p>
                
                <div class="d-grid gap-2 d-md-block">
                    <?php if($_SESSION['role'] == 'admin'){ ?>
                        <a href="edit_service.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning px-3">Edit</a>
                        <a href="delete_service.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger px-3" onclick="return confirm('Pasti padam?')">Delete</a>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
    <?php } ?>
</div>

<?php include 'footer.php'; ?>