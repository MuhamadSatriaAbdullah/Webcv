<?php 
$sql = mysqli_query($con, "SELECT * FROM user");
$sql_status = mysqli_query($con, "SELECT DISTINCT status FROM user");

$id = $_GET['id'] ?? null;
$edit = null;

if (isset($_GET['edit']) && $id) {
    $result = mysqli_query($con, "SELECT * FROM user WHERE id_user='$id'");
    $edit = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage User</title>

<style>

.menu ul li a{
    font-size: 20px;
    padding-left: 10%;
    min-height: 40px;
    font-weight: 300;
    transition: 0.2s ease-in-out;
}
.menu ul li a:hover{
    background: #45709e;
}
.menu ul li a.active{
    background: #45709e;
}
.website-menu, .user-menu{
    width: 100%;
    display: flex;
    flex-direction: column;
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.4s ease;
    background: #171d24;
}
.website-menu ul li a{
    padding-left:20%;
    font-size: 18px;
    font-weight:300;
    display: flex;
    align-items: center;
    height: 35px;
    transition: 0.2s ease-in-out;
}
.website-menu ul li a:hover{
    background: #060a0e;
}
.website-menu.active, .user-menu.active {
    width: 100%;
    display: flex;
    flex-direction: column;
    max-height: 1000px;
}
.user-menu ul li a{
    padding-left:20%;
    font-size: 18px;
    font-weight:300;
    display: flex;
    align-items: center;
    height: 35px;
    transition: 0.2s ease-in-out;
    
}
.user-menu ul li a:hover{
    background: #060a0e;
}

.menu a {
    color: white;
    text-decoration: none;
    display: flex;
    padding: 10px;
    align-items: center;
}

.menu a:hover {
    background: #45709e;
}
.profile img{
    margin: 0;
    padding: 0;
    margin-top: 2%;
    padding-left: 1%;
    height: 80px;
    width: 80px;
}
.profile-icon{
    width: 30%;
    height: auto;
    object-fit: cover;
}
.container-main{
    margin: 3%;
    padding: 2%;
}
h1 {
    margin-bottom: 10px;
}

table {
    border-collapse: collapse;
    width: 100%;
    background: white;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

th {
    background: #2c3e50;
    color: white;
    padding: 10px;
}

td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
}

tr:hover {
    background: #f1f1f1;
}

input[type="text"] {
    padding: 8px;
    width: 100%;
}

input[type="submit"] {
    padding: 8px 12px;
    background: #3498db;
    color: white;
    border: none;
    cursor: pointer;
}

input[name="reset"] {
    background: #95a5a6;
}

a {
    text-decoration: none;
    padding: 5px 8px;
    border-radius: 4px;
    color: white;
}

.delete {
    background: #e74c3c;
}

.edit {
    background: #2ecc71;
}
</style>
</head>

<body>
<div class="home">
        <form method="post" enctype="multipart/form-data" action="back-end-system.php">
        <h2>Form Kamar</h2>
        <table>
            <tr>
                <th>Name</th>
                <th>Action</th>
            </tr>
            <tr>
                <td>username</td>
                <td><input type="text" name="username" value="<?php echo @$edit['username']?>" placeholder="Masukkan username" require></td>  
            </tr>
            <tr>
                <td>password</td>
                <td><input type="password" placeholder="Leave empty if not changing" name="password" require></td>
            </tr>
            <tr>
                <td>status</td>
                <td>
                <select class="show" style="height: 30px;width:auto;" name="status">
                        <?php while ($row = mysqli_fetch_assoc($sql_status)) { ?>
                            <option value="<?= $row['status']; ?>">
                                <?= ucfirst($row['status']);  ?>
                            </option>
                        <?php } ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td colspan="1"></td>
                <td>
                <input type="hidden" name="id_use" value="<?= !empty($id) ? ($data['id_user'] ?? '') : '' ?>">
                <?php
                if(isset($_GET['edit'])){ ?> 
                <input type="submit" name="update" value="update" class="edit">
                <?php }else{ ?>
                <input type="submit" name="simpan" value="simpan" class="edit">
                <?php } ?>
                </td>
            </tr>
        </table>
    </form>
<form method="post" action="back-end-system.php">
    <h1>Manage User</h1>

    <p align="right">
        <input type="text" name="tcari" placeholder="Search username...">
        <input type="submit" name="cari" value="Search">
        <input type="submit" name="reset" value="Refresh">
    </p>

    <table>
        <tr>
            <th>ID User</th>
            <th>Username</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php while ($data = mysqli_fetch_assoc($sql)) { ?>
        <tr>
            <td><?php echo $data['id_user']; ?></td>
            <td><?php echo $data['username']; ?></td>
            <td><?php echo $data['status']; ?></td>
            <td>
                <input type="hidden" name="id_use" value="<?= !empty($id) ? ($data['id_user'] ?? '') : '' ?>">
                <a class="edit" href="?menu=user&main=userpage&edit&id=<?php echo $data['id_user']?>">Edit</a>
                <a class="delete" href="?menu=user&main=userpage&hapus&id=<?php echo $data['id_user']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</form>
</div>

</body>
</html>