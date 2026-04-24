<?php 
$sql=mysqli_query($con, "select * from skill where id_user = '$user'");
$no=0;
$dataList = [];
while ($row = mysqli_fetch_assoc($sql)) {
    $dataList[] = $row;
}
$id = $_GET['id'] ?? null;
$data = null;
if ($id) {
    $result = mysqli_query($con, "SELECT * FROM skill WHERE id_skill='$id'");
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
            <h2>Form Skill</h2><hr>
        <form method="post" enctype="multipart/form-data" action="back-end-system.php"> 
            <div class="input">
                <div class="set-id">
                    <select class="show" onchange="location = '?menu=website&main=skill&id=' + this.value" name="id_skill" style="height: 30px;width:auto;">
                        <option value="">-- New Data --</option>
                        
                        <?php foreach ($dataList as $row) { ?>
                            <option value="<?= $row['id_skill']; ?>"
                                <?= ($id == $row['id_skill']) ? 'selected' : '' ?>>
                                <?= $row['skill_title']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="row">
                    <div class="field">
                        <span>Nama Tool</span>
                        <input type="text" name="skill_title" placeholder="Masukkan Nama" required value="<?= !empty($id) ? ($data['skill_title'] ?? '') : '' ?>">
                
                    </div>

                    <div class="field">
                        <span>Deskripsi</span>
                        <input type="text" name="skill_desc" placeholder="Masukkan deskripsi" value="<?= !empty($id) ? ($data['skill_desc'] ?? '') : '' ?>" required>
                        <!-- https://wa.me/085778652047 -->
                    </div>
                </div>
                <div class="field full" style="display: flex;justify-content:center">
                    <span>Logo Tool</span>
                    <input type="file" name="skill_logo" onchange="previewFile(event, 'imgInput')" style="border: none;" <?php echo empty($id) ? 'required' : ''; ?>>
                    <img id="imgInput" class="show" style="position:static;max-height:100px;max-width:100px;object-fit:cover">
                </div>
                </div> <input type="hidden" name="form_type" value="skill">
                <input type="hidden" name="id_ski" value="<?= !empty($id) ? ($data['id_skill'] ?? '') : '' ?>">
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