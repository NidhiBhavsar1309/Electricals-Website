<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$id = (int)($_GET['id'] ?? 0);

if(!$id){
    die("Blog ID missing");
}

$result = mysqli_query($conn, "SELECT * FROM blogs WHERE id=$id");
$blog = mysqli_fetch_assoc($result);

if(!$blog){
    die("Blog not found");
}

if(isset($_POST['update_blog'])){

    $title = mysqli_real_escape_string($conn, $_POST['blog_title']);
    $content = mysqli_real_escape_string($conn, $_POST['blog_content']);

    $blog_image = $blog['image'];

    if(isset($_FILES['blog_image']) && $_FILES['blog_image']['error'] == 0){
        $blog_image = time().'_'.basename($_FILES['blog_image']['name']);
        move_uploaded_file($_FILES['blog_image']['tmp_name'], "../uploads/".$blog_image);
    }

    $update = "UPDATE blogs SET
                title='$title',
                content='$content',
                image='$blog_image'
               WHERE id=$id";

    mysqli_query($conn, $update);

    header("Location: blogs.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Blog</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">

<style>
/* === Same CSS as brand_edit.php === */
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

        <h2>Edit Blog</h2>

        <form method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label class="form-label">Blog Title</label>
                <input type="text" 
                       name="blog_title" 
                       class="form-control"
                       value="<?= htmlspecialchars($blog['title']); ?>" 
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Content</label>
                <textarea name="blog_content" class="form-control" rows="6" required><?= htmlspecialchars($blog['content']); ?></textarea>
            </div>

            <?php if(!empty($blog['image'])): ?>
            <div class="current-image">
                <label class="form-label">Current Image</label><br>
                <img src="../uploads/<?= $blog['image']; ?>" alt="Blog Image">
            </div>
            <?php endif; ?>

            <div class="mb-4">
                <label class="form-label">Change Image</label>
                <input type="file" name="blog_image" class="form-control">
            </div>

            <div class="d-flex">
                <a href="blogs.php" class="btn btn-secondary">Back</a>
                <button type="submit" name="update_blog" class="btn btn-primary">
                    Update Blog
                </button>
            </div>

        </form>

    </div>
</div>

</body>
</html>