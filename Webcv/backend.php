  <?php
    include 'web-system.php';
  ?>
  <!DOCTYPE html>
  <html lang="en">
  <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Document</title>
      <link rel="stylesheet" href="backpagestyle.css">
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
        <form action="" method="post" enctype="multipart/form-data">
        <div class="container">
            <span  class="photo-input"> Input photo <input type="file" id="imgInput" onchange="previewFile(event, 'imgInput')" name="home_photo"></span>
            <div class="foto-wrap">
                <img id="imgInput" class="foto">
            </div>
            <div class="card">
            <b>Hello World!</b>
            <h1 class="sub-text">i am <strong><input type="text" name="home_name" class="home_name" placeholder="Enter your name"></strong></h1>
                <p><textarea name="name_description" id="" placeholder="Enter your description"></textarea></p>
            <div class="btn-grup">
                <a href="#" class="hire"><input id="num" type="number" oninput="limitLength(this)" name="home_wa" placeholder="Input no telp" class="home_wa"></a>
                <a href="#contact" class="cv"><input type="file" class="home_cv" name="home_cv"></a>
            </div>
            </div>
        </div>
        <?php
            $sql=mysqli_query($con, "select id_home from home");
            $no=0;
        ?>
        <div class="submit"><span class="input-id">id <select name="id_home" id=""><?php
        while ($data=mysqli_fetch_array($sql)){
            echo "<option value="; echo $data['id_home'];"></option>" ;}
        ?></tr>
            </select></span>
        <input type="submit" name="edit" value="edit" style="background: rgb(133, 133, 133);">
        <input type="submit" name="save" value="save" style="background: rgb(10, 201, 10);">
        </div>
        </form>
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
                <h1>SD Harjasari 1</h1><p>Highly Active Student</p>
            </div>
            <div class="sekolah">
                <h1>SD Harjasari 1</h1><p>Highly Active Student</p>
            </div>
            </div>
            <div class="experience"><h1>EXPERIENCE</h1>
                <ul>
                    <li><Strong>Website Build</Strong>
                    Build a website using html, css, php and sql
                    </li>
                </ul>
            </div>
            </div>
        </div>
    </section>

    <section id="project">Project</section>
    <section id="skill">Skill</section>
    <section id="contact">Contact</section>

      <script>function previewFile(event, previewId) {
    const file = event.target.files[0];
    if (!file) return;
    const preview = document.getElementById(previewId);
    const url = URL.createObjectURL(file);

    if (preview.tagName === "IMG") {
        preview.src = url;
    } else if (preview.tagName === "IFRAME") {
        preview.src = url;
    }

    preview.style.display = "block";
}</script>
  </body>
  </html>