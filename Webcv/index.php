<?php 
   include "web-system.php";
   if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
    }
        $sql=mysqli_query($con, "select * from home where status='active'");
        $no=0;
        $data=mysqli_fetch_array($sql);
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
          <nav>
            <a href="#home" class="active">Home </a>
            <a href="#education" class="">Education </a>
            <a href="#project" class="">Project </a>
            <a href="#skill" class="">Skill </a>
            <span class="indicator"></span>
          </nav>
          <a href="#contact" class="nav-text">Contact Me</a>
      </header>

    <section id="home">
        <div class="container">
            <div class="foto-wrap">
                <img src="photo/<?php echo $data['home_photo']?>" alt="" class="foto">
            </div>
            <div class="card">
            <b>Hello World!</b>
            <h1 class="sub-text">i am <strong><?php echo $data['home_name'] ?></strong></h1>
            <p><?php echo $data['name_description'] ?></p>
            <div class="btn-grup">
                <a href="https://wa.me/<?php echo $data['home_wa'] ?>" class="hire">Hire Me</a>
                <a href="./CV/<?php echo $data['home_cv'] ?>" download="<?php echo $data['home_cv'] ?>" class="cv">Download CV</a>
            </div>
            </div>
        </div>
    </section>

    <section id="education">
        <div class="container">
            <h1 class="title">EDUCATION</h1>
            <div class="edu-wrap">
                <div class="left">
                    <div class="sekolah">
                        <div class="left-sekolah">
                            <h1>SD Negeri Harjasari 1</h1><p>Highly Active Student</p>
                        </div>
                        <img src="public/Logo1.png" alt="">
                    </div>
                </div>
            <div class="experience"><h1>EXPERIENCE</h1>
                <ul>
                    <li><Strong>Website Build</Strong>
                    <p>Build a website using html, css, php and sql</p>
                    </li>
                </ul>
            </div>
            </div>
        </div>
    </section>

    <section id="project">
        <div class="container">
            <h1 class="title">MY PROJECT</h1>
                <div class="card">
                    <b>Nama Project</b>
                        <img src="./a.png" alt="" class="moving-project">
                </div>
        </div>
    </section>
    <section id="skill">Skill</section>
    <section id="contact">Contact</section>
    <script src="./script.js"></script>
  </body>
  </html>