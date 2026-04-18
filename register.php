<?php
include 'db.php';
include 'header.php'; 

if(isset($_POST['register'])){
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users(name,email,password) VALUES (?,?,?)");
    $stmt->bind_param("sss", $name, $email, $pass);
    
    if($stmt->execute()){
        echo "<div class='alert alert-success mt-3'>Registration successful! <a href='login.php' class='alert-link'>Login here</a></div>";
    } else {
        echo "<div class='alert alert-danger mt-3'>Error: Something went wrong.</div>";
    }
}
?>

<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card shadow border-0">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <h2 class="fw-bold">Create Account</h2>
                    <p class="text-muted">Join the Campus Service community</p>
                </div>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input name="name" class="form-control" placeholder="" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            <input type="email" name="email" class="form-control" placeholder="name@campus.com" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="Min. 8 characters" required>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button name="register" class="btn btn-success btn-lg fw-bold shadow-sm">
                            Register Now
                        </button>
                    </div>
                </form>

                <hr class="my-4">
                
                <div class="text-center">
                    <p class="mb-0 text-muted">Already have an account?</p>
                    <a href="login.php" class="text-decoration-none fw-bold">Login to your account</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>