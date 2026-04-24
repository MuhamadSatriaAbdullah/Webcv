    <?php
        session_start();
        $user = $_SESSION['id_user'];
        $name = $_SESSION['user'] ?? "error no id_user founded";
        include 'web-system.php';
        if($user){
            $check = mysqli_query($con, "SELECT * FROM user WHERE id_user='$user'");
            if(mysqli_num_rows($check) == 0){
                session_destroy();
                header("Location: back-end.php");
                exit;
            }
        }
        $menucontent = $_GET['menu'] ?? '';
        $maincontent = $_GET['main'] ?? '';
    ?>
    <html>
        <head>
            <title>Data Web</title>
            <link rel="stylesheet" href="backstyle.css">
        </head>
        <body>
            <?php if(!isset($_SESSION['login'])){ ?>
            <div class="login <?php echo isset($_SESSION['login']) ? 'hide' : ''; ?>">
                <form action="login_process.php" method="post">
                    <h1>Login</h1>
                    <b>Username</b>
                    <input type="text" name="username" required>
                    <b>Password</b>
                    <input type="password" name="password" required>
                    <button type="submit">Login</button>
                </form>
            </div>
        <?php
        } elseif(isset($_SESSION['Admin'])){ ?> 
            <div class="container">
                <div class="sidebar">
                    <h1 class="logo">Website CV</h1>
                    <div class="menu">
                    <span class="profile">
                        <img src="profile/profile.png" alt="" class="profile-icon">
                        <h4><?php echo $_SESSION['user']; ?></h4>
                        <h5><?php echo $_SESSION['status']; ?></h5>
                    </span>
                    <ul>
                        <li class="website">
                            <a href="<?php 
                                echo ($menucontent == 'website') 
                                    ? '?main=' . $maincontent        
                                    : '?menu=website&main=' . $maincontent; 
                                ?>" class="<?php if($menucontent == 'website') echo 'active' ?? ''; ?>">Website</a>
                                <div class="website-menu <?php if($menucontent == 'website') echo 'active' ?? ''; ?>">
                                    <ul>
                                        <li><a href="?menu=website&main=home" style="background: <?php if($maincontent == 'home') echo '#060a0e;' ?? ''; ?>">Home</a></li>
                                        <li><a href="?menu=website&main=education" style="background: <?php if($maincontent == 'education') echo '#060a0e;' ?? ''; ?>">Education</a></li>
                                        <li><a href="?menu=website&main=experience" style="background: <?php if($maincontent == 'experience') echo '#060a0e;' ?? ''; ?>">Experience</a></li>
                                        <li><a href="?menu=website&main=project" style="background: <?php if($maincontent == 'project') echo '#060a0e;' ?? ''; ?>">Project</a></li>
                                        <li><a href="?menu=website&main=skill" style="background: <?php if($maincontent == 'skill') echo '#060a0e;' ?? ''; ?>">Skill</a></li>
                                        <li><a href="?menu=website&main=tool" style="background: <?php if($maincontent == 'tool') echo '#060a0e;' ?? ''; ?>">Tool</a></li>
                                        <li><a href="?menu=website&main=contact" style="background: <?php if($maincontent == 'contact') echo '#060a0e;' ?? ''; ?>">Contact</a></li>
                                        <li><a href="?menu=website&main=navbar" style="background: <?php if($maincontent == 'navbar') echo '#060a0e;' ?? ''; ?>">Navbar</a></li>
                                    </ul>
                                </div>      
                            </li>
                            <li class="user">
                                <a href="<?php 
                                    echo ($menucontent == 'user') 
                                        ? '?main=' . $maincontent 
                                        : '?menu=user&main=' . $maincontent; 
                                    ?>"class="<?php if($menucontent == 'user') echo 'active' ?? ''; ?>">user</a>
                                <div class="user-menu <?php if($menucontent == 'user') echo 'active' ?? ''; ?>">
                                    <ul>
                                        <li><a href="?menu=user&main=profile" style="background: <?php if($maincontent == 'profile') echo '#060a0e;' ?? ''; ?>">Profile</a></li>
                                        <li><a href="?menu=user&main=userpage" style="background: <?php if($maincontent == 'userpage') echo '#060a0e;' ?? ''; ?>">Manage User</a></li>
                                    </ul>
                                </div>
                            </li>
                        </li>
                    </ul>
                </div>
                </div>
                <div class="main-content">
                    <div class="top-bar">
                        <div class="dashboard">
                        <!-- <h1>Dashboard </h1> <h1><?php echo $_SESSION['user']; ?></h1> -->
                        <a class="btn-id" href="cv_user.php">---></a>
                        </div>
                    </div>
                    <div class="body">
                        <div class="route">
                            <span class="route-text">
                                <?php 
                                switch ($menucontent){
                                case 'website':
                                    echo 'Website ';
                                    break;
                                case 'user':
                                    echo 'User ';
                                    break;
                                default:
                                    echo '<span style="opacity:0;">/</span>';
                                }
                                switch($maincontent){
                                case 'home' :
                                    echo '/ Home';
                                    break;
                                case 'education' :
                                    echo '/ Education';
                                    break;
                                case 'experience' :
                                    echo '/ Experience';
                                    break;
                                case 'project' :
                                    echo '/ Project';
                                    break;
                                case 'skill' :
                                    echo '/ Skill';
                                    break;
                                case 'tool' :
                                    echo '/ Tool';
                                    break;
                                case 'email' :
                                    echo '/ email';
                                    break;
                                case 'contact' :
                                    echo '/ Contact';
                                    break;
                                case 'navbar' :
                                    echo '/ Navbar';
                                    break;
                                case 'profile' :
                                    echo '/ Profile';
                                    break;
                                case 'user' :
                                    echo '/ Manage user';
                                    break;
                                default :
                                    echo "";
                            }
                            ?>
                            </span>
                        </div>
                        <div class="container-main">
                            <?php
                            $maincontent = $_GET['main'] ?? /* default page */ 'home.php' ;
                            switch($maincontent){
                                case 'home' :
                                    include 'home.php';
                                    break;
                                case 'education' :
                                    include 'education.php';
                                    break;
                                case 'experience' :
                                    include 'experience.php';
                                    break;
                                case 'project' :
                                    include 'project.php';
                                    break;
                                case 'skill' :
                                    include 'skill.php';
                                    break;
                                case 'tool' :
                                    include 'tool.php';
                                    break;
                                case 'contact' :
                                    include 'contact.php';
                                    break;
                                case 'email' :
                                    include 'email.php';
                                    break;
                                case 'navbar' :
                                    include 'navbar.php';
                                    break;
                                case 'profile' :
                                    include 'profile.php';
                                    break;
                                case 'userpage' :
                                    include 'userpage.php';
                                    break;
                                default :
                                    include 'profile.php';
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        <?php } else { ?>
        <div class="container">
                <div class="sidebar">
                    <h1 class="logo">Website CV</h1>
                    <div class="menu">
                    <span class="profile">
                        <img src="profile/profile.png" alt="" class="profile-icon">
                        <h4><?php echo $_SESSION['user']; ?></h4>
                        <h5><?php echo $_SESSION['status']; ?></h5>
                    </span>
                    <ul>
                        <li class="website">
                            <a href="<?php 
                                echo ($menucontent == 'website') 
                                    ? '?main=' . $maincontent        
                                    : '?menu=website&main=' . $maincontent; 
                                ?>" class="<?php if($menucontent == 'website') echo 'active' ?? ''; ?>">Website</a>
                                <div class="website-menu <?php if($menucontent == 'website') echo 'active' ?? ''; ?>">
                                    <ul>
                                        <li><a href="?menu=website&main=home" style="background: <?php if($maincontent == 'home') echo '#060a0e;' ?? ''; ?>">Home</a></li>
                                        <li><a href="?menu=website&main=education" style="background: <?php if($maincontent == 'education') echo '#060a0e;' ?? ''; ?>">Education</a></li>
                                        <li><a href="?menu=website&main=experience" style="background: <?php if($maincontent == 'experience') echo '#060a0e;' ?? ''; ?>">Experience</a></li>
                                        <li><a href="?menu=website&main=project" style="background: <?php if($maincontent == 'project') echo '#060a0e;' ?? ''; ?>">Project</a></li>
                                        <li><a href="?menu=website&main=skill" style="background: <?php if($maincontent == 'skill') echo '#060a0e;' ?? ''; ?>">Skill</a></li>
                                        <li><a href="?menu=website&main=tool" style="background: <?php if($maincontent == 'tool') echo '#060a0e;' ?? ''; ?>">Tool</a></li>
                                        <li><a href="?menu=website&main=contact" style="background: <?php if($maincontent == 'contact') echo '#060a0e;' ?? ''; ?>">Contact</a></li>
                                        <li><a href="?menu=website&main=navbar" style="background: <?php if($maincontent == 'navbar') echo '#060a0e;' ?? ''; ?>">Navbar</a></li>
                                        <li><a href="?menu=website&main=profile" style="background: <?php if($maincontent == 'profile') echo '#060a0e;' ?? ''; ?>">Profile</a></li>
                                    </ul>
                                </div>      
                            </li>
                        </li>
                    </ul>
                </div>
                </div>
                <div class="main-content">
                    <div class="top-bar">
                        <div class="dashboard">
                        <!-- <h1>Dashboard </h1> <h1><?php echo $_SESSION['user']; ?></h1> -->
                        <a class="btn-id" href="cv_user.php">---></a>
                        </div>
                    </div>
                    <div class="body">
                        <div class="route">
                            <span class="route-text">
                                <?php 
                                switch ($menucontent){
                                case 'website':
                                    echo 'Website ';
                                    break;
                                case 'user':
                                    echo 'User ';
                                    break;
                                default:
                                    echo '<span style="opacity:0;">/</span>';
                                }
                                switch($maincontent){
                                case 'home' :
                                    echo '/ Home';
                                    break;
                                case 'education' :
                                    echo '/ Education';
                                    break;
                                case 'experience' :
                                    echo '/ Experience';
                                    break;
                                case 'project' :
                                    echo '/ Project';
                                    break;
                                case 'skill' :
                                    echo '/ Skill';
                                    break;
                                case 'tool' :
                                    echo '/ Tool';
                                    break;
                                case 'email' :
                                    echo '/ email';
                                    break;
                                case 'contact' :
                                    echo '/ Contact';
                                    break;
                                case 'navbar' :
                                    echo '/ Navbar';
                                    break;
                                case 'profile' :
                                    echo '/ Profile';
                                    break;
                                case 'user' :
                                    echo '/ Manage user';
                                    break;
                                default :
                                    echo "";
                            }
                            ?>
                            </span>
                        </div>
                        <div class="container-main">
                            <?php
                            $maincontent = $_GET['main'] ?? /* default page */ 'home.php' ;
                            switch($maincontent){
                                case 'home' :
                                    include 'home.php';
                                    break;
                                case 'education' :
                                    include 'education.php';
                                    break;
                                case 'experience' :
                                    include 'experience.php';
                                    break;
                                case 'project' :
                                    include 'project.php';
                                    break;
                                case 'skill' :
                                    include 'skill.php';
                                    break;
                                case 'tool' :
                                    include 'tool.php';
                                    break;
                                case 'contact' :
                                    include 'contact.php';
                                    break;
                                case 'email' :
                                    include 'email.php';
                                    break;
                                case 'navbar' :
                                    include 'navbar.php';
                                    break;
                                case 'profile' :
                                    include 'profile.php';
                                    break;
                                case 'userpage' :
                                    include 'userpage.php';
                                    break;
                                default :
                                    include 'profile.php';
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        <style> /* USER */</style>
        <?php } ?>
        <script src="jsscriptback.js"></script>
        </body>
    </html>