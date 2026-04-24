
<?php 
session_start();
$user = $_SESSION['id_user'];
include 'web-system.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
if (isset($_POST['akun_save'])) {

    $name = $_POST['email_nama'];
    $email = $_POST['email_mail'];
    $subject = $_POST['email_subject'];
    $message = $_POST['email_message'];

    $mail = new PHPMailer(true);

    try {
        // SMTP config
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'muhamadsatriaabdullah0@gmail.com'; // YOUR GMAIL
        $mail->Password   = 'ssrp zhck vskh nblw';   // APP PASSWORD
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Sender & receiver
        $mail->setFrom('muhamadsatriaabdullah0@gmail.com', 'Website CV');
        $mail->addAddress('muhamadsatriaabdullah0@gmail.com'); // where you receive

        // Email content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = "
            <h3>New Contact Message</h3>
            <p><b>Name:</b> $name</p>
            <p><b>Email:</b> $email</p>
            <p><b>Message:</b><br>$message</p>
        ";

        $mail->send();
        echo "<script>alert('Message sent successfully!')</script>";
        header("Location: cv_user.php");

    } catch (Exception $e) {
        echo "Error: {$mail->ErrorInfo}";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
  <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Document</title>
      <link rel="stylesheet" href="pagestyle.css">
  </head>
  <body>
      <header>
        <?php 
        $sql=mysqli_query($con, "select * from navbar where id_user = '$user'");
        $no=0;
        $navbar=mysqli_fetch_array($sql)
        ?>
          <nav>
            <a href="#home" class="active"><?= !empty($navbar) ? ($navbar['navbar_one'] ?? '') : 'Home' ?></a>
            <a href="#education" class=""><?= !empty($navbar) ? ($navbar['navbar_two'] ?? '') : 'Education' ?></a>
            <a href="#project" class=""><?= !empty($navbar) ? ($navbar['navbar_three'] ?? '') : 'Project' ?></a>
            <a href="#skill" class=""><?= !empty($navbar) ? ($navbar['navbar_four'] ?? '') : 'Skill' ?></a>
            <span class="indicator"></span>
          </nav>
          <a href="#contact" class="nav-text"><?= !empty($navbar) ? ($navbar['navbar_five'] ?? '') : 'Contact Me' ?></a>
      </header>

    <section id="home">
        <?php 
        $sql = mysqli_query($con, "select * from home where id_user = '$user'");
        $home = mysqli_fetch_array($sql);
        ?>
        <div class="container">
            <div class="foto-wrap">
                <img src="photo/<?= !empty($home) ? ($home['home_photo'] ?? '') : 'default.png' ?>" alt="" class="foto">
            </div>
            <div class="card">
            <b>Hello World!</b>
            <h1 class="sub-text">i am <strong><?php echo $home['home_name'] ?? 'No Name' ?></strong></h1>
            <p><?php echo $home['name_description'] ?? 'No Description' ?></p>
            <div class="btn-grup">
                <a href="<?php echo "$home[home_wa]" ?>" class="hire">Hire Me</a>
                <a href="CV/<?php echo $home['home_cv'] ?>" download="<?php echo $home['home_cv'] ?>" class="cv">Download CV</a>
            </div>
            </div>
        </div>
    </section>

    <section id="education">
        <?php 
        $sql=mysqli_query($con, "select * from education where id_user = '$user'");
        $no=0;
        $educationList = [];
        while ($row = mysqli_fetch_assoc($sql)) {
            $educationList[] = $row;
        }
        $id = $_GET['id'] ?? null;
        $education = null;
        if ($id) {
            $result = mysqli_query($con, "SELECT * FROM education WHERE id_education='$id'");
            $education = mysqli_fetch_assoc($result);
        }
        ?>
        <div class="container">
            <h1 class="title"><?php echo "$navbar[navbar_two]" ?></h1>
            <div class="edu-wrap">
                <div class="left">
                    <?php foreach ($educationList as $row) { ?>
                    <div class="sekolah">
                        <div class="left-sekolah">
                            <h1><?= $row['edu_sekolah']; ?></h1><p><?= $row['edu_title'];  ?> </p>
                        </div>
                        <img src="logo/<?=  $row['edu_logo'];?>" alt="">
                        </div>
                        <?php } ?>
                    </div>
            <div class="experience"><h1>EXPERIENCE</h1>
            <?php 
            $sql=mysqli_query($con, "select * from experience where id_user = '$user'");
            $no=0;
            $experienceList = [];
            while ($row = mysqli_fetch_assoc($sql)) {
                $experienceList[] = $row;
            }
            $id = $_GET['id'] ?? null;
            $experience = null;
            if ($id) {
                $result = mysqli_query($con, "SELECT * FROM experience WHERE id_experience='$id'");
                $experience = mysqli_fetch_assoc($result);
            }
            ?>
                <ul>
                    <?php 
                    foreach($experienceList as $row){
                    ?>
                    <li><b><?= $row['exp_subject']; ?></b>
                    <p><?= $row['exp_desc'] ?></p>
                    </li>
                    <?php } ?>
                </ul>
            </div>
            </div>
        </div>
    </section>

    <section id="project">
        <?php 
        $sql=mysqli_query($con, "select * from project where id_user = '$user'");
        $no=0;
        $projectList = [];
        while ($row = mysqli_fetch_assoc($sql)) {
            $projectList[] = $row;
        }
        $id = $_GET['id'] ?? null;
        $project = null;
        if ($id) {
            $result = mysqli_query($con, "SELECT * FROM project WHERE id_project='$id'");
            $project = mysqli_fetch_assoc($result);
        }
        ?>
        <div class="container">
            <h1 class="title"><?php echo "$navbar[navbar_three]" ?></h1>
                <div class="card">
                    <ul class="carousel">      
                        <?php foreach ($projectList as $row){ ?>
                        <li class="item">
                            <img src="project_photo/<?= $row['project_img'] ?? 'default.png' ?>" alt="" >
                            <b class="title"><?= $row['project_name'] ?? 'No title' ?></b> 
                            <b class="year"><?= $row['project_start_year'] ?? 'No'?> - <?= $row['project_end_year'] ?? ' Year' ?></b>
                            <p class="desc"><?= $row['project_desc'] ?? 'No Description' ?></p>
                        </li>
                        <?php } ?>
                    </ul>
                    <br>
                    <div class="project-contain">
                        
                    </div>
                    <div class="btn">
                        <button id="prevBtn">Prev</button><button id="nextBtn">Next</button>
                    </div>
                </div>
        </div>
    </section>

    <section id="skill">
        <?php 
        $sql=mysqli_query($con, "select * from skill where id_user = '$user'");
        $no=0;
        $skillList = [];
        while ($row = mysqli_fetch_assoc($sql)) {
            $skillList[] = $row;
        }
        $id = $_GET['id'] ?? null;
        $skill = null;
        if ($id) {
            $result = mysqli_query($con, "SELECT * FROM skill WHERE id_skill='$id'");
            $skill = mysqli_fetch_assoc($result);
        }
        ?>
        <div class="container">
            <h1 class="title">My <?php echo "$navbar[navbar_four]" ?></h1>
            <div class="card">
                <div class="logo">
                    <ul>
                        <li>
                            <?php foreach($skillList as $row) {?>
                            <img src="logo_skill/<?= $row['skill_logo'] ?? 'default.png' ?>" alt="" data-title="<?= $row['skill_title'] ?? 'No Name'?>" data-desc="<?= $row['skill_desc'] ?? 'No Description' ?>">
                            <?php } ?>
                        </li>
                    </ul>
                </div>
                <div id="skill-info" class="skill-info">
                    <h2 id="info-title"></h2>
                    <p id="info-desc"></p>
                </div>
            </div>
            <?php 
            $sql=mysqli_query($con, "select * from tool where id_user = '$user'");
            $no=0;
            $toolList = [];
            while ($row = mysqli_fetch_assoc($sql)) {
                $toolList[] = $row;
            }
            $id = $_GET['id'] ?? null;
            $tool = null;
            if ($id) {
                $result = mysqli_query($con, "SELECT * FROM tool WHERE id_tool='$id'");
                $tool = mysqli_fetch_assoc($result);
            }
            ?>
            <h1 class="title">My Tool</h1>
            <div class="card">
                <div class="logo">
                    <ul>
                        <li>
                            <?php 
                            foreach($toolList as $row){ ?>
                            <img src="logo_tool/<?= $row['tool_logo'] ?? 'default.png' ?>" alt="" data-title="<?= $row['tool_title'] ?? 'No Name' ?>" data-desc="<?= $row['tool_desc'] ?>">
                            <?php } ?>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section id="contact">
        <?php 
        $sql=mysqli_query($con, "select * from contact where id_user = '$user'");
        $no=0;
        $contactList = [];
        while ($row = mysqli_fetch_assoc($sql)) {
            $contactList[] = $row;
        }
        $id = $_GET['id'] ?? null;
        $contact = null;
        if ($id) {
            $result = mysqli_query($con, "SELECT * FROM contact WHERE id_contact='$id'");
            $contact = mysqli_fetch_assoc($result);
        }
        ?>
        <h1 class="title"><?php echo "$navbar[navbar_five]" ?></h1>
        <div class="container">
            <div class="card">
                <form method="post">
                <div class="left">
                    <h2>Name</h2>
                    <input type="text" name="email_nama" required>
                    <h2>Email</h2>
                    <input type="email" name="email_mail" required>
                    <h2>Subject</h2>
                    <input type="text" name="email_subject" required>
                    <h2>Message</h2>
                    <textarea name="email_message" id="" required></textarea>
                    <input type="submit" name="akun_save" style="width: 25%;" class="btn-submit">
                </div>
                <div class="right"><h1 style="font-size: 28px;"> Let's Work Together</h1><div class="line"></div>
                <p style="margin-top: 2%;">Got you Interested Lets Chat</p><p>make our dream came true</p>
                <span>
                    <?php foreach($contactList as $row) { ?>
                    <h2><?= $row['contact_title'] ?></h2>
                    <p><a href="<?= $row['contact_link'] ?>" target="_blank"><img src="logo_contact/<?= $row['contact_logo'] ?>" alt="" style="padding-right:0%; margin-right:10%;width: 50px; height:50px;"></a><?= $row['contact_desc'] ?></p>
                </span>
                <?php } ?>
            </div>
            </form>
            </div>
        </div>
    </section>
    <script src="script.js?v=2"></script>
  </body>
  <div id="popup" class="popup">
  <div class="popup-content">
    <span id="close">&times;</span>
    <h2 id="popup-title"></h2>
    <p id="popup-desc"></p>
  </div>
</div>
  </body>
  </html>