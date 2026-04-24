<?php 
$sql=mysqli_query($con, "select * from tool where id_user = '$user'");
$no=0;
$dataList = [];
while ($row = mysqli_fetch_assoc($sql)) {
    $dataList[] = $row;
}
$id = $_GET['id'] ?? null;
$data = null;
if ($id) {
    $result = mysqli_query($con, "SELECT * FROM tool WHERE id_tool='$id'");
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
            <h2>Form tool</h2><hr>
        <form method="post" enctype="multipart/form-data" action="back-end-system.php"> 
            <div class="input">
                <div class="set-id">
                    <select class="show" onchange="location = '?menu=website&main=tool&id=' + this.value" name="id_tool" style="height: 30px;width:auto;">
                        <option value="">-- New Data --</option>
                        
                        <?php foreach ($dataList as $row) { ?>
                            <option value="<?= $row['id_tool']; ?>"
                                <?= ($id == $row['id_tool']) ? 'selected' : '' ?>>
                                <?= $row['tool_title']; ?>
                            </option>
                        <?php } ?>

                    </select>
                </div>
                <div class="row">
                    <div class="field">
                        <span>Nama Software</span>
                        <input type="text" name="tool_title" placeholder="Masukkan Nama" required value="<?= !empty($id) ? ($data['tool_title'] ?? '') : '' ?>">
                
                    </div>

                    <div class="field">
                        <span>Deskripsi</span>
                        <input type="text" name="tool_desc" placeholder="Masukkan deskripsi" value="<?= !empty($id) ? ($data['tool_desc'] ?? '') : '' ?>" required>
                        <!-- https://wa.me/085778652047 -->
                    </div>
                </div>
                <div class="field full" style="display: flex;justify-content:center">
                    <span>Logo Software</span>
                    <input type="file" name="tool_logo" onchange="previewFile(event, 'imgInput')" style="border: none;" <?php echo empty($id) ? 'required' : ''; ?>>
                    <img id="imgInput" class="show" style="position:static;max-height:100px;max-width:100px;object-fit:cover">
                </div>
                </div> <input type="hidden" name="form_type" value="tool">
                <input type="hidden" name="id_too" value="<?= !empty($id) ? ($data['id_tool'] ?? '') : '' ?>">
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