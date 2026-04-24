<?php 
$sql=mysqli_query($con, "select * from contact where id_user = '$user'");
$no=0;
$dataList = [];
while ($row = mysqli_fetch_assoc($sql)) {
    $dataList[] = $row;
}
$id = $_GET['id'] ?? null;
$data = null;
if ($id) {
    $result = mysqli_query($con, "SELECT * FROM contact WHERE id_contact='$id'");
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
            <h2>Form contact</h2><hr>
        <form method="post" enctype="multipart/form-data" action="back-end-system.php"> 
            <div class="input">
                <div class="set-id">
                    <select class="show" onchange="location = '?menu=website&main=contact&id=' + this.value" name="id_contact" style="height: 30px;width:auto;">
                        <option value="">-- New Data --</option>
                        
                        <?php foreach ($dataList as $row) { ?>
                            <option value="<?= $row['id_contact']; ?>"
                                <?= ($id == $row['id_contact']) ? 'selected' : '' ?>>
                                <?= $row['contact_title']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="row">
                    <div class="field">
                        <span>Judul Contact</span>
                        <input type="text" name="contact_title" placeholder="Masukkan judul contoh 'address'" required value="<?= !empty($id) ? ($data['contact_title'] ?? '') : '' ?>">
                    </div>
                    <div class="field">
                        <span>Link Contact</span>
                        <input type="text" name="contact_link" placeholder="Masukkan link contoh 'https://wa.me/085778652047'" required value="<?= !empty($id) ? ($data['contact_link'] ?? '') : '' ?>">
                    </div>
                </div>
                <div class="field full">
                    <span>Deskripsi</span>
                    <textarea name="contact_desc" placeholder="Masukkan deskripsi"  required><?php echo htmlspecialchars($data['contact_desc'] ?? ''); ?></textarea>
                </div>
                <div class="field full" style="display: flex;justify-content:center">
                    <span>Icon Contact</span>
                    <input type="file" name="contact_logo" onchange="previewFile(event, 'imgInput')" style="border: none;" <?php echo empty($id) ? 'required' : ''; ?> required>
                    <img id="imgInput" class="show" style="position:static;max-height:100px;max-width:100px;object-fit:cover">
                </div>
                </div> <input type="hidden" name="form_type" value="contact">
                <input type="hidden" name="id_con" value="<?= !empty($id) ? ($data['id_contact'] ?? '') : '' ?>">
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