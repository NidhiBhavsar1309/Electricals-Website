<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$id = (int)($_GET['id'] ?? 0);

$result = mysqli_query($conn, "SELECT * FROM categories WHERE id=$id");
$category = mysqli_fetch_assoc($result);

if(!$category){
    die("Category not found");
}

if(isset($_POST['update_category'])){

    $name = mysqli_real_escape_string($conn, $_POST['category_name']);
    $types = mysqli_real_escape_string($conn, $_POST['types']);
    $applications = mysqli_real_escape_string($conn, $_POST['applications']);
    $why_choose = mysqli_real_escape_string($conn, $_POST['why_choose']);

    $category_image = $category['category_image'];

    if(isset($_FILES['category_image']) && $_FILES['category_image']['error'] == 0){
        $category_image = time().'_'.basename($_FILES['category_image']['name']);
        move_uploaded_file($_FILES['category_image']['tmp_name'], "../uploads/".$category_image);
    }

    $update = "UPDATE categories SET
                name='$name',
                types='$types',
                applications='$applications',
                why_choose='$why_choose',
                category_image='$category_image'
               WHERE id=$id";

    mysqli_query($conn, $update);

    header("Location: categories.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Category</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: #eef2f7;
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
}

/* Page wrapper for centering */
.page-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    padding: 15px;
}

/* Card box */
.card-box {
    background: #ffffff;
    padding: 35px;
    border-radius: 15px;
    width: 100%;
    max-width: 650px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    box-sizing: border-box;
}

/* Headings */
.card-box h2 {
    text-align: center;
    margin-bottom: 25px;
    font-weight: 600;
}

/* Labels and Inputs */
.form-label {
    font-weight: 500;
    margin-bottom: 5px;
    color: #1e3a8a;
}
.form-control, textarea {
    border-radius: 8px;
    padding: 10px;
    width: 100%;
    box-sizing: border-box;
    font-size: 14px;
}
textarea { resize: none; }

/* Current image */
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

/* Buttons */
.btn-primary {
    background-color: #1e3a8a;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    transition: 0.3s;
}
.btn-primary:hover { background-color: #2563eb; }

.btn-secondary {
    border-radius: 8px;
    padding: 10px 20px;
}

/* Flex buttons */
.d-flex { display: flex; flex-wrap: wrap; gap: 10px; justify-content: space-between; }

/* Mobile adjustments */
@media(max-width:576px){
    .card-box {
        padding: 25px 20px;
    }
    .card-box h2 { font-size: 20px; }
    .form-control, textarea { font-size: 13px; padding: 8px; }
    .btn-primary, .btn-secondary { width: 100%; padding: 10px; }
    .d-flex { flex-direction: column; }
}
</style>
</head>
<body>

<div class="page-wrapper">
    <div class="card-box">

        <h2>Edit Category</h2>

        <form method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label class="form-label">Category Name</label>
                <input type="text" name="category_name" 
                class="form-control"
                value="<?= htmlspecialchars($category['name']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Types</label>
                <textarea name="types" class="form-control" rows="3"><?= htmlspecialchars($category['types']); ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Applications</label>
                <textarea name="applications" class="form-control" rows="3"><?= htmlspecialchars($category['applications']); ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Why Choose</label>
                <textarea name="why_choose" class="form-control" rows="3"><?= htmlspecialchars($category['why_choose']); ?></textarea>
            </div>

            <?php if(!empty($category['category_image'])): ?>
            <div class="current-image">
                <label class="form-label">Current Image</label><br>
                <img src="../uploads/<?= $category['category_image']; ?>" alt="Category Image">
            </div>
            <?php endif; ?>

            <div class="mb-4">
                <label class="form-label">Change Image</label>
                <input type="file" name="category_image" class="form-control">
            </div>

            <div class="d-flex">
                <a href="categories.php" class="btn btn-secondary">Back</a>
                <button type="submit" name="update_category" class="btn btn-primary">
                    Update Category
                </button>
            </div>

        </form>

    </div>
</div>

</body>
</html>