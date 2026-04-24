<?php 
$sql=mysqli_query($con, "select * from experience where id_user = '$user'");
$no=0;
$dataList = [];
while ($row = mysqli_fetch_assoc($sql)) {
    $dataList[] = $row;
}
$id = $_GET['id'] ?? null;
$data = null;
if ($id) {
    $result = mysqli_query($con, "SELECT * FROM experience WHERE id_experience='$id'");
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
            <h2>Form Experience</h2><hr>
        <form method="post" enctype="multipart/form-data" action="back-end-system.php"> 
            <div class="input">
                <div class="set-id">
                    <select class="show" onchange="location = '?menu=website&main=experience&id=' + this.value" name="id_experience" style="height: 30px;width:auto;">
                        <option value="">-- New Data --</option>
                        
                        <?php foreach ($dataList as $row) { ?>
                            <option value="<?= $row['id_experience']; ?>"
                                <?= ($id == $row['id_experience']) ? 'selected' : '' ?>>
                                <?= $row['exp_subject']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="row">
                    <div class="field">
                        <span>Pengalaman</span>
                        <input type="text" name="exp_subject" placeholder="Masukkan nama" required value="<?= !empty($id) ? ($data['exp_subject'] ?? '') : '' ?>">
                
                    </div>

                    <div class="field full">
                        <span>Deskripsi</span>
                        <input type="text" name="exp_desc" placeholder="Masukkan link contact anda" value="<?= !empty($id) ? ($data['exp_desc'] ?? '') : '' ?>" required>
                        <!-- https://wa.me/085778652047 -->
                    </div>
                </div>
                </div> <input type="hidden" name="form_type" value="experience">
                <input type="hidden" name="id_exp" value="<?= !empty($id) ? ($data['id_experience'] ?? '') : '' ?>">
                <?php if (!empty($id)) { ?>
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