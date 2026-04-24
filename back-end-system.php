<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'web-system.php';
if (!isset($_SESSION['id_user'])) {
    header('Location: login.php');
    exit("Unauthorized");
    }
$user = $_SESSION['id_user'];
    
if (isset($_POST['form_type']) && $_POST['form_type'] == 'home') {
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $_FILES['home_photo']['tmp_name']);
    $filename = basename($_FILES['home_photo']['name']);
    $home_name = mysqli_real_escape_string($con, $_POST['home_name']);
    $home_desc = mysqli_real_escape_string($con, $_POST['name_description']);
    $home_wa = mysqli_real_escape_string($con, $_POST['home_wa']);

    // kode untuk menghapus
    // jika(if) dalam url/title(isset) mengambil/memiliki($_GET) nilai hapus yang memiliki nilai id (['hapus])
    if(isset($_POST['hapus'])){
        mysqli_query($con,"delete from home WHERE id_user='$user'");
        echo "<script>alert('Data terhapus')</script>"; 
        header("Location: back-end.php?menu=website&main=home");
        exit;   
    }

        //Kode untuk menyimpan
    if(isset($_POST['simpan'])){
        //untuk upload gambar
        $nama_file1 = '';
        if (!empty($_FILES['home_photo']['name'])) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['home_photo']['tmp_name']);
            $filename = basename($_FILES['home_photo']['name']);
            
            if ($_FILES['home_photo']['error'] !== 0) {
                echo "Upload error";
                header('Location: back-end.php');
                exit;
            }

            
            $allowedimg = ['image/jpeg','image/png'];
            
            if (!in_array($mime, $allowedimg)) {
                echo "Invalid image type";
                header('Location: back-end.php');
                exit;
                }
                
                $filename = basename($_FILES['home_photo']['name']);
                $nama_file1 = time() . "_" . uniqid() . "_photo_" . $filename;
                $direktori1 = "logo/$nama_file1";

                if (!move_uploaded_file($_FILES['home_photo']['tmp_name'], $direktori1)) {
                echo "Upload failed";
                header('Location: back-end.php');
                exit;
            }
        }
        if (!empty($_FILES['home_cv']['name'])) {

            if ($_FILES['home_cv']['error'] !== 0) {
                echo "Upload error";
                exit;
            }

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['home_cv']['tmp_name']);

            $allowedcv = ['application/pdf','image/jpeg','image/png'];

            if (!in_array($mime, $allowedcv)) {
                echo "Invalid file type";
                exit;
            }

            $filename = basename($_FILES['home_cv']['name']);
            $nama_file2 = time() . "_" . uniqid() . "_cv_" . $filename;
            $direktori2 = "CV/$nama_file2";

            if (!move_uploaded_file($_FILES['home_cv']['tmp_name'], $direktori2)) {
                echo "Upload failed";
                exit;
            }
        }
        //untuk simpan
        $stmt = $con->prepare("INSERT INTO home VALUES('', ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssss", $user, $home_name, $home_desc, $home_wa, $nama_file2, $nama_file1);
        if (!$stmt->execute()) {
            die($stmt->error);
        }
        echo "<script>alert('Data tersimpan')</script>"; 
        header("Location: back-end.php");
        exit;   
    }

        //kode untuk update
    if (isset($_POST['update'])){

        $getOld = mysqli_query($con, "SELECT * FROM home WHERE id_user='$user'");
        $old = mysqli_fetch_array($getOld);
        $nama_file1 = $old['home_photo'];
        $nama_file2 = $old['home_cv'];

        if (!empty($_FILES['home_photo']['name'])) {
            $allowedimg = ['image/jpeg','image/jpg','image/png'];

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['home_photo']['tmp_name']);
            if (in_array($mime, $allowedimg)) {
                $filename = basename($_FILES['home_photo']['name']);
                $nama_file1 = time() . "_" . uniqid() . "_photo_" . $filename;
                $direktori1 = "photo/$nama_file1";
                if (!move_uploaded_file($_FILES['home_photo']['tmp_name'], $direktori1)) {
                    echo "Upload failed";
                    exit;
                } else { move_uploaded_file($_FILES['home_photo']['tmp_name'], $direktori1); }
            } else {
                echo "Invalid image type";
                header('Location: back-end.php');
                exit;
            }
        } else {
            $nama_file1 = $old['home_photo'];
        }

        if (!empty($_FILES['home_cv']['name'])) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['home_cv']['tmp_name']);
            $allowedcv  = ['application/pdf','image/png','image/jpg','image/jpeg'];
            if (in_array($mime, $allowedcv)) {
                $filename = basename($_FILES['home_cv']['name']);
                $nama_file2 = time() . "_" . uniqid() . "_cv_" . $filename;
                $direktori2 = "CV/$nama_file2";
                if (!move_uploaded_file($_FILES['home_cv']['tmp_name'], $direktori2)) {
                    echo "Upload failed";
                    exit;
                }
            } else {
                echo "Invalid file type";
                header('Location: back-end.php');
                exit;
            }
        } else {
            $nama_file2 = $old['home_cv'];
        }

        $query = mysqli_query($con, "update home set home_name='$home_name', name_description='$home_desc', home_wa='$home_wa', home_cv='$nama_file2', home_photo='$nama_file1' WHERE id_user='$user'");
        echo "<script>alert('Data diubah')</script>"; 
        if(!$query){
        die(mysqli_error($con));
    }
        header("Location: back-end.php");
        exit;   
    }
}
if (isset($_POST['form_type']) && $_POST['form_type'] == 'education') {
    $id_edu = $_POST['id_edu'];
    $edu_sekolah = mysqli_real_escape_string($con, $_POST['edu_sekolah']);
    $edu_title = mysqli_real_escape_string($con, $_POST['edu_title']);

    // kode untuk menghapus
    // jika(if) dalam url/title(isset) mengambil/memiliki($_GET) nilai hapus yang memiliki nilai id (['hapus])
    if(isset($_POST['hapus'])){
        mysqli_query($con,"delete from education WHERE id_user='$user' and id_education=$id_edu");
        echo "<script>alert('Data terhapus')</script>"; 
        header("Location: back-end.php?menu=website&main=education");
        exit;   
    }
    
    //Kode untuk menyimpan
    if(isset($_POST['simpan'])){
        //untuk upload gambar
        $nama_file3 = '';
        if (!empty($_FILES['edu_logo']['name'])) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['edu_logo']['tmp_name']);
            $filename = basename($_FILES['edu_logo']['name']);
            
            if ($_FILES['edu_logo']['error'] !== 0) {
                echo "Upload error";
                header('Location: back-end.php');
                exit;
            }

            
            $allowedimg = ['image/jpeg','image/png'];
            
            if (!in_array($mime, $allowedimg)) {
                echo "Invalid image type";
                header('Location: back-end.php');
                exit;
                }
                
                $filename = basename($_FILES['edu_logo']['name']);
                $nama_file3 = time() . "_" . uniqid() . "_photo_" . $filename;
                $direktori3 = "logo/$nama_file3";

                if (!move_uploaded_file($_FILES['edu_logo']['tmp_name'], $direktori3)) {
                echo "Upload failed";
                header('Location: back-end.php');
                exit;
            }
        }
        //untuk simpan
        $stmt = $con->prepare("INSERT INTO education VALUES('', ?, ?, ?, ?)");
        $stmt->bind_param("isss", $user, $edu_sekolah, $edu_title, $nama_file3);
        if (!$stmt->execute()) {
            die($stmt->error);
        }
        echo "<script>alert('Data tersimpan')</script>"; 
        header("Location: back-end.php?menu=website&main=education");
        exit;   
    }

        //kode untuk update
    if (isset($_POST['update'])){

        $getOld = mysqli_query($con, "SELECT * FROM education WHERE id_user='$user' and id_education='$id_edu'");
        $old = mysqli_fetch_array($getOld);
        if (!empty($_FILES['edu_logo']['name'])) {
            $allowedimg = ['image/jpeg','image/jpg','image/png'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['edu_logo']['tmp_name']);
            $filename = basename($_FILES['edu_logo']['name']);
            if (in_array($mime, $allowedimg)) {
                $nama_file3 = time() . "_" . uniqid() . "_photo_" . $filename;
                $direktori3 = "logo/$nama_file3";
                if (!move_uploaded_file($_FILES['edu_logo']['tmp_name'], $direktori3)) {
                    echo "Upload failed";
                    exit;
                }
            } else {
                echo "Invalid image type";
                header("Location: Location: back-end.php?menu=website&main=education&id=$id_edu");
                exit;
            }
        } else {
            $nama_file3 = $old['edu_logo'];
            echo 'AAAAA';
        }
        $query = mysqli_query($con, "update education set edu_sekolah='$edu_sekolah', edu_title='$edu_title', edu_logo='$nama_file3' WHERE id_user='$user' and id_education='$id_edu'");

        if(!$query){
            die(mysqli_error($con));
            }
        echo "<script>alert('Data diubah')</script>"; 
        header("Location: back-end.php?menu=website&main=education");
        exit;   
    }
}
if (isset($_POST['form_type']) && $_POST['form_type'] == 'experience') {
    $id_exp = $_POST['id_exp'];
    $exp_subject = mysqli_real_escape_string($con, $_POST['exp_subject']);
    $exp_desc = mysqli_real_escape_string($con, $_POST['exp_desc']);

    // kode untuk menghapus
    // jika(if) dalam url/title(isset) mengambil/memiliki($_GET) nilai hapus yang memiliki nilai id (['hapus])
    if(isset($_POST['hapus'])){
        mysqli_query($con,"delete from experience WHERE id_user='$user' and id_experience=$id_exp");
        echo "<script>alert('Data terhapus')</script>"; 
        header("Location: back-end.php?menu=website&main=experience");
        exit;   
    }
    
    //Kode untuk menyimpan
    if(isset($_POST['simpan'])){
        //untuk simpan
        $stmt = $con->prepare("INSERT INTO experience VALUES('', ?, ?, ?)");
        $stmt->bind_param("iss", $user, $exp_subject, $exp_desc);
        if (!$stmt->execute()) {
            die($stmt->error);
        }
        echo "<script>alert('Data tersimpan')</script>"; 
        header("Location: back-end.php?menu=website&main=experience");
        exit;   
    }

        //kode untuk update
    if (isset($_POST['update'])){

        $query = mysqli_query($con, "update experience set exp_subject='$exp_subject', exp_desc='$exp_desc' WHERE id_user='$user' and id_experience='$id_exp'");

        if(!$query){
            die(mysqli_error($con));
            }
        echo "<script>alert('Data diubah')</script>"; 
        header("Location: back-end.php?menu=website&main=experience");
        exit;   
    }
}
if (isset($_POST['form_type']) && $_POST['form_type'] == 'project') {
    $id_pro = $_POST['id_pro'];
    $project_name = mysqli_real_escape_string($con, $_POST['project_name']);
    $project_desc = mysqli_real_escape_string($con, $_POST['project_desc']);
    $project_start_year = mysqli_real_escape_string($con, $_POST['project_start_year']);
    $project_end_year = mysqli_real_escape_string($con, $_POST['project_end_year']);

    // kode untuk menghapus
    // jika(if) dalam url/title(isset) mengambil/memiliki($_GET) nilai hapus yang memiliki nilai id (['hapus])
    if(isset($_POST['hapus'])){
        mysqli_query($con,"delete from project WHERE id_user='$user' and id_project=$id_pro");
        echo "<script>alert('Data terhapus')</script>"; 
        header("Location: back-end.php?menu=website&main=project");
        exit;   
    }
    
    //Kode untuk menyimpan
    if(isset($_POST['simpan'])){
        //untuk upload gambar
        $nama_file3 = '';
        if (!empty($_FILES['project_img']['name'])) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['project_img']['tmp_name']);
            $filename = basename($_FILES['project_img']['name']);
            
            if ($_FILES['project_img']['error'] !== 0) {
                echo "Upload error";
                header('Location: back-end.php');
                exit;
            }

            
            $allowedimg = ['image/jpeg','image/png'];
            
            if (!in_array($mime, $allowedimg)) {
                echo "Invalid image type";
                header('Location: back-end.php');
                exit;
                }
                
                $filename = basename($_FILES['project_img']['name']);
                $nama_file3 = time() . "_" . uniqid() . "_photo_" . $filename;
                $direktori3 = "project_photo/$nama_file3";

                if (!move_uploaded_file($_FILES['project_img']['tmp_name'], $direktori3)) {
                echo "Upload failed";
                header('Location: back-end.php');
                exit;
            }
        }
        //untuk simpan
        $stmt = $con->prepare("INSERT INTO project VALUES('', ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssss", $user, $project_name, $project_start_year,$project_end_year, $nama_file3, $project_desc);
        if (!$stmt->execute()) {
            die($stmt->error);
        }
        echo "<script>alert('Data tersimpan')</script>"; 
        header("Location: back-end.php?menu=website&main=project");
        exit;   
    }

        //kode untuk update
    if (isset($_POST['update'])){

        $getOld = mysqli_query($con, "SELECT * FROM project WHERE id_user='$user' and id_project='$id_pro'");
        $old = mysqli_fetch_array($getOld);
        if (!empty($_FILES['project_img']['name'])) {
            $allowedimg = ['image/jpeg','image/jpg','image/png'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['project_img']['tmp_name']);
            $filename = basename($_FILES['project_img']['name']);
            if (in_array($mime, $allowedimg)) {
                $nama_file3 = time() . "_" . uniqid() . "_photo_" . $filename;
                $direktori3 = "logo/$nama_file3";
                if (!move_uploaded_file($_FILES['project_img']['tmp_name'], $direktori3)) {
                    echo "Upload failed";
                    exit;
                }
            } else {
                echo "Invalid image type";
                header("Location: Location: back-end.php?menu=website&main=project&id=$id_pro");
                exit;
            }
        } else {
            $nama_file3 = $old['project_img'];
            echo 'AAAAA';
        }
        $query = mysqli_query($con, "update project set project_name='$project_name', project_start_year='$project_start_year', project_end_year=$project_end_year, project_img='$nama_file3', project_desc='$project_desc' WHERE id_user='$user' and id_project='$id_pro'");

        if(!$query){
            die(mysqli_error($con));
            }
        echo "<script>alert('Data diubah')</script>"; 
        header("Location: back-end.php?menu=website&main=project");
        exit;   
    }
}
if (isset($_POST['form_type']) && $_POST['form_type'] == 'skill') {
    $id_ski = $_POST['id_ski'];
    $skill_title = mysqli_real_escape_string($con, $_POST['skill_title']);
    $skill_desc = mysqli_real_escape_string($con, $_POST['skill_desc']);

    // kode untuk menghapus
    // jika(if) dalam url/title(isset) mengambil/memiliki($_GET) nilai hapus yang memiliki nilai id (['hapus])
    if(isset($_POST['hapus'])){
        mysqli_query($con,"delete from skill WHERE id_user='$user' and id_skill=$id_ski");
        echo "<script>alert('Data terhapus')</script>"; 
        header("Location: back-end.php?menu=website&main=skill");
        exit;   
    }
    
    //Kode untuk menyimpan
    if(isset($_POST['simpan'])){
        //untuk upload gambar
        $nama_file3 = '';
        if (!empty($_FILES['skill_logo']['name'])) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['skill_logo']['tmp_name']);
            $filename = basename($_FILES['skill_logo']['name']);
            
            if ($_FILES['skill_logo']['error'] !== 0) {
                echo "Upload error";
                header('Location: back-end.php');
                exit;
            }

            
            $allowedimg = ['image/jpeg','image/png', 'image/svg'];
            
            if (!in_array($mime, $allowedimg)) {
                echo "Invalid image type";
                header('Location: back-end.php');
                exit;
                }
                
                $filename = basename($_FILES['skill_logo']['name']);
                $nama_file3 = time() . "_" . uniqid() . "_photo_" . $filename;
                $direktori3 = "logo_skill/$nama_file3";

                if (!move_uploaded_file($_FILES['skill_logo']['tmp_name'], $direktori3)) {
                echo "Upload failed";
                header('Location: back-end.php');
                exit;
            }
        }
        //untuk simpan
        $stmt = $con->prepare("INSERT INTO skill VALUES('', ?, ?, ?, ?)");
        $stmt->bind_param("isss", $user, $skill_title,$skill_desc, $nama_file3);
        if (!$stmt->execute()) {
            die($stmt->error);
        }
        echo "<script>alert('Data tersimpan')</script>"; 
        header("Location: back-end.php?menu=website&main=skill");
        exit;   
    }

        //kode untuk update
    if (isset($_POST['update'])){

        $getOld = mysqli_query($con, "SELECT * FROM skill WHERE id_user='$user' and id_skill='$id_ski'");
        $old = mysqli_fetch_array($getOld);
        if (!empty($_FILES['skill_logo']['name'])) {
            $allowedimg = ['image/jpeg','image/jpg','image/png','image/svg'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['skill_logo']['tmp_name']);
            $filename = basename($_FILES['skill_logo']['name']);
            if (in_array($mime, $allowedimg)) {
                $nama_file3 = time() . "_" . uniqid() . "_photo_" . $filename;
                $direktori3 = "logo_skill/$nama_file3";
                if (!move_uploaded_file($_FILES['skill_logo']['tmp_name'], $direktori3)) {
                    echo "Upload failed";
                    exit;
                }
            } else {
                echo "Invalid image type";
                header("Location: Location: back-end.php?menu=website&main=skill&id=$id_ski");
                exit;
            }
        } else {
            $nama_file3 = $old['skill_logo'];
            echo 'AAAAA';
        }
        $query = mysqli_query($con, "update skill set skill_desc='$skill_desc', skill_title='$skill_title', skill_logo='$nama_file3' WHERE id_user='$user' and id_skill='$id_ski'");

        if(!$query){
            die(mysqli_error($con));
            }
        echo "<script>alert('Data diubah')</script>"; 
        header("Location: back-end.php?menu=website&main=skill");
        exit;   
    }
}
if (isset($_POST['form_type']) && $_POST['form_type'] == 'tool') {
    $id_too = $_POST['id_too'];
    $tool_title = mysqli_real_escape_string($con, $_POST['tool_title']);
    $tool_desc = mysqli_real_escape_string($con, $_POST['tool_desc']);

    // kode untuk menghapus
    // jika(if) dalam url/title(isset) mengambil/memiliki($_GET) nilai hapus yang memiliki nilai id (['hapus])
    if(isset($_POST['hapus'])){
        mysqli_query($con,"delete from tool WHERE id_user='$user' and id_tool=$id_too");
        echo "<script>alert('Data terhapus')</script>"; 
        header("Location: back-end.php?menu=website&main=tool");
        exit;   
    }
    
    //Kode untuk menyimpan
    if(isset($_POST['simpan'])){
        //untuk upload gambar
        $nama_file3 = '';
        if (!empty($_FILES['tool_logo']['name'])) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['tool_logo']['tmp_name']);
            $filename = basename($_FILES['tool_logo']['name']);
            
            if ($_FILES['tool_logo']['error'] !== 0) {
                echo "Upload error";
                header('Location: back-end.php');
                exit;
            }

            $allowedimg = ['image/jpeg','image/png', 'image/svg'];
            
            if (!in_array($mime, $allowedimg)) {
                echo "Invalid image type";
                header('Location: back-end.php');
                exit;
                }
                
                $filename = basename($_FILES['tool_logo']['name']);
                $nama_file3 = time() . "_" . uniqid() . "_photo_" . $filename;
                $direktori3 = "logo_tool/$nama_file3";

                if (!move_uploaded_file($_FILES['tool_logo']['tmp_name'], $direktori3)) {
                echo "Upload failed";
                header('Location: back-end.php');
                exit;
            }
        }
        //untuk simpan
        $stmt = $con->prepare("INSERT INTO tool VALUES('', ?, ?, ?, ?)");
        $stmt->bind_param("isss", $user, $tool_title,$tool_desc, $nama_file3);
        if (!$stmt->execute()) {
            die($stmt->error);
        }
        echo "<script>alert('Data tersimpan')</script>"; 
        header("Location: back-end.php?menu=website&main=tool");
        exit;   
    }

        //kode untuk update
    if (isset($_POST['update'])){

        $getOld = mysqli_query($con, "SELECT * FROM tool WHERE id_user='$user' and id_tool='$id_too'");
        $old = mysqli_fetch_array($getOld);
        if (!empty($_FILES['tool_logo']['name'])) {
            $allowedimg = ['image/jpeg','image/jpg','image/png','image/svg'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['tool_logo']['tmp_name']);
            $filename = basename($_FILES['tool_logo']['name']);
            if (in_array($mime, $allowedimg)) {
                $nama_file3 = time() . "_" . uniqid() . "_photo_" . $filename;
                $direktori3 = "logo_tool/$nama_file3";
                if (!move_uploaded_file($_FILES['tool_logo']['tmp_name'], $direktori3)) {
                    echo "Upload failed";
                    exit;
                }
            } else {
                echo "Invalid image type";
                header("Location: Location: back-end.php?menu=website&main=tool&id=$id_too");
                exit;
            }
        } else {
            $nama_file3 = $old['tool_logo'];
            echo 'AAAAA';
        }
        $query = mysqli_query($con, "update tool set tool_desc='$tool_desc', tool_title='$tool_title', tool_logo='$nama_file3' WHERE id_user='$user' and id_tool='$id_too'");

        if(!$query){
            die(mysqli_error($con));
            }
        echo "<script>alert('Data diubah')</script>"; 
        header("Location: back-end.php?menu=website&main=tool");
        exit;   
    }
}
if (isset($_POST['form_type']) && $_POST['form_type'] == 'email') {
    $id_ema = $_POST['id_ema'];
    $email_name = mysqli_real_escape_string($con, $_POST['email_name']);
    $email_mail = mysqli_real_escape_string($con, $_POST['email_mail']);
    $email_subject = mysqli_real_escape_string($con, $_POST['email_subject']);
    $email_message = mysqli_real_escape_string($con, $_POST['email_message']);

    // kode untuk menghapus
    // jika(if) dalam url/title(isset) mengambil/memiliki($_GET) nilai hapus yang memiliki nilai id (['hapus])
    if(isset($_POST['hapus'])){
        mysqli_query($con,"delete from email WHERE id_user='$user' and id_email=$id_ema");
        echo "<script>alert('Data terhapus')</script>"; 
        header("Location: back-end.php?menu=website&main=email");
        exit;   
    }
    
    //Kode untuk menyimpan
    if(isset($_POST['simpan'])){
        //untuk simpan
        $stmt = $con->prepare("INSERT INTO email VALUES('', ?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $user, $email_name,$email_mail, $email_subject, $email_message);
        if (!$stmt->execute()) {
            die($stmt->error);
        }
        echo "<script>alert('Data tersimpan')</script>"; 
        header("Location: back-end.php?menu=website&main=email");
        exit;   
    }

        //kode untuk update
    if (isset($_POST['update'])){
        $query = mysqli_query($con, "update email set email_name='$email_name', email_mail='$email_mail', email_subject='$email_subject', email_message='$email_message' WHERE id_user='$user'");
        echo "<script>alert('Data diubah')</script>"; 

        if(!$query){
            die(mysqli_error($con));
            }
        header("Location: back-end.php?menu=website&main=email");
        exit;   
    }
}
if (isset($_POST['form_type']) && $_POST['form_type'] == 'contact') {
    $id_con = $_POST['id_con'];
    $contact_title = mysqli_real_escape_string($con, $_POST['contact_title']);
    $contact_link = mysqli_real_escape_string($con, $_POST['contact_link']);
    $contact_desc = mysqli_real_escape_string($con, $_POST['contact_desc']);

    // kode untuk menghapus
    // jika(if) dalam url/title(isset) mengambil/memiliki($_GET) nilai hapus yang memiliki nilai id (['hapus])
    if(isset($_POST['hapus'])){
        mysqli_query($con,"delete from contact WHERE id_user='$user' and id_contact=$id_con");
        echo "<script>alert('Data terhapus')</script>"; 
        header("Location: back-end.php?menu=website&main=contact");
        exit;   
    }
    
    //Kode untuk menyimpan
    if(isset($_POST['simpan'])){
        //untuk upload gambar
        $nama_file3 = '';
        if (!empty($_FILES['contact_logo']['name'])) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['contact_logo']['tmp_name']);
            $filename = basename($_FILES['contact_logo']['name']);
            
            if ($_FILES['contact_logo']['error'] !== 0) {
                echo "Upload error";
                header('Location: back-end.php');
                exit;
            }

            $allowedimg = ['image/jpeg','image/png', 'image/svg'];
            
            if (!in_array($mime, $allowedimg)) {
                echo "Invalid image type";
                header('Location: back-end.php');
                exit;
                }
                
                $filename = basename($_FILES['contact_logo']['name']);
                $nama_file3 = time() . "_" . uniqid() . "_photo_" . $filename;
                $direktori3 = "logo_contact/$nama_file3";

                if (!move_uploaded_file($_FILES['contact_logo']['tmp_name'], $direktori3)) {
                echo "Upload failed";
                header('Location: back-end.php');
                exit;
            }
        }
        //untuk simpan
        $stmt = $con->prepare("INSERT INTO contact VALUES('',? , ?, ?, ?, ?)");
        $stmt->bind_param("issss", $user, $contact_title,$contact_link,$contact_desc, $nama_file3 );  
        if (!$stmt->execute()) {
            die($stmt->error);
        }
        echo "<script>alert('Data tersimpan')</script>"; 
        header("Location: back-end.php?menu=website&main=contact");
        exit;   
    }

        //kode untuk update
    if (isset($_POST['update'])){
        if (!empty($_FILES['contact_logo']['name'])) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['contact_logo']['tmp_name']);
            $filename = basename($_FILES['contact_logo']['name']);
            
            if ($_FILES['contact_logo']['error'] !== 0) {
                echo "Upload error";
                header('Location: back-end.php');
                exit;
            }

            $allowedimg = ['image/jpeg','image/png', 'image/svg'];
            
            if (!in_array($mime, $allowedimg)) {
                echo "Invalid image type";
                header('Location: back-end.php');
                exit;
                }
                
                $filename = basename($_FILES['contact_logo']['name']);
                $nama_file3 = time() . "_" . uniqid() . "_photo_" . $filename;
                $direktori3 = "logo_contact/$nama_file3";

                if (!move_uploaded_file($_FILES['contact_logo']['tmp_name'], $direktori3)) {
                echo "Upload failed";
                header('Location: back-end.php');
                exit;
            }
        }
        $query = mysqli_query($con, "update contact set contact_title='$contact_title',contact_link='$contact_link', contact_desc='$contact_desc', contact_logo='$nama_file3' WHERE id_user='$user' and id_contact=$id_con");
        echo "<script>alert('Data diubah')</script>"; 

        if(!$query){
            die(mysqli_error($con));
            }
        header("Location: back-end.php?menu=website&main=contact");
        exit;   
    }
}
if (isset($_POST['form_type']) && $_POST['form_type'] == 'navbar') {
    $id_nav = $_POST['id_nav'];
    
    $navbar_one = mysqli_real_escape_string($con, $_POST['navbar_one']);
    $navbar_two = mysqli_real_escape_string($con, $_POST['navbar_two']);
    $navbar_three = mysqli_real_escape_string($con, $_POST['navbar_three']);
    $navbar_four = mysqli_real_escape_string($con, $_POST['navbar_four']);
    $navbar_five = mysqli_real_escape_string($con, $_POST['navbar_five']);

    // kode untuk menghapus
    // jika(if) dalam url/title(isset) mengambil/memiliki($_GET) nilai hapus yang memiliki nilai id (['hapus])
    if(isset($_POST['hapus'])){
        mysqli_query($con,"delete from navbar WHERE id_user='$user' ");
        echo "<script>alert('Data terhapus')</script>"; 
        header("Location: back-end.php?menu=website&main=navbar");
        exit;   
    }
    
    //Kode untuk menyimpan
    if(isset($_POST['simpan'])){
        //untuk upload gambar
        $nama_file3 = '';
        if (!empty($_FILES['navbar_logo']['name'])) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['navbar_logo']['tmp_name']);
            $filename = basename($_FILES['navbar_logo']['name']);
            
            if ($_FILES['navbar_logo']['error'] !== 0) {
                echo "Upload error";
                header('Location: back-end.php');
                exit;
            }

            $allowedimg = ['image/jpeg','image/png', 'image/svg'];
            
            if (!in_array($mime, $allowedimg)) {
                echo "Invalid image type";
                header('Location: back-end.php');
                exit;
                }
                
                $filename = basename($_FILES['navbar_logo']['name']);
                $nama_file3 = time() . "_" . uniqid() . "_photo_" . $filename;
                $direktori3 = "logo_navbar/$nama_file3";

                if (!move_uploaded_file($_FILES['navbar_logo']['tmp_name'], $direktori3)) {
                echo "Upload failed";
                header('Location: back-end.php');
                exit;
            }
        }
        //untuk simpan
        $stmt = $con->prepare("INSERT INTO navbar VALUES('', ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssss", $user, $navbar_one,$navbar_two, $navbar_three, $navbar_four, $navbar_five);
        if (!$stmt->execute()) {
            die($stmt->error);
        }
        echo "<script>alert('Data tersimpan')</script>"; 
        header("Location: back-end.php?menu=website&main=navbar");
        exit;   
    }

        //kode untuk update
    if (isset($_POST['update'])){
        $query = mysqli_query($con, "UPDATE navbar set navbar_one='$navbar_one', navbar_two='$navbar_two', navbar_three='$navbar_three', navbar_four='$navbar_four', navbar_five='$navbar_five' WHERE id_user='$user'");
        echo "<script>alert('Data diubah')</script>"; 

        if(!$query){
            die(mysqli_error($con));
            }
        header("Location: back-end.php?menu=website&main=navbar");
        exit;   
    }
}
if (isset($_POST['form_type']) && $_POST['form_type'] == 'user') {
    $id_use = $_POST['id_use'];
    $username = mysqli_real_escape_string($con, $_POST['username']);

    // kode untuk menghapus
    // jika(if) dalam url/title(isset) mengambil/memiliki($_GET) nilai hapus yang memiliki nilai id (['hapus])
    if(isset($_POST['hapus'])){
        mysqli_query($con,"delete from user WHERE id_user='$user' and id_user=$id_use");
        echo "<script>alert('Data terhapus')</script>"; 
        header("Location: back-end.php?menu=website&main=user");
        exit;   
    }
    
    if (isset($_POST['simpan'])) {
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $status = $_POST['status'];

    mysqli_query($con, "INSERT INTO user (username, password, status)
        VALUES ('$username', '$password', '$status')");

    echo "<script>alert('Data saved')</script>";
    echo "<script>document.location.href='?menu=user&main=userpage'</script>";
}

        //kode untuk update
    if (isset($_POST['update'])) {
    $id = $_GET['id'];
    $status = $_POST['status'];
    $password = $_POST['password'];

    // If password is filled → hash it
    if (!empty($password)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        mysqli_query($con, "UPDATE user SET username='$username', password='$hashed', status='$status' WHERE id_user='$id'");
    } else {
        // If empty → don't change password
        mysqli_query($con, "UPDATE user SET username='$username', status='$status' WHERE id_user='$id'");}
    echo "<script>alert('Data updated')</script>";
    echo "<script>document.location.href='?menu=user&main=userpage'</script>";
}
}
    ?>
    <!-- //kode untuk edit
    if(isset($_GET['edit'])){
        $ed=mysqli_query($con, "select * from education WHERE id_user='$user'");
        $edit=mysqli_fetch_array($ed);
    } -->