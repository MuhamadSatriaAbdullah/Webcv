<?php 
$sql=mysqli_query($con, "select * from navbar where id_user = '$user'");
$no=0;
$data=mysqli_fetch_array($sql)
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
        <div class="home">
            <h2>Form navbar</h2><hr>
        <form method="post" enctype="multipart/form-data" action="back-end-system.php"> 
            <div class="input">
                <div class="row">
                    <div class="field">
                        <span>Navbar One</span>
                        <input type="text" name="navbar_one" placeholder="Masukkan Nama" required value="<?= !empty($data) ? ($data['navbar_one'] ?? '') : 'Home' ?>">
                    </div>
                    <div class="field">
                        <span>Navbar Two</span>
                        <input type="text" name="navbar_two" placeholder="Masukkan Nama" required value="<?= !empty($data) ? ($data['navbar_two'] ?? '') : 'Education' ?>">
                    </div>
                </div>
                <div class="row">
                    <div class="field">
                        <span>Navbar Three</span>
                        <input type="text" name="navbar_three" placeholder="Masukkan Nama" required value="<?= !empty($data) ? ($data['navbar_three'] ?? '') : 'Project' ?>">
                    </div>
                    <div class="field">
                        <span>Navbar Four</span>
                        <input type="text" name="navbar_four" placeholder="Masukkan Nama" required value="<?= !empty($data) ? ($data['navbar_four'] ?? '') : 'Skill' ?>">
                    </div>
                </div>
                <div class="field full">
                    <span>Navbar Five</span>
                    <input type="text" name="navbar_five" placeholder="Masukkan Nama" required value="<?= !empty($data) ? ($data['navbar_five'] ?? '') : 'Contact Me' ?>">
                </div>
                </div> <input type="hidden" name="form_type" value="navbar">
                <input type="hidden" name="id_ema" value="<?= !empty($data) ? ($data['id_navbar'] ?? '') : '' ?>">
                <?php if (!empty($data)) { ?>
                    <input type="submit" name="update" value="Update" class="btn-submit">
                <?php } else { ?>
                    <input type="submit" name="simpan" value="Simpan" class="btn-submit">
                <?php } ?>
                <input type="submit" name="hapus" value="Hapus" class="btn-submit">
            </div>
        </form>
    </div>
    </div>
</body>
</html>