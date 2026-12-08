<?php
include '../db_connect.php';


  $allowed = ['light', 'dark'];
    $theme = $_COOKIE['theme'] ?? 'light';
    if(!in_array($theme, $allowed, true)) $theme = 'light';
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Blog | Gismo</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="../img/favicon.ico" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles.css" rel="stylesheet" />
        <link href="../css/style_gismo.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
        
    </head>
    <body class="<?= $theme === 'dark' ? 'dark' : ''?>">
        <!-- Responsive navbar-->
       
         <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand" href="../index.php"><img src="images/gismo_logo.png" alt="Logo"class="img-fluid logo"/></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link"  href="../index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="../SearchPage.php">Search</a></li>
                        <li class="nav-item"><a class="nav-link active" aria-current="page" href="blog.php">Blog</a></li>
                    </ul>
                     
                </div>
                <a href="../userLoginPage.php" class="profile-btn" aria-label="Profile"></a>
                 <button id="themeToggle" type="button" onclick="darkMode()">
                      <?= $theme === 'dark' ? '𖤓˚࿔' : 'ִֶָ࣪☾.' ?>
                </button>
                  <script>
                    function darkMode() {
                      const isDark = document.body.classList.toggle("dark");
                      const theme = isDark ? 'dark' : 'light';

                      document.getElementById('themeToggle').textContent = isDark ? '𖤓˚࿔' : 'ִֶָ࣪☾.';

                      fetch('../theme/set_theme.php', {
                        method: 'POST',
                        headers: {'Content-Type':'application/x-www-form-urlencoded'},
                        body: 'theme=' + encodeURIComponent(theme)
                      });
                      // let element = document.body;
                      // element.classList.toggle("dark");
                    }
                    
                  </script>
            </div>
             
        </nav>
        <!-- Page header with logo and tagline-->
        <header class="py-5 bg-light border-bottom mb-4">
            <div class="container">
                <div class="text-center my-5">
                    <h1 class="fw-bolder">Welcome to home of articles about your favourite shows!</h1>
                    <p class="lead mb-0">Discover the latest news and reviews about your favourite TV shows and movies.</p>
                </div>
            </div>
        </header>
        
        <!-- Page content-->
        <div class="container">
            <div class="row">
                <!-- Blog entries-->
                <div class="col-lg-8">
                    <!-- Featured blog post-->
                    <div class="card mb-4" id="avatar">
                        <a href="avatar_pairings.php"><img class="card-img-top avatar" src="images/avatar_pairings.jpg" alt="Avatar Pairings" /></a>
                        <div class="card-body">
                            <div class="small text-muted">November 1, 2026</div>
                             <div class="small text-muted">Pairings</div>
                            <h2 class="card-title">Avatar pairings</h2>
                            <p class="card-text">Most popular Avatar pairings! Would you agree? Or you have other preferences?</p>
                            <a class="btn btn-primary" href="avatar_pairings.php">Read more →</a>
                        </div>
                    </div>
                    <!-- Nested row for non-featured blog posts-->
                    <div class="row">
                        <div class="col-lg-6" id="scooby">
                            <!-- Blog post-->
                            <div class="card mb-4">
                                <a href="scooby_doo.php"><img class="card-img-top scooby" src="images/scooby_natural.jpg" alt="Scooby-Natural" /></a>
                                <div class="card-body">
                                    <div class="small text-muted">November 1, 2026</div>
                                     <div class="small text-muted">Feats</div>
                                    <h2 class="card-title h4">Scooby-Doo vs Winchesters</h2>
                                    <p class="card-text">Zoinks! Scooby-Doo and Winchesters at the same place... I am scared to imagine how haunted that place is!</p>
                                    <a class="btn btn-primary" href="scooby_doo.php">Read more →</a>
                                </div>
                            </div>
                            <!-- Blog post-->
                            <div class="card mb-4" id="vampire">
                                <a href="vampires.php"><img class="card-img-top vampires" src="images/vampires_school.jpg" alt="The school for vampires" /></a>
                                <div class="card-body">
                                    <div class="small text-muted">November 1, 2026</div>
                                     <div class="small text-muted">Interesting Facts</div>
                                    <h2 class="card-title h4">The School for Vampires niche show?</h2>
                                    <p class="card-text">Have you ever seen a "Romeo and Juliet" story but with vampiric vibes?</p>
                                    <a class="btn btn-primary" href="vampires.php">Read more →</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <!-- Blog post-->
                            <div class="card mb-4" id="adv">
                                <a href="adv_time.php"><img class="card-img-top mushroom" src="images/adv_war.jpg" alt="Aventure Time Mushroom War" /></a>
                                <div class="card-body">
                                    <div class="small text-muted">November 1, 2026</div>
                                     <div class="small text-muted">Conspiracy Theories</div>
                                    <h2 class="card-title h4">Does Adventure Time actually portray an alternate end to the cold war?</h2>
                                    <p class="card-text">The conspiracy theory of Cold War picture in Adventure Time... Is it true or just completely off the wall?</p>
                                    <a class="btn btn-primary" href="adv_time.php">Read more →</a>
                                </div>
                            </div>
                            <!-- Blog post-->
                            <div class="card mb-4" id="bill">
                                <a href="bill_cipher.php"><img class="card-img-top cipher" src="images/bill_cipher.jpg" alt="Bill Cipher" /></a>
                                <div class="card-body">
                                    <div class="small text-muted">November 1, 2026</div>
                                    <div class="small text-muted">Conspiracy Theories</div>
                                    <h2 class="card-title h4">Do you have a feeling that Bill Ciper is still alive?</h2>
                                    <p class="card-text">At the end of Gravity Falls, we're lead to believe that Bill Cipher is gone for good. But what if that weren't the case?</p>
                                    <a class="btn btn-primary" href="bill_cipher.php">Read more →</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Pagination
                    <nav aria-label="Pagination">
                        <hr class="my-0" />
                        <ul class="pagination justify-content-center my-4">
                            <li class="page-item disabled"><a class="page-link" href="#" tabindex="-1" aria-disabled="true">Newer</a></li>
                            <li class="page-item active" aria-current="page"><a class="page-link" href="#!">1</a></li>
                            <li class="page-item"><a class="page-link" href="#!">2</a></li>
                            <li class="page-item"><a class="page-link" href="#!">3</a></li>
                            <li class="page-item disabled"><a class="page-link" href="#!">...</a></li>
                            <li class="page-item"><a class="page-link" href="#!">15</a></li>
                            <li class="page-item"><a class="page-link" href="#!">Older</a></li>
                        </ul>
                    </nav> -->
                </div>
                <!-- Side widgets-->
                <div class="col-lg-4">
                    <!-- Search widget-->
                    <div class="card mb-4">
                        <div class="card-header">Search</div>
                        <div class="card-body">
                            <div class="input-group">
                                <input class="form-control" type="text" placeholder="Enter search term..." aria-label="Enter search term..." aria-describedby="button-search" />
                                <button class="btn btn-primary" id="button-search" type="button">Go!</button>
                            </div>
                        </div>
                    </div>
                    <!-- Categories widget-->
                    <div class="card mb-4">
                        <div class="card-header">Categories</div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-6">
                                    <ul class="list-unstyled mb-0">
                                        <li><a href="#bill">Conspiracy Theories</a></li>
                                        <li><a href="#avatar">Pairings</a></li>
                                        <li><a href="#scooby">Feats</a></li>
                                    </ul>
                                </div>
                                <div class="col-sm-6">
                                    <ul class="list-unstyled mb-0">
                                        <li><a href="#vampire">Interesting Facts</a></li>
                                        <li><a href="#!">Memes</a></li>
                                        <li><a href="#art">Fan Art</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Side widget-->
                    <div class="card mb-4" id="art">
                        <div class="card-header">Newest Fan Arts</div>
                        <div class="card-body">
                            <div class="fanart-grid">
                                <a class="fanart" href="#">
                                    <img src="images/adventure_time.jpg" alt="The Creation of Lemongrab">
                                    <span class="fanart-title">The Creation of Lemongrab</span>
                                    <span class="fanart-artist">by PurpleKecleon</span>
                                </a>
                                <a class="fanart" href="https://www.instagram.com/p/CwIOHVSLLv1/?img_index=1" target="_blank" rel="noopener">
                                    <img src="images/monster_high.jpg" alt="Monster High">
                                    <span class="fanart-title">Monster High</span>
                                    <span class="fanart-artist">by artovbros</span>
                                </a>
                                <a class="fanart" href="https://www.instagram.com/p/DEaRGDNIll3/?img_index=1" target="_blank" rel="noopener">
                                    <img src="images/scooby.jpg" alt="Scooby Gang">
                                    <span class="fanart-title">Scooby Gang</span>
                                    <span class="fanart-artist">by karolushek</span>
                                </a>
                                <a class="fanart" href="https://x.com/sevenreii/status/1829973936630566946" target="_blank" rel="noopener">
                                    <img src="images/gravity_falls.jpg" alt="Mabel and Dipper">
                                    <span class="fanart-title">Birthday Gravity Falls</span>
                                    <span class="fanart-artist">by sevenreii</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer-->
        <footer class="py-4 bg-dark">
        <div class="container footer-row">

          <div class="footer-side footer-left">
            <a class="btn btn-outline-light btn-floating m-1" href="#!" role="button" aria-label="Instagram">
              <i class="fab fa-instagram"></i>
            </a>
            <a class="btn btn-outline-light btn-floating m-1" href="https://rb.gy/k8o434" role="button" aria-label="GitHub">
              <i class="fab fa-github"></i>
            </a>
          </div>

          <a class="footer-logo" href="../index.php">
            <img src="../img/gismo_logo.png" alt="Gismo logo">
          </a>

          <p class="footer-side footer-right m-0 text-white">copyright &copy; Gismo 2026</p>

        </div>
      </footer>
        


        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        
    </body>
</html>
