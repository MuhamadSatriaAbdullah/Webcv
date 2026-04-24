<?php 
$sql=mysqli_query($con, "select * from project where id_user = '$user'");
$no=0;
$dataList = [];
while ($row = mysqli_fetch_assoc($sql)) {
    $dataList[] = $row;
}
$id = $_GET['id'] ?? null;
$data = null;
if ($id) {
    $result = mysqli_query($con, "SELECT * FROM project WHERE id_project='$id'");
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
            <h2>Form project</h2><hr>
        <form method="post" enctype="multipart/form-data" action="back-end-system.php"> 
            <div class="input">
                <div class="set-id">
                    <select class="show" onchange="location = '?menu=website&main=project&id=' + this.value" name="id_project" style="height: 30px;width:auto;">
                        <option value="">-- New Data --</option>
                        
                        <?php foreach ($dataList as $row) { ?>
                            <option value="<?= $row['id_project']; ?>"
                                <?= ($id == $row['id_project']) ? 'selected' : '' ?>>
                                <?= $row['project_name']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="row">
                    <div class="field">
                        <span>Nama Project</span>
                        <input type="text" name="project_name" placeholder="Masukkan Nama project" required value="<?= !empty($id) ? ($data['project_name'] ?? '') : '' ?>">
                    </div>
                </div>
                <div class="row">
                    <div class="field">
                        <span>Tahun mulai</span>
                        <input type="text" maxlength="4" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,4)" inputmode="numeric" name="project_start_year" placeholder="Masukkan Tahun" value="<?= !empty($id) ? ($data['project_start_year'] ?? '') : '' ?>" required>
                        <!-- https://wa.me/085778652047 -->
                    </div>
                    <div class="field">
                        <span>Tahun selesai</span>
                        <input type="text" maxlength="4" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,4)" inputmode="numeric" name="project_end year" placeholder="Masukkan Tahun" value="<?= !empty($id) ? ($data['project_end_year'] ?? '') : '' ?>" required>
                        <!-- https://wa.me/085778652047 -->
                    </div>
                </div>
                <div class="field full">
                        <span>Deskripsi</span>
                        <input type="text" name="project_desc" placeholder="Masukkan deskripsi" value="<?= !empty($id) ? ($data['project_desc'] ?? '') : '' ?>" required>
                        <!-- https://wa.me/085778652047 -->
                    </div>
                <div class="field full" style="display: flex;justify-content:center">
                    <span>Foto</span>
                    <input type="file" name="project_img" onchange="previewFile(event, 'imgInput')" style="border: none;" <?php echo empty($id) ? 'required' : ''; ?>>
                    <img id="imgInput" class="show" style="position:static;max-height:100px;max-width:100px;object-fit:cover">
                </div>
                </div> <input type="hidden" name="form_type" value="project">
                <input type="hidden" name="id_pro" value="<?= !empty($id) ? ($data['id_project'] ?? '') : '' ?>">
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