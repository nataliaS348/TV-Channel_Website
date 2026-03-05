<?php
// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = clean($_POST['username']);
    $email = clean($_POST['email']);
    $password = $_POST['password'];
    $role = clean($_POST['role']);
    
    // Check if username already exists
    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result) > 0) {
        $error = "Username already exists";
    } else {
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert into database
        $query = "INSERT INTO users (username, email, password, role) 
                  VALUES ('$username', '$email', '$hashed_password', '$role')";
        
        if (mysqli_query($conn, $query)) {
            // Log activity
            $user_id = $_SESSION['user_id'];
            $action = "Added new user: $username";
            mysqli_query($conn, "INSERT INTO activity_log (user_id, action) VALUES ($user_id, '$action')");
            
            // Redirect to users page
            header('Location: index.php?page=admin&admin_page=users&message=User added successfully');
            exit();
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<h2 style="font-family: 'Times New Roman', Times, serif; color: rgb(14, 30, 179);">Add New User</h2>

<?php if (isset($error)): ?>
    <div class="error"><?php echo $error; ?></div>
<?php endif; ?>

<form method="POST" action="" class="admin-form">
    <div class="form-group">
        <label for="username" style="font-family: 'Times New Roman', Times, serif; color:  #9169c8; font-size: 17px;">Username</label>
        <input type="text" id="username" name="username" required>
    </div>
    
    <div class="form-group">
        <label for="email" style="font-family: 'Times New Roman', Times, serif; color:  #9169c8; font-size: 17px;">Email</label>
        <input type="email" id="email" name="email" required>
    </div>
    
    <div class="form-group">
        <label for="password" style="font-family: 'Times New Roman', Times, serif; color:  #9169c8; font-size: 17px;">Password</label>
        <input type="password" id="password" name="password" required>
    </div>
    
    <div class="form-group">
        <label for="role" style="font-family: 'Times New Roman', Times, serif; color:  #9169c8; font-size: 17px;">Role</label>
        <select id="role" name="role" required>
            <option value="admin">Admin</option>
            <option value="editor">Editor</option>
        </select>
    </div>
    
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Add User</button>
        <button class="btn"><a href="index.php?page=admin&admin_page=users">Cancel</a></button>
    </div>
</form>