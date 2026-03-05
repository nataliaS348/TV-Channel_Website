<?php
if (!isset($_GET['id'])) {
    header('Location: index.php?page=admin&admin_page=shows');
    exit();
}

$id = (int)$_GET['id'];
$query = "SELECT * FROM shows WHERE id = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header('Location: index.php?page=admin&admin_page=shows');
    exit();
}

$show = mysqli_fetch_assoc($result);

// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = clean($_POST['title']);
    $description = clean($_POST['description']);
    $genre = clean($_POST['genre']);
    $rating = (float)$_POST['rating'];
    $featured = isset($_POST['featured']) ? 1 : 0;
    
    // Handle image upload
    $image = $show['image']; // Keep existing image by default
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/shows/";
        $file_extension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
        $new_filename = uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $new_filename;
        
        // Check if image file is a actual image
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check !== false) {
            // Upload file
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                // Delete old image if it exists
                if (!empty($show['image']) && file_exists($show['image'])) {
                    unlink($show['image']);
                }
                $image = $target_file;
            }
        }
    }
    
    // Update database
    $query = "UPDATE shows SET 
              title = '$title', 
              description = '$description', 
              genre = '$genre', 
              rating = $rating, 
              image = '$image', 
              featured = $featured 
              WHERE id = $id";
    
    if (mysqli_query($conn, $query)) {
        // Log activity
        $user_id = $_SESSION['user_id'];
        $action = "Updated show: $title";
        mysqli_query($conn, "INSERT INTO activity_log (user_id, action) VALUES ($user_id, '$action')");
        
        // Redirect to shows page
        header('Location: index.php?page=admin&admin_page=shows&message=Show updated successfully');
        exit();
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<h2 style="font-family: 'Times New Roman', Times, serif; color: rgb(14, 30, 179);">Edit Show</h2>

<?php if (isset($error)): ?>
    <div class="error"><?php echo $error; ?></div>
<?php endif; ?>

<form method="POST" action="" enctype="multipart/form-data" class="admin-form">
    <div class="form-group">
        <label for="title" style="font-family: 'Times New Roman', Times, serif; color:  #9169c8; font-size: 17px;">Title</label>
        <input type="text" id="title" name="title" value="<?php echo $show['title']; ?>" required>
    </div>
    
    <div class="form-group">
        <label for="description" style="font-family: 'Times New Roman', Times, serif; color:  #9169c8; font-size: 17px;">Description</label>
        <textarea id="description" name="description" rows="5" required><?php echo $show['description']; ?></textarea>
    </div>
    
    <div class="form-group">
        <label for="genre" style="font-family: 'Times New Roman', Times, serif; color:  #9169c8; font-size: 17px;">Genre</label>
        <input type="text" id="genre" name="genre" value="<?php echo $show['genre']; ?>" required>
    </div>
    
    <div class="form-group">
        <label for="rating" style="font-family: 'Times New Roman', Times, serif; color:  #9169c8; font-size: 17px;">Rating (0-10)</label>
        <input type="number" id="rating" name="rating" min="0" max="10" step="0.1" value="<?php echo $show['rating']; ?>" required>
    </div>
    
    <div class="form-group">
        <label for="image" style="font-family: 'Times New Roman', Times, serif; color:  #9169c8; font-size: 17px;">Image</label>
        <?php if (!empty($show['image'])): ?>
            <div class="current-image">
                <img src="<?php echo $show['image']; ?>" alt="<?php echo $show['title']; ?>" width="100">
                <p>Current image</p>
            </div>
        <?php endif; ?>
        <input type="file" id="image" name="image" accept="image/*">
        <small>Leave empty to keep current image</small>
    </div>
    
    <div class="form-group checkbox">
        <input type="checkbox" id="featured" name="featured" <?php echo $show['featured'] ? 'checked' : ''; ?>>
        <label for="featured" style="font-family: 'Times New Roman', Times, serif; color:  #9169c8; font-size: 17px;">Featured Show</label>
    </div>
    
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Update Show</button>
        <button class="btn"><a href="index.php?page=admin&admin_page=shows">Cancel</a></button>
    </div>
</form>