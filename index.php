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
                <img src="photo/1776672401_photo_WhatsApp Image 2026-04-10 at 15.30.27.jpeg" alt="" class="foto">
            </div>
            <div class="card">
            <b>Hello World!</b>
            <h1 class="sub-text">i am <strong>Muhamad Satria Abdullah</strong></h1>
            <p>I’m a student from SMK Farmako Medika Plus that excel at program engineer, i love Minecraft especially the commands stuff and have a great logical sense.</p>
            <div class="btn-grup">
                <a href="https://wa.me/085778652047" class="hire">Hire Me</a>
                <a href="CV/1776672401_cv_CV.pdf" download="<?php echo $data['home_cv'] ?>" class="cv">Download CV</a>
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
                    <div class="sekolah">
                        <div class="left-sekolah">
                            <h1>SD Negeri Harjasari 1</h1><p>Highly Active Student</p>
                        </div>
                        <img src="public/Logo1.png" alt="">
                    </div>
                    <div class="sekolah">
                        <div class="left-sekolah">
                            <h1>SD Negeri Harjasari 1</h1><p>Highly Active Student</p>
                        </div>
                        <img src="public/Logo1.png" alt="">
                    </div>
                    </div>
            <div class="experience"><h1>EXPERIENCE</h1>
                <ul>
                    <li><b>Website Build</b>
                    <p>Build a website using html, css, php and sql</p>
                    </li>
                    <li><b>Website Build</b>
                    <p>Build a website using html, css, php and sql</p>
                    </li>
                    <li><b>Website Build</b>
                    <p>Build a website using html, css, php and sql</p>
                    </li>
                    <li><b>Website Build</b>
                    <p>Build a website using html, css, php and sql</p>
                    </li>
                    <li><b>Website Build</b>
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
                    <ul class="carousel">      
                        <li class="item">
                            <img src="project_photo/Farmako Company Profile(Index).png" alt="" >
                            <b class="title">SMK FARMAKO MEDIKA PLUS COMPANY PROFILE</b>
                            <b class="year">2024 - 2025</b>
                            <p class="desc">Company profile berbasis website yang berfokus pada form pendaftaran</p>
                        </li>
                        <li class="item">
                            <img src="project_photo/Farmako Company Profile(Index).png" alt="" >
                            <b class="title">SMK FARMAKO MEDIKA PLUS COMPANY PROFILE</b>
                            <b class="year">2024 - 2025</b>
                            <p class="desc">Company profile berbasis website yang berfokus pada form pendaftaranCompany profile berbasis website yang berfokus pada form pendaftaranCompany profile berbasis website yang berfokus pada form pendaftaranCompany profile berbasis website yang berfokus pada form pendaftaranCompany profile berbasis website yang berfokus pada form pendaftaranCompany profile berbasis website yang berfokus pada form pendaftaran</p>
                        </li>
                        <li class="item">
                            <img src="project_photo/Farmako Company Profile(Index).png" alt="" >
                            <b class="title">SMK FARMAKO MEDIKA PLUS COMPANY PROFILE</b>
                            <b class="year">2024 - 2025</b>
                            <p class="desc">Company profile berbasis website yang berfokus pada form pendaftaran</p>
                        </li>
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
        <div class="container">
            <h1 class="title">My SKILL</h1>
            <div class="card">
                <div class="logo">
                    <ul>
                        <li>
                            <img src="profile/profile.png" alt="" data-title="HTML" data-desc="I use HTML to build website structure">
                            <img src="profile/profile.png" alt="">
                            <img src="profile/profile.png" alt="">
                            <img src="profile/profile.png" alt="">
                            <img src="profile/profile.png" alt="">
                            <img src="profile/profile.png" alt="">
                            <img src="profile/profile.png" alt="">
                            <img src="profile/profile.png" alt="">
                            <img src="profile/profile.png" alt="">
                        </li>
                    </ul>
                </div>
                <div id="skill-info" class="skill-info">
                    <h2 id="info-title"></h2>
                    <p id="info-desc"></p>
                </div>
            </div>
            <h1 class="title">My Tool</h1>
            <div class="card">
                <div class="logo">
                    <ul>
                        <li>
                            <img src="profile/profile.png" alt="">
                            <img src="profile/profile.png" alt="">
                            <img src="profile/profile.png" alt="">
                            <img src="profile/profile.png" alt="">
                            <img src="profile/profile.png" alt="">
                            <img src="profile/profile.png" alt="">
                            <img src="profile/profile.png" alt="">
                            <img src="profile/profile.png" alt="">
                            <img src="profile/profile.png" alt="">
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section id="contact">
        <h1 class="title">Contact Me</h1>
        <div class="container">
            <div class="card">
                <form action="" method="post">
                <div class="left">
                    <h2>Name</h2>
                    <input type="text" name="akun_nama">
                    <h2>Email</h2>
                    <input type="text" name="akun_email">
                    <h2>Subject</h2>
                    <input type="text" name="akun_subject">
                    <h2>Message</h2>
                    <textarea name="akun_pesan" id=""></textarea>
                    <input type="submit" name="akun_save" style="width: 25%;" class="btn-submit">
                </div>
                <div class="right"><h1 style="font-size: 28px;"> Let's Work Together</h1><div class="line"></div>
                <p style="margin-top: 2%;">Got you Interested Lets Chat</p><p>make our dream came true</p>
                <span>
                    <h2>Adress</h2>
                    <p><a href=""><img src="profile/profile.png" alt="" style="padding-right:0%; margin-right:10%;width: 50px; height:50px;"></a>Perum Berkah Caringin Garden, Jalan Lebak Wangi Sela Awi Blok G No.6, RT.1/RW.6, Caringin, Bogor</p>
                </span>
                <span>
                    <h2>Adress</h2>
                    <p><a href=""><img src="profile/profile.png" alt="" style="padding-right:0%; margin-right:10%;width: 50px; height:50px;"></a>Perum Berkah Caringin Garden, Jalan Lebak Wangi Sela Awi Blok G No.6, RT.1/RW.6, Caringin, Bogor</p>
                </span>
                <span>
                    <h2>Adress</h2>
                    <p><a href=""><img src="profile/profile.png" alt="" style="padding-right:0%; margin-right:10%;width: 50px; height:50px;"></a>Perum Berkah Caringin Garden, Jalan Lebak Wangi Sela Awi Blok G No.6, RT.1/RW.6, Caringin, Bogor</p>
                </span>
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
  </html>