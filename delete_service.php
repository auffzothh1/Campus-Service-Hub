<?php
include 'protect.php';
include 'db.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}

$id = $_GET['id'];

if ($id) {
    $stmt = $conn->prepare("DELETE FROM services WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4 text-center shadow-sm border-0">
            <div class="mb-3">
                <i class="fas fa-trash-alt fa-3x text-danger"></i>
            </div>
            <h3 class="fw-bold">Service Deleted</h3>
            <p class="text-muted">Service ID <?php echo htmlspecialchars($id); ?> has been successfully removed from the system.</p>
            
            <hr class="my-4">
            
            <div class="card bg-light p-3 mb-4">
                <h5 class="fw-bold mb-3 text-start">Quick Search</h5>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" id="search" class="form-control" placeholder="Search other services...">
                </div>
                <div id="result" class="mt-3 text-start"></div>
            </div>

            <a href="dashboard.php" class="btn btn-primary w-100 fw-bold">Return to Dashboard</a>
        </div>
    </div>
</div>

<script>
document.getElementById("search").addEventListener("keyup", function(){
    let query = this.value;
    if(query.length > 0) {
        fetch("search_ajax.php?q=" + query)
        .then(res => res.text())
        .then(data => {
            document.getElementById("result").innerHTML = data;
        });
    } else {
        document.getElementById("result").innerHTML = "";
    }
});
</script>

<?php include 'footer.php'; ?>