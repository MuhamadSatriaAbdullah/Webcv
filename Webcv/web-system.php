  <?php
   $con = mysqli_connect("localhost","root", "", "db_cv"); 
//Simpan
   if(isset($_POST['save'])){
    //untuk upload gambar
    $lokasi_file = $_FILES['home_photo']['tmp_name'];
    $tipe_file = $_FILES['home_photo']['type'];
    $nama_file = $_FILES['home_photo']['name'];
    $direktori = "photo/$nama_file";
    move_uploaded_file($lokasi_file,$direktori);
    //untuk simpan
    mysqli_query($con, "insert into home values('', '$_POST[home_name]', '$_POST[name_description]', '$_POST[home_wa]', '$_POST[home_cv]','$nama_file')");
    echo "<script>alert('Data tersimpan')</script>"; 
    echo "<script>document.location.href='?backend'</script>";
}
  ?>