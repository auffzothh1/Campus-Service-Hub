<?php
include 'protect.php';
include 'db.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}

include 'header.php';

$message = "";

if (isset($_POST['add'])) {
    $title = htmlspecialchars(mysqli_real_escape_string($conn, $_POST['title']));
    $desc = htmlspecialchars(mysqli_real_escape_string($conn, $_POST['desc']));
    $price = $_POST['price'];

    $img = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    $size = $_FILES['image']['size'];
    $ext = strtolower(pathinfo($img, PATHINFO_EXTENSION));
    
    $allowed = array("jpg", "jpeg", "png");

    if (!in_array($ext, $allowed)) {
        $message = "<div class='alert alert-danger'>Invalid format! Only JPG, JPEG & PNG are allowed.</div>";
    } elseif ($size > 2000000) {
        $message = "<div class='alert alert-danger'>File too large! Maximum size is 2MB.</div>";
    } else {
        $new_img_name = time() . "_" . $img;

        if (move_uploaded_file($tmp, "uploads/" . $new_img_name)) {
            $stmt = $conn->prepare("INSERT INTO services(user_id, title, description, price, image) VALUES (?,?,?,?,?)");
            $stmt->bind_param("issds", $_SESSION['user_id'], $title, $desc, $price, $new_img_name);
            
            if ($stmt->execute()) {
                $message = "<div class='alert alert-success'>Service published successfully!</div>";
            } else {
                $message = "<div class='alert alert-danger'>Database error.</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>Failed to upload image.</div>";
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-7">
        <?php echo $message; ?>

        <div class="card p-4 shadow-sm border-0">
            <h3 class="fw-bold mb-4 text-primary">Post a New Service <span class="badge bg-secondary fs-6">Admin Only</span></h3>
            
            <form method="POST" enctype="multipart/form-data" id="serviceForm">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Service Title</label>
                    <input name="title" id="title" class="form-control" placeholder="e.g. Laptop Repair" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea name="desc" class="form-control" rows="4" placeholder="Tell us about your service..."></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Price (RM)</label>
                        <input type="number" name="price" step="0.01" class="form-control" placeholder="0.00" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Service Image (JPG/PNG)</label>
                        <input type="file" name="image" id="image" class="form-control" required>
                        <small class="text-muted">Max size: 2MB</small>
                    </div>
                </div>

                <div class="mt-3">
                    <button name="add" class="btn btn-primary px-5 py-2 fw-bold shadow">Publish Service</button>
                    <a href="dashboard.php" class="btn btn-light ms-2">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('serviceForm').onsubmit = function(e) {
    let imgInput = document.getElementById('image');
    let filePath = imgInput.value;
    let allowedExtensions = /(\.jpg|\.jpeg|\.png)$/i;

    if (!allowedExtensions.exec(filePath)) {
        alert('Please select a file in .jpg, .jpeg, or .png format only.');
        imgInput.value = '';
        e.preventDefault();
        return false;
    }
}
</script>

<?php include 'footer.php'; ?>