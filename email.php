<?php 
$sql=mysqli_query($con, "select * from email where id_user = '$user'");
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
            <h2>Form email</h2><hr>
        <form method="post" enctype="multipart/form-data" action="back-end-system.php"> 
            <div class="input">
                <div class="row">
                    <div class="field">
                        <span>Nama</span>
                        <input type="text" name="email_name" placeholder="Masukkan Nama" required value="<?= !empty($data) ? ($data['email_name'] ?? '') : '' ?>">
                    </div>

                    <div class="field">
                        <span>Gmail</span>
                        <input type="email" name="email_mail" placeholder="Masukkan Gmail" value="<?= !empty($data) ? ($data['email_mail'] ?? '') : '' ?>" required>
                        <!-- https://wa.me/085778652047 -->
                    </div>
                </div>
                <div class="row">
                    <div class="field">
                        <span>Subject</span>
                        <input type="text" name="email_subject" placeholder="Masukkan Subject" required value="<?= !empty($data) ? ($data['email_subject'] ?? '') : '' ?>">
                    </div>

                </div>
                <div class="field full">
                    <span>Message</span>
                    <textarea name="email_message" placeholder="Masukkan Pesan"  required><?php echo htmlspecialchars($data['email_message'] ?? ''); ?></textarea>
                </div>
                </div> <input type="hidden" name="form_type" value="email">
                <input type="hidden" name="id_ema" value="<?= !empty($data) ? ($data['id_email'] ?? '') : '' ?>">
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