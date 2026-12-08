<?php
    session_start();
    include '../db_connect.php';
    require '../cartoon_pages/comments_include.php';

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
        <title>Adventure Time and Cold War alternations</title>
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
                <a class="navbar-brand" href="../index.php"><img src="images/gismo_logo.png" alt="Logo" class="img-fluid logo" /></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="../SearchPage.php">Search</a></li>
                        <li class="nav-item"><a class="nav-link" href="../userLoginPage.php">Capsule</a></li>
                        <li class="nav-item"><a class="nav-link active" aria-current="page" href="blog.php">Blog</a></li>
                    </ul>
                    <button id="themeToggle" type="button" onclick="darkMode()">
                      <?= $theme === 'dark' ? '𖤓˚࿔' : '࣪☾.' ?>
                </button>
                  <script>
                    function darkMode() {
                      const isDark = document.body.classList.toggle("dark");
                      const theme = isDark ? 'dark' : 'light';

                      document.getElementById('themeToggle').textContent = isDark ? '𖤓˚࿔' : '࣪☾.';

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
            </div>
        </nav><br>
       
        <div class="container"><a href="blog.php">&larr; Back to All Articles</a></div>
         <button onclick="topFunction()" id="backToTop" title="Go to top">↑</button>
        <!-- Page content-->
        <div class="container">
            <div class="row">
                <!-- Article column-->
                <div class="col-lg-8">
                    <article>
                        <!-- Post header-->
                        <header class="mb-4">
                            <!-- Post title-->
                            <h1 class="fw-bolder mb-1">Does Adventure Time actually portray the Cold War?</h1>
                            <!-- Post meta content-->
                            <div class="text-muted fst-italic mb-2">Posted on November 6, 2026 by Gismo</div>
                            <!-- Post categories-->
                            <a class="badge bg-secondary text-decoration-none link-light" href="#!">Conspiracy Theories</a>
                           
                        </header>

                         <figure class="mb-4">
                            <img class="img-fluid w-100 rounded" src="images/adv/war.jpg" alt="Mushroom War"
                                style="max-height: 450px; object-fit: cover;" />
                        </figure>
                        <!-- Post content-->
                        <!-- Post content-->
                        <section class="mb-5">
                            <div class="card mb-4">
                            
                                <div class="card-body">
                                    <div class="small text-muted">November 6, 2026</div>
                                    <h2 class="card-title h4">Mushroom War or as we would say Cold War...</h2>
                                    <p class="card-text">Theory about how Adventure Time includes historical facts hidden by the imaginary characters.
                                    </p>
                                    
                                   
                                    <p class="card-text">After watching “Adventure Time” and thinking about The Great Mushroom War as well as how it started, 
                                        we couldn’t help but think of how it relates to what happened on September 26 1983. On this date, an alarm went off in the Oko nuclear 
                                        system in the Soviet Union with the alert that an inbound missile from the United States was heading toward the country.

                                        Luckily, a man stationed at the command center named Stanislav Petrov saw that it was a false alarm and that it was actually a 
                                        satellite warning malfunction. Stanislav was given orders to retaliate but disobeyed and because of him, the world was not annihilated 
                                        in a nuclear Holocaust. However, Adventure Time takes place where this never happens and <i>Simon Petrikov</i> is based off <i>Stanislav Petrov</i>.
                                        <strong>Think about it.</strong>
                                    </p>

                                    
                                    <img src="images/adv/ice_king.jpg" alt="Simon" class="img-fluid rounded d-block mx-auto mb-3" />
                                    <p class="card-text"> Their names are similar and in this timeline we know that a war between the Soviet Union and the U.S. must have occurred 
                                        because of the Subway system in either New York or L.A. Furthermore, the fact that there’s German in the Candy Kingdom suggests that it was 
                                        most likely West Germany before the war. Bonn is also the capital of West Germany and Princess Bubblegum’s name is Bonnibel. Haribo, a popular 
                                        candy factory in Germany, is also located in Bonn.
                                    </p>

                                    <img src="images/adv/mush.jpg" alt="Mushroom War" class="img-fluid rounded d-block mx-auto mb-3" />
                                    <p class="card-text">Furthermore, Simon states that he bought the crown from an old dock worker in Scandinavia which means it is possible that he
                                         most likely lived in St. Petersburg at the time, a city close to where the Baltic states are in Russia. Also in the alternate timeline where Finn 
                                         wishes the Lich never exists, the Mushroom Bomb never explodes as Simon sacrifices himself to stop it (until it eventually does in the episode). Which
                                          means that no matter what Finn does, the bomb still goes off. Therefore, the Lich’s creation is inevitable.
                                        Given all this information, we can make a conclusion that the entire plot of Adventure Time takes place in an alternate timeline where
                                        the Cold War elevated to World War III during the 1980s. This is also evidenced by Simon singing to a young Marceline the theme song to 
                                        “Cheers”, an American TV sitcom which was popular during this period. Furthermore, Cody of Alternate History Hub does an excellent 
                                        analysis on this concept called <a href="https://m.youtube.com/watch?v=e3AzwBPnUxs">“What if the Cold War Went Nuclear?”</a></p>
                                
                                </div><!-- /card-body-->
                            </div><!-- /card-->
                        </section>
                    </article>
                </div><!-- /article column-->

                <!-- Sidebar column-->
                <div class="col-lg-4">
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
                </div><!-- /sidebar column-->

            </div><!-- /row-->
        </div><!-- /container-->


        <!--Comment Section-->
            <section class="mb-5" id="comments">
                 <?php renderComments($conn, 'article', 4, '../cartoon_pages/post_comment.php'); ?>
             </section>


        <!-- Footer-->
         <footer class="py-4 bg-dark">
        <div class="container footer-row">

          <div class="footer-side footer-left">
            <a class="btn btn-outline-light btn-floating m-1" href="#!" role="button" aria-label="Instagram">
              <i class="fab fa-instagram"></i>
            </a>
            <a class="btn btn-outline-light btn-floating m-1" href="#!" role="button" aria-label="GitHub">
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
