<?php
include "web-system.php";
// kode untuk menghapus
// jika(if) dalam url/title(isset) mengambil/memiliki($_GET) nilai hapus yang memiliki nilai id (['hapus])
if(isset($_GET['hapus'])){
    mysqli_query($con,"delete from tb_kantor where kd_kamar='$_GET[id]'");
    echo "<script>alert('Data terhapus')</script>"; 
    echo "<script>document.location.href='?kamar'</script>";
}
//Kode untuk menyimpan
if(isset($_POST['simpan'])){
    //untuk upload gambar
    $allowedimg = ['photo/jpeg','photo/jpg','photo/png'];

    if(!in_array($_FILES['photo']['type'], $allowedimg)){
        echo "Invalid image type";
    }
    $allowedcv = ['CV/pdf','CV/png','CV/jpg','CV/jpeg'];

    if(!in_array($_FILES['home_cv']['type'], $allowedcv)){
        echo "Invalid image type";
    }
    $lokasi_file1 = $_FILES['photo']['tmp_name'];
    $tipe_file1 = $_FILES['photo']['type'];
    $nama_file1 = $_FILES['photo']['name'];
    $nama_file1 = time() . "_photo_" . $nama_file1;
    $direktori1 = "photo/$nama_file1";
    move_uploaded_file($lokasi_file1,$direktori1);
    $lokasi_file2 = $_FILES['home_cv']['tmp_name'];
    $tipe_file2 = $_FILES['home_cv']['type'];
    $nama_file2 = $_FILES['home_cv']['name'];
    $nama_file2 = time() . "_cv_" . $nama_file2;
    $direktori2 = "CV/$nama_file2";
    move_uploaded_file($lokasi_file2,$direktori2);
    if(move_uploaded_file($tmp1, $path1)){
    // success
} else {
    echo "Upload photo failed";
}
    //untuk simpan
    mysqli_query($con, "insert into home values('', '$_POST[home_name]', '$_POST[name_description]', '$_POST[home_wa]', '$nama_file2','$nama_file1', 'active')");
    echo "<script>alert('Data tersimpan')</script>"; 
    echo "<script>document.location.href='?kamar'</script>";
}
//kode untuk edit
if(isset($_GET['edit'])){
    $ed=mysqli_query($con, "select * from home where id_home='$_GET[id]'");
    $edit=mysqli_fetch_array($ed);
}
//kode untuk update
if (isset($_POST['update'])){
    //untuk upload gambar
    $allowedimg = ['photo/jpeg','photo/jpg','photo/png'];

    if(!in_array($_FILES['photo']['type'], $allowedimg)){
        echo "Invalid image type";
    }
    $allowedcv = ['CV/pdf','CV/png','CV/jpg','CV/jpeg'];

    if(!in_array($_FILES['home_cv']['type'], $allowedcv)){
        echo "Invalid image type";
    }
    $lokasi_file1 = $_FILES['photo']['tmp_name'];
    $tipe_file1 = $_FILES['photo']['type'];
    $nama_file1 = $_FILES['photo']['name'];
    $nama_file1 = time() . "_photo_" . $nama_file1;
    $direktori1 = "photo/$nama_file1";
    move_uploaded_file($lokasi_file1,$direktori1);
    $lokasi_file2 = $_FILES['home_cv']['tmp_name'];
    $tipe_file2 = $_FILES['home_cv']['type'];
    $nama_file2 = $_FILES['home_cv']['name'];
    $nama_file2 = time() . "_cv_" . $nama_file2;
    $direktori2 = "CV/$nama_file2";
    move_uploaded_file($lokasi_file2,$direktori2);
    if(move_uploaded_file($tmp1, $path1)){
    // success
    } else {
    echo "Upload photo failed";
    }
    mysqli_query($con, "update home set home_name='$_POST[home_name]', name_description='$_POST[name_description]', home_wa='$_POST[home_wa]', home_cv='$nama_file1', home_photo='$nama_file2', status='active' where id_home='$_GET[id]'");
    echo "<script>alert('Data diubah')</script>"; 
    echo "<script>document.location.href='?kamar'</script>";
}
?>
<html>
    <head>
        <title>Data Web</title>
        <link rel="stylesheet" href="backstyle.css">
    </head>
    <body>

    <form method="post" enctype="multipart/form-data">
            
        <h1 align="center">Set Id</h1>
        <h1 align="center"><select name="" id="">
            <?php 
                $sql=mysqli_query($con, "select id_home from home");
                $active = mysqli_query($con, "select id_home from home where status='active'");
                $active_data = mysqli_fetch_array($active);
                $active_id = $active_data['id_home'];
                foreach($sql as $row){
            ?>
            <option value="<?php echo $row['id_home']; ?>"
                <?php if($row['id_home'] == $active_id) echo "selected"; ?>>
                <?php echo $row['id_home']; ?>
            </option><?php }?>
        </select></h1>
        <?php 
        $sql=mysqli_query($con, "select * from home where status='active'");
        $no=0;
        $data=mysqli_fetch_array($sql); ?>
        <a href="?edit&id=<?php echo $data['id_home']?> class=">Update</a><a href="">New</a>
        <h2>Form Home</h2>
        <table border="1" cellspacing="0" width="100%">
            <tr>
                <td align="center">type</td>
                <td align="center">current</td>
                <td align="center">input</td>
                <td align="center">view</td>
            </tr>
            <tr>
                <td>Nama</td>
                <td><?php echo @$edit['home_name'] ?></td>
                <td colspan="2"><input width="100%" type="text" name="home_name" value="" placeholder="Masukkan nama" require></td>
            </tr>
            <tr>
                <td>Deskripsi Nama</td>
                <td><?php echo @$edit['name_description'];?></td>
                <td colspan="2"><textarea name="name_description" required></textarea></td>
            </tr>
            <tr>    
                <td>No Whatsapp</td>
                <td><?php echo @$edit['home_wa']?></td>
                <td colspan="2"><input type="number" name="home_wa" value="" placeholder="Masukkan nomor WA" require></td>
            </tr>
            <tr>
                <td>CV</td>
                <td>
                    <img src="CV/<?php echo @$edit['home_cv'] ?>" style="position:static; max-width:200px; max-height:auto; border: solid 1px black; object-fit:cover" alt="no cv founded">
                </td>
                <td>
                   <input type="file" name="home_cv" onchange="previewFile(event, 'cvInput')"> 
                </td>
                <td><iframe id="cvInput" width="100%" height="auto" style="" alt="no img inputed yet"></iframe></td>
            </tr>
            <tr>
                <td>
                    Foto
                </td>
                <td>
                    <img src="photo/<?php echo @$edit['home_photo'] ?>" style="position:static; max-width:200px; max-height:auto; border: solid 1px black; object-fit:cover" alt="no photo founded">
                </td>
                <td>
                    <input type="file" name="photo" onchange="previewFile(event, 'imgInput')">
                </td>
                <td><img id="imgInput" style="position:static; max-width:200px; max-height:auto; border: solid 1px black; object-fit:cover" alt="no img inputed yet"></td>
            <tr>
                <td colspan="4" align="center">
                <?php
                if(isset($_GET['edit'])){ ?> 
                <input type="submit" name="update" value="update">
                <?php }else{ ?>
                <input type="submit" name="simpan" value="simpan">
                <?php } ?>
                </td>
            </tr>
        </table></form>

        <h2>Form Education</h2>
        <table border="1" cellspacing="0" width="100%">
            <tr>
                <td colspan="3" align="center">Education</td>
            </tr>
            <tr>
                <td>Nama</td>
                <td><input width="100%" type="text" name="home_name" value="<?php echo @$edit['home_name']?>" placeholder="Masukkan nama" require></td>  
            </tr>
            <tr>
                <td>Deskripsi Nama</td>
                <td><textarea value="<?php echo @$edit['home_description']?>" name="home_description" require></textarea></td>
            </tr>
            <tr>
                <td>No Whatsapp</td>
                <td><input type="number" name="home_wa" value="<?php echo @$edit['home_wa']?>" placeholder="Masukkan nomor WA" require></td>
            </tr>
            <tr>
                <td>CV</td>
                <td><input type="file" name="home_cv" require></td>
            </tr>
            <tr>
                <td>Foto</td>
                <td><input type="file" name="photo"></td>
            <tr>
                <td colspan="3" align="center">
                <?php
                if(isset($_GET['edit'])){ ?> 
                <input type="submit" name="update" value="update">
                <?php }else{ ?>
                <input type="submit" name="simpan" value="simpan">
                <?php } ?>
                </td>
            </tr>
        </table>

    </form>

        <form method="post">
            <h1>Data Kamar</h1>
            <p align="right">
                <input type="text" name="tcari" placeholder="Ketik yang ingin dicari"> <input type="submit" name="cari" value="cari">
            </p>
            <table border="1" width="100%">
                <tr bgcolor="dark-green">
                    <td>No</td>
                    <td>Nama Kamar</td>
                    <td>Lantai</td>
                    <td>Tarif</td>
                    <td>Fasilitas</td>
                    <td>Kategori</td>
                    <td>Foto</td>
                    <td>Action</td>
                </tr>
                <?php
                if (isset($_POST['cari'])){
                    $sql=mysqli_query($con, "select * from tb_kantor where nama_kamar like '%$_POST[tcari]%'");
                }else{
                    $sql=mysqli_query($con, "select * from tb_kantor");
                    }
                $no=0;
                while ($data=mysqli_fetch_array($sql)){
                    $no++;
                ?>
                <tr>
                    <td><?php echo $no ?></td>
                    <td><?php echo $data['nama_kamar']?></td>
                    <td><?php echo $data['lantai']?></td>
                    <td><?php echo $data['tarif']?></td>
                    <td><?php echo $data['fasilitas']?></td>
                    <td><?php echo $data['kategori']?></td>
                    <td><img src="foto_kamar/<?php echo $data['foto']?>" height="150px" width="100%" alt=""></td>
                    <td><a href="?kamar&hapus&id=<?php echo $data['kd_kamar']?>">Hapus</a> | <a href="?edit&id=<?php echo $data['kd_kamar']?>">Edit</a></td>
                </tr>
                <?php } 
                ?>
            </table>
        </form>
        <script src="jsscriptback.js"></script>
    </body>
</html>