<?php
include 'protect.php';
include 'db.php';
include 'header.php';

$id = $_GET['id'];

if($_SESSION['role']=='admin'){
    $stmt = $conn->prepare("SELECT * FROM services WHERE id=?");
    $stmt->bind_param("i",$id);
}else{
    $stmt = $conn->prepare("SELECT * FROM services WHERE id=? AND user_id=?");
    $stmt->bind_param("ii",$id,$_SESSION['user_id']);
}

$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if(!$data){
    echo "Access denied!";
    exit();
}

if(isset($_POST['update'])){
    $title=$_POST['title'];
    $desc=$_POST['desc'];
    $price=$_POST['price'];

    if($_SESSION['role']=='admin'){
        $stmt=$conn->prepare("UPDATE services SET title=?,description=?,price=? WHERE id=?");
        $stmt->bind_param("ssdi",$title,$desc,$price,$id);
    }else{
        $stmt=$conn->prepare("UPDATE services SET title=?,description=?,price=? WHERE id=? AND user_id=?");
        $stmt->bind_param("ssdii",$title,$desc,$price,$id,$_SESSION['user_id']);
    }

    $stmt->execute();
    echo "Updated!";
}
?>

<div class="card p-4">
<h4 class="mb-3">Edit Service</h4>

<form method="POST">
<input name="title" value="<?php echo $data['title']; ?>" class="form-control mb-3">

<textarea name="desc" class="form-control mb-3"><?php echo $data['description']; ?></textarea>

<input name="price" value="<?php echo $data['price']; ?>" class="form-control mb-3">

<button name="update" class="btn btn-warning w-100">Update</button>
</form>
</div>

<?php include 'footer.php'; ?>