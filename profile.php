<?php 
$sql_home=mysqli_query($con, "select * from home where id_user = '$user'");
$data_home=mysqli_fetch_array($sql_home);
$sql_email=mysqli_query($con, "select * from email where id_user = '$user'");
$data_email=mysqli_fetch_array($sql_email);
$sql_contact = mysqli_query($con, "SELECT * FROM contact WHERE id_user = '$user' LIMIT 1");
$data = [];
$count = 0;

while ($row = mysqli_fetch_assoc($sql_contact)) {
    $data[] = $row;
    $count++;

    if ($count >= 5) break; // limit to 5 items
}
$data_contact=mysqli_fetch_array($sql_contact);
$id = $_GET['id'] ?? null;
if ($id) {
    $result = mysqli_query($con, "SELECT * FROM education WHERE id_education='$id'");
    $data = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="mainstyle.css">
</head>
<body>
    <div class="main">
        <div class="user">
            <h2>Profile</h2><hr><br>
            <div class="row">
                <div class="field">
                    <h3 style="font-weight: 500;font-size: 20px;margin:20;margin-left:0;">Username</h3>   
                </div>
                <div class="field">
                    <h3 style="font-weight: 500;font-size: 20px;margin:20;margin-left:0;"><?php echo $name?></h3>
                </div>
            </div>
            <div class="row">
                <div class="field">
                    <h3 style="font-weight: 500;font-size: 20px;margin:20;margin-left:0;">Name</h3>   
                </div>
                <div class="field">
                    <h3 style="font-weight: 500;font-size: 20px;margin:20;margin-left:0;"><?php echo $data_home['home_name'] ?? $name; ?></h3>
                </div>
            </div>
            <div class="row">
                <div class="field">
                    <h3 style="font-weight: 500;font-size: 20px;margin:20;margin-left:0;">Status</h3>   
                </div>
                <div class="field">
                    <h3 style="font-weight: 500;font-size: 20px;margin:20;margin-left:0;"><?php echo $_SESSION['status']; ?></h3>
                </div>
            </div>
            <div class="row">
                <div class="field">
                    <h3 style="font-weight: 500;font-size: 20px;margin:20;margin-left:0;">Gmail</h3>   
                </div>
                <div class="field">
                    <h3 style="font-weight: 500;font-size: 20px;margin:20;margin-left:0;"><?php echo $data_email['email_mail'] ?? '-' ?></h3>
                </div>
            </div>
            <div class="row">
                <div class="field">
                    <h3 style="font-weight: 500;font-size: 20px;margin:20;margin-left:0;"><?php echo $data_contact['contact_title'] ?? 'No Social Media' ?></h3>   
                </div>
                <div class="field">
                    <h3 style="font-weight: 500;font-size: 20px;margin:20;margin-left:0;"><?php echo $data_contact['contact_desc'] ?? '-' ?></h3>
                </div>
            </div>
            <div class="row">
                <div class="field full">
                    <input type="button" class="btn-submit" value="Logout" onclick="window.location.href='logout.php'">
                </div>
            </div>
        <form method="post" enctype="multipart/form-data" action="back-end-system.php"> 
        </form>
    </div>
    </div>
</body>
</html>