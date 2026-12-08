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
        <title>Bill Cipher is still ALIVE</title>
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
                        <li class="nav-item"><a class="nav-link" href="userLoginPage.php">Capsule</a></li>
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
                            <h1 class="fw-bolder mb-1">Bill Cipher is still alive?</h1>
                            <!-- Post meta content-->
                            <div class="text-muted fst-italic mb-2">Posted on November 6, 2026 by Gismo</div>
                            <!-- Post categories-->
                            <a class="badge bg-secondary text-decoration-none link-light" href="#!">Conspiracy Theories</a>
                           
                        </header>

                         <figure class="mb-4">
                            <img class="img-fluid w-100 rounded" src="images/gravity/bill_diary.jpg" alt="Bill In Diary"
                                style="max-height: 450px; object-fit: cover;" />
                        </figure>
                        <!-- Post content-->
                        <!-- Post content-->
                        <section class="mb-5">
                            <div class="card mb-4">
                            
                                <div class="card-body">
                                    <div class="small text-muted">November 6, 2026</div>
                                    <h2 class="card-title h4">Would you believe that Bill Cipher is still alive?</h2>
                                    <p class="card-text">Theory about Gravity Falls... We can not prove is this true, but just some suggestions from fans would be listed in this article.
                                                        But we would like to believe that he did not, so such interesting series would continue to be shown on our TVs.
                                    </p>
                                    <img src="images/gravity/stan_bill.jpg" alt="Stanley and Bill" class="img-fluid rounded d-block mx-auto mb-3" />
                                    <h3 class="card-title h6">Bill Cipher resides inside the mind of Stanley Pines</h3>
                                    <p class="card-text">In the last episode of the series, Alex Hirsch made fans understand that, somewhere in the 
                                                        Northwest American forests, there was a  real-life statue of Bill Cipher. So, he decided to 
                                                        create an ARG in which the fans had to look for the statue with clues he had left over the world.
                                                        The last of the four rules was that no matter what if they found the statue, the fans should not shake its
                                                        outstretched hand.
                                                        <i>One of the most curious things about this hunt is that it seemed to be led by  Grunkle Stan, since many 
                                                            of the clues were related to him...
                                                        </i>
                                                        When fans found the statue, there was a box burried in fron of it. It contained a special copy of Journal 3, in 
                                                        which there was a drawing of Stan, Soos and McGucket. If you looked at the drawing with the black light provided
                                                        in the box, you would see an invisible drawing of Bill right behind Stan's head. Along with other items,
                                                        there was a pen drive with an audio file of Stan singing the song <strong>"We'll meet again"</strong>. 
                                                        Afterwards, he encourages you to shake the hand, even though it is against the rules... 
                                    </p>

                                    <img src="images/gravity/axolotl.jpg" alt="Axolotl and twins" class="img-fluid rounded d-block mx-auto mb-3" />
                                     <h3 class="card-title h6">Axolotl Involvement</h3>
                                    <p class="card-text"> Bill's dying message was: <i>'A-X-O-L-O-T-L, my time has come to burn! I invoke the ancient power that I may return!'</i>
                                                        The Axolotl is the god in the Gravity Falls universe. In the book "Dipper and Mabel and the Curse of Time Pirates' Treasure" there is one
                                                        bit that Alex Hirsch himslef said was canon - it was when Dipper aand Mabel met the Axolotl.

                                                        Dipper asks Axolotl if Bill is still alive, and the god respons with: 
                                                            <p><em>"Sixty degrees that come in threes. watches from birch trees.</em><br>
                                                            <em>Saw his own dimension burn</em><br>
                                                            <em>Misses home and can't return</em><br>
                                                            <em>Says he's happy. He's a liar</em><br>
                                                            <em>Blame the arson for the fire</em><br>
                                                            <em>If he wants to shirk the blame </em><br>
                                                            <em>He'll have to invoke my name</em><br>
                                                            <em>One way to absolve his crime</em><br>
                                                            <em>A different form, a different time.</em></p>
                                                        So, now let's take a look at the bottom of the text <i>"He'll have to invoke my name."</i> and Bill eventually did invoke 
                                                        the Axolotl's name whenhe was dying. The next lines say that that to prove his crime, he will have a different form and a differeent time. 
                                                        From which we can conclude that Bill is still alive, but he is no longer in his triangular form and in those universe...
                                    <img src="images/gravity/stanley.jpg" alt="Stanford possessed" class="img-fluid rounded d-block mx-auto mb-3" />
                                    </p>
                                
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
                 <?php renderComments($conn, 'article', 5, '../cartoon_pages/post_comment.php'); ?>
             </section>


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
