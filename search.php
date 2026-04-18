<?php 
include 'protect.php'; 
include 'db.php'; 
include 'header.php'; 
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 p-4 mb-4">
            <h3 class="fw-bold text-center mb-3">Search Campus Services</h3>
            
            <div class="input-group mb-3">
                <span class="input-group-text bg-primary text-white"><i class="fas fa-search"></i></span>
                <input type="text" id="search" class="form-control form-control-lg" placeholder="Search by service title...">
            </div>
        </div>

        <div id="result" class="row">
            <div class="text-center text-muted">
                <p>Start typing to see available services...</p>
            </div>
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
        document.getElementById("result").innerHTML = '<div class="text-center text-muted"><p>Start typing to see available services...</p></div>';
    }
});
</script>

<?php include 'footer.php'; ?>