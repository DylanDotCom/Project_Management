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
        <title>Avatar Pairings</title>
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
                <!--article-->
                <div class="col-lg-8">
                    <!-- Post content-->
                    <article>
                        <!-- Post header-->
                        <header class="mb-4">
                            <!-- Post title-->
                            <h1 class="fw-bolder mb-1">Avatar Pairings</h1>
                            <!-- Post meta content-->
                            <div class="text-muted fst-italic mb-2">Posted on January 1, 2026 by Gismo</div>
                            <!-- Post categories-->
                            <a class="badge bg-secondary text-decoration-none link-light" href="#!">Pairings</a>
                        </header>
                        <!-- Preview image figure-->
                        <figure class="mb-4"><img class="img-fluid rounded" src="images/aang.jpg" alt="Avatar Pairings" /></figure>
                        <!-- Post content-->
                        <section class="mb-5">
                            <div class="row">
                        <div class="col-lg-6">
                            <!-- post-->
                            <div class="card mb-4">
                                <img class="card-img-top aang" src="images/aang_katara.jpg" alt="Aang and Katara" />
                                <div class="card-body">
                                    <div class="small text-muted">November 1, 2026</div>
                                    <h2 class="card-title h4">Aang and Katara</h2>
                                    <p class="card-text">Aang and Katara – known as "Kataang", fans known as "Kataangers" – One of the two most popular ships, "Kataang" was based on the fact that Katara and Aang became friends at the beginning of the series, and Aang immediately developed an obvious crush on her, which later grew into a true love for her. Katara frequently gave him friendly kisses on the cheek.</p>
                                    <p class="card-text">The creators have commented in an interview that they had always favored the idea of a relationship between Aang and Katara. In the Origins of the Avatar featurette on the The Last Airbender DVD/Blu-ray, the creators discuss the relationship: "We like cheesy teen romance stuff—it's always fun—and just that dynamic of being the young kid and having a crush on the older girl, and she loves you, but like a babysitter or a little brother or something. Especially a kid who feels out of place in the world, and she's the first person he has that he really feels a connection with, and it's like his new family. We just thought that Katara would be the heart of the show and Aang would sort of be the spirit."</p>
                                </div>
                            </div>
                            <!-- Blog post-->
                            <div class="card mb-4">
                                <img class="card-img-top " src="images/Zuko_Mai.jpg" alt="Zuko and Mai" />
                                <div class="card-body">
                                    <div class="small text-muted">November 1, 2026</div>
                                    <h2 class="card-title h4">Zuko and Mai</h2>
                                    <p class="card-text">Zuko and Mai – known as "Maiko", fans known as "Maikoans" – Set up ever since Mai's smile at the thought of seeing Zuko again, Maiko was one of the primary ships of the show. The two were childhood sweethearts, but drifted apart when Zuko began pursuing the Avatar. They did, however, reunite later on. They shared several kisses, although it was during their visit to Ember Island that Mai and Zuko had trouble with one another's anger or apathy and split up temporarily. Later, however, they were much more affectionate toward each another. During the Invasion of the Fire Nation, Zuko wrote Mai a letter detailing how he had to leave her and join Team Avatar. Mai interpreted this as him breaking up with her and, in a later confrontation, stated he had broken her heart. Despite this, she betrayed Azula to save him, saying, "I love Zuko more than I fear you." Moments before Zuko's coronation, they reaffirmed their relationship with a hug and a kiss.</p>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <!-- Blog post-->
                            <div class="card mb-4">
                                <img class="card-img-top" src="images/Sokka_Suki.jpg" alt="Sokka and Suki" />
                                <div class="card-body">
                                    <div class="small text-muted">November 1, 2026</div>
                                    <h2 class="card-title h4">Sokka and Suki</h2>
                                    <p class="card-text">Sokka and Suki – known as "'Sukka", fans known as "Sukkans" – Suki and Sokka's relationship began when they first met each other on Kyoshi Island. 
                                        Sokka displayed a sexist attitude toward the Kyoshi Warriors, however, Suki showed him the error of his ways. 
                                        She later kissed him on the cheek before he left Kyoshi Island. They affectionately reunited in Full Moon Bay, although there were some awkward moments for them. However, they parted again after sharing a passionate kiss. Suki was captured by Mai, Azula and Ty Lee shortly after, so they did not meet again until Sokka ventured the Boiling Rock to free his father. Later on, the two planned a romantic rendezvous in Sokka's tent; however, it was interrupted when Zuko approached Sokka for advice on dealing with Katara. Their relationship was also highlighted during a play on Ember Island and their time spent on the beach before the arrival of Sozin's Comet. As of the end of the series, they had entered a romantic relationship.</p>
                                   
                                </div>
                            </div>
                            <!-- Blog post-->
                            <div class="card mb-4">
                                <img class="card-img-top" src="images/Yue_Sokka.jpg" alt="Yue and Sokka" />
                                <div class="card-body">
                                    <div class="small text-muted">November 1, 2026</div>
                                    <h2 class="card-title h4">Yue and Sokka</h2>
                                    <p class="card-text">Yue and Sokka – known as "Yukka" – Sokka developed a strong romantic interest in Princess Yue of the Northern Water Tribe. She came to love him, too, but the two were kept apart due to Yue's engagement to another warrior, Hahn. When the Fire Nation attacked the tribe, Sokka swore to defend Yue, bringing them ever closer. Yue ultimately died when she gave up her life force to save the Moon Spirit Tui, and was thus reincarnated as Tui's successor. Yue kissed Sokka goodbye, promising she would always be with him. Sokka remained upset about Yue's sacrifice, believing he failed to protect her. Although he had since fallen in love with Suki, Sokka's strong love for Yue was made evident by his refusal to kiss Suki under a full moon.</p>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                        </section>
                    </article>
                </div>
               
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
                </div>
            </div>
        </div>



        <!--Comment Section-->
            <section class="mb-5" id="comments">
                 <?php renderComments($conn, 'article', 1, '../cartoon_pages/post_comment.php'); ?>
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
