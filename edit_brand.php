<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$id = (int)($_GET['id'] ?? 0);

if(!$id){
    die("Brand ID missing");
}

$result = mysqli_query($conn, "SELECT * FROM brands WHERE id=$id");
$brand = mysqli_fetch_assoc($result);

if(!$brand){
    die("Brand not found");
}

$categories = mysqli_query($conn, "SELECT * FROM categories");

if(isset($_POST['update_brand'])){

    $name = mysqli_real_escape_string($conn, $_POST['brand_name']);
    $category_id = (int)$_POST['brand_category'];

    $brand_image = $brand['brand_image'];

    if(isset($_FILES['brand_image']) && $_FILES['brand_image']['error'] == 0){
        $brand_image = time().'_'.basename($_FILES['brand_image']['name']);
        move_uploaded_file($_FILES['brand_image']['tmp_name'], "../uploads/".$brand_image);
    }

    $update = "UPDATE brands SET
                brand_name='$name',
                category_id='$category_id',
                brand_image='$brand_image'
               WHERE id=$id";

    mysqli_query($conn, $update);

    header("Location: brand.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Brand</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #eef2f7;
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
}

.page-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    padding: 15px;
}

.card-box {
    background: #ffffff;
    padding: 35px;
    border-radius: 15px;
    width: 100%;
    max-width: 650px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    box-sizing: border-box;
}

.card-box h2 {
    text-align: center;
    margin-bottom: 25px;
    font-weight: 600;
}

.form-label {
    font-weight: 500;
    margin-bottom: 5px;
    color: #1e3a8a;
}

.form-control {
    border-radius: 8px;
    padding: 10px;
    font-size: 14px;
}

.current-image {
    margin-bottom: 15px;
    text-align: center;
}

.current-image img {
    border-radius: 10px;
    border: 1px solid #ddd;
    padding: 5px;
    max-width: 100%;
    height: auto;
}

.btn-primary {
    background-color: #1e3a8a;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    transition: 0.3s;
}

.btn-primary:hover {
    background-color: #2563eb;
}

.btn-secondary {
    border-radius: 8px;
    padding: 10px 20px;
}

.d-flex {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    justify-content: space-between;
}

@media(max-width:576px){
    .card-box {
        padding: 25px 20px;
    }
    .card-box h2 {
        font-size: 20px;
    }
    .form-control {
        font-size: 13px;
        padding: 8px;
    }
    .btn-primary, .btn-secondary {
        width: 100%;
        padding: 10px;
    }
    .d-flex {
        flex-direction: column;
    }
}
</style>
</head>
<body>

<div class="page-wrapper">
    <div class="card-box">

        <h2>Edit Brand</h2>

        <form method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label class="form-label">Brand Name</label>
                <input type="text" 
                       name="brand_name" 
                       class="form-control"
                       value="<?= htmlspecialchars($brand['brand_name']); ?>" 
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Select Category</label>
                <select name="brand_category" class="form-control" required>
                    <option value="">-- Select Category --</option>
                    <?php while($cat = mysqli_fetch_assoc($categories)): ?>
                        <option value="<?= $cat['id']; ?>"
                            <?= ($cat['id'] == $brand['category_id']) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <?php if(!empty($brand['brand_image'])): ?>
            <div class="current-image">
                <label class="form-label">Current Image</label><br>
                <img src="../uploads/<?= $brand['brand_image']; ?>" alt="Brand Image">
            </div>
            <?php endif; ?>

            <div class="mb-4">
                <label class="form-label">Change Image</label>
                <input type="file" name="brand_image" class="form-control">
            </div>

            <div class="d-flex">
                <a href="brand.php" class="btn btn-secondary">Back</a>
                <button type="submit" name="update_brand" class="btn btn-primary">
                    Update Brand
                </button>
            </div>

        </form>

    </div>
</div>

</body>
</html>