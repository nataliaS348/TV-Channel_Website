<?php
// Get some basic stats
$query = "SELECT COUNT(*) as total FROM shows";
$result = mysqli_query($conn, $query);
$shows_count = mysqli_fetch_assoc($result)['total'];

$query = "SELECT COUNT(*) as total FROM users";
$result = mysqli_query($conn, $query);
$users_count = mysqli_fetch_assoc($result)['total'];

$query = "SELECT COUNT(*) as total FROM schedule WHERE date = CURDATE()";
$result = mysqli_query($conn, $query);
$today_shows = mysqli_fetch_assoc($result)['total'];
?>


<h1 style="font-family: 'Times New Roman', Times, serif; color: rgb(14, 30, 179);">Admin Dashboard</h1>

<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 20px;">
    <div style="background: #f0f0f0; padding: 20px; border-radius: 5px;">
        <h3 style="color:rgb(216, 197, 21); font-family:'Times New Roman', Times, serif; font-size: 23px; justify-self:center;">Total Shows</h3>
        <p style="font-size: 24px; justify-self:center;"><?php echo $shows_count; ?></p>
    </div>
    
    <div style="background: #f0f0f0; padding: 20px; border-radius: 5px;">
        <h3 style="color:rgb(216, 197, 21); font-family:'Times New Roman', Times, serif; font-size: 23px; justify-self:center;">Total Users</h3>
        <p style="font-size: 24px; justify-self:center;"><?php echo $users_count; ?></p>
    </div>
    
    <div style="background: #f0f0f0; padding: 20px; border-radius: 5px;">
        <h3 style="color:rgb(216, 197, 21); font-family:'Times New Roman', Times, serif; font-size: 23px; justify-self:center;">Today's Shows</h3>
        <p style="font-size: 24px; justify-self:center;"><?php echo $today_shows; ?></p>
    </div>
</div>

<div style="margin-top: 30px;">
    <h1 class="quickLinks" style="font-family: 'Times New Roman', Times, serif; color: rgb(14, 30, 179);">Quick Links</h1>
    <ul>
        <li><button class="btn"><a href="index.php?page=admin&admin_page=add_show" style="font-family: 'Times New Roman', Times, serif; font-size: 15px">Add New Show</a></button></li>
        <li><button class="btn"><a href="index.php?page=admin&admin_page=add_schedule" style="font-family: 'Times New Roman', Times, serif; font-size: 15px">Add Show to Schedule</a></button></li>
        <li><button class="btn"><a href="index.php?page=admin&admin_page=add_user" style="font-family: 'Times New Roman', Times, serif; font-size: 15px">Add New User</a></button></li>
        
    </ul>
</div>