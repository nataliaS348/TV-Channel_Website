<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TV Channel Admin Panel</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
        .nav { background:rgb(157, 190, 217); padding: 10px; margin-bottom: 20px; border-color:rgb(251, 243, 195); border: 1px;}
        .nav a { color: white; text-decoration: none; margin-right: 15px; font-family: 'Times New Roman', Times, serif; font-size: 17px;}
        .nav a:hover { text-decoration: underline; }
        .content { padding: 10px; }
        .error { color: red; padding: 10px; background: #ffe6e6; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="nav">
        <a href="index.php?page=admin">Dashboard</a>
        <a href="index.php?page=admin&admin_page=shows">Shows</a>
        <a href="index.php?page=admin&admin_page=schedule">Schedule</a>
        <a href="index.php?page=admin&admin_page=users">Users</a>
        <a href="index.php?page=admin&admin_page=logout" style="float: right;">Logout</a>
    </div>
    <div class="content"> 