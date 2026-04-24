<?php 
$sql=mysqli_query($con, "select * from home where id_user = '$user'");
$no=0;
$data=mysqli_fetch_array($sql); 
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
        <div class="home">
            <h2>Form Home</h2><hr>
        <form method="post" enctype="multipart/form-data" action="back-end-system.php"> 
            <div class="input">
                <div class="row">
                    <div class="field">
                        <span>Nama</span>
                        <input type="text" name="home_name" placeholder="Masukkan nama" required value="<?php echo $data['home_name'] ?? ''; ?>">
                    </div>

                    <div class="field">
                        <span>Link Hire Me</span>
                        <input type="text" name="home_wa" placeholder="Masukkan link contact anda" value="<?php echo $data['home_wa'] ?? ''; ?>" required>
                        <!-- https://wa.me/085778652047 -->
                    </div>
                </div>
                
                <div class="field full">
                    <span>Deskripsi</span>
                    <textarea name="name_description" placeholder="Masukkan Deskripsi"  required><?php echo htmlspecialchars($data['name_description'] ?? ''); ?></textarea>
                </div>
                <div class="row">
                    <div class="field">
                        <span>CV</span>
                        <input type="file" name="home_cv" onchange="previewFile(event, 'cvInput')" style="border: none; overflow:hidden;" <?php echo empty($id) ? 'required' : ''; ?>> 
                        <iframe id="cvInput" width="100%" height="auto" alt="no img inputed yet" class="show"></iframe>
                    </div>
                    <div class="field">
                        <span>Photo</span>
                        <input type="file" name="home_photo" onchange="previewFile(event, 'imgInput')" style="border: none;" <?php echo empty($id) ? 'required' : ''; ?>>
                        <img id="imgInput" style="position:static; max-height:auto;object-fit:cover" class="show">
                    </div>
                </div>
                <input type="hidden" name="form_type" value="home">
                <?php
                    if($data){ $_SESSION['home'] = !empty($data); ?> 
                    <input type="submit" name="update" value="update" class="btn-submit">
                    <?php }else{ $_SESSION['home'] = !empty($data); ?>
                    <input type="submit" name="simpan" value="simpan" class="btn-submit">
                    <?php } ?>
                <input type="submit" name="hapus" value="Hapus" class="btn-submit">
            </div>
        </form>
    </div>
    </div>
</body>
</html>