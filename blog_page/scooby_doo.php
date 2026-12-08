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
        <title>Scooby Doo vs Winchester</title>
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
                            <h1 class="fw-bolder mb-1">Scoobynatural</h1>
                            <!-- Post meta content-->
                            <div class="text-muted fst-italic mb-2">Posted on November 4, 2026 by Gismo</div>
                            <!-- Post categories-->
                            <a class="badge bg-secondary text-decoration-none link-light" href="#!">Feats</a>
                           
                        </header>

                         <figure class="mb-4">
                            <img class="img-fluid w-100 rounded" src="images/scoob/header.jpg" alt="Scoobynatural"
                                style="max-height: 450px; object-fit: cover;" />
                        </figure>
                        <!-- Post content-->
                        <section class="mb-5">
                            <div class="row">

                                <!-- Left column of cards-->
                                <div class="col-lg-6">
                                    <!-- Card 1-->
                                    <div class="card mb-4">
                                        <img class="card-img-top" src="images/scoob/scoobynatural.jpg" alt="Scoobynatural" />
                                        <div class="card-body">
                                            <div class="small text-muted">November 1, 2026</div>
                                            <h2 class="card-title h4">Scoobynatural</h2>
                                            <p class="card-text">Scoobynatural is the sixteenth episode of the thirteenth season of the live-action CW series Supernatural. It features the main characters of Supernatural going into the world of Scooby-Doo, specifically the <i>Scooby-Doo, Where Are You!</i> episode <i>Night of Fright is No Delight.</i></p>
                                            <br>
                                            <p class="card-text"><strong>Sam:</strong> If that guy can die for real in this cartoon...that means we can, too.</p>
                                            <p class="card-text"><strong>Dean:</strong> It doesn't matter if we die. Scooby-Doo could die! And that's not happening, not on my watch! I'd take a bullet for that dog.</p>
                                        </div><!-- /card-body-->
                                    </div><!-- /card 1-->

                                    <!-- Card 2-->
                                    <div class="card mb-4">
                                        <img class="card-img-top" src="images/scoob/gang.jpg" alt="Scoobynatural meme moments" />
                                        <div class="card-body">
                                            <div class="small text-muted">November 4, 2026</div>
                                            <h2 class="card-title h4">Ascended Memes</h2>
                                            <p class="card-text">When the gang discovers the corpse of the first victim, they all say their catchphrases, except for Fred (because he doesn't have one; also, see the below entry) and Dean adds in "Son of a bitch!", referencing a social media meme ("Why I'd be kicked out of the Scooby gang") in which the post lists the exclamations of the gang and ends it with their personal exclamation, which is usually a curse like Dean.</p>
                                            
                                            <img src="images/scoob/dean_fred.jpg" alt="Dean and Fred meme" class="img-fluid rounded d-block mx-auto mb-3" />
                                            <p class="card-text">Dean says "F***" to Fred during the climax, referencing the "Fred says 'Fuck!'" meme from Tumblr.</p>
                                            
                                            
                                            <img class="img-fluid rounded d-block mx-auto mb-3" src="images/scoob/dean_daphne.jpg" alt="Daphne and Dean meme" />
                                            <p class="card-text">Daphne shoots down Dean's advance to share rooms, stating that the boys and girls don't sleep in the same room together, likely referencing a memetic Tumblr observation regarding the Valentine's Day episode of What's New, Scooby-Doo?, in which Daphne and Velma lived in a separate apartment from Shaggy, Scooby, and Fred as the writers wanted to avoid any romantic implications that could arise if they all lived together.</p>
                                            
                                        </div><!-- /card-body-->
                                        <!-- <img class="card-img-bottom" src="images/scoob/dean_daphne.jpg" alt="Daphne and Dean meme" /> -->
                                    </div><!-- /card 2-->
                                </div><!-- /left column-->

                                <!-- Right column of cards-->
                                <div class="col-lg-6">
                                    <!-- Card 3-->
                                    <div class="card mb-4">
                                        <img class="card-img-top" src="images/scoob/vases.jpg" alt="Gang in Vases" />
                                        <div class="card-body">
                                            <div class="small text-muted">November 4, 2026</div>
                                            <h2 class="card-title h4">Production</h2>
                                            <p class="card-text">The idea of a crossover had been around for about ten years, 
                                                                but it wasn't until co-writer Jeremy Adams' suggestion that it went 
                                                                forward. Getting an early season pick-up meant the animation could be done early. Episodes of Scooby-Doo, 
                                                                Where Are You! had appeared in previous episodes to the crossover.</p>
                                        </div><!-- /card-body-->
                                    </div><!-- /card 3-->

                                    <!-- Card 4-->
                                    <div class="card mb-4">
                                        <img class="card-img-top" src="images/scoob/cafe.jpg" alt="Scoobynatural gang in cafe" />
                                        <div class="card-body">
                                            <div class="small text-muted">November 1, 2026</div>
                                            <h2 class="card-title h4">Fans' Reactions</h2>
                                            <p class="card-text">Several "Scoobynatural" fans on Twitter noted their enjoyment of the "multiverse" aspect of the crossover, which the show deconstructs for comedic effect. 
                                                                    As CBR recapped, "Scoobynatural" starts with the Winchesters entering an episode of the classic 1990s "Scooby-Doo" series. 
                                                                    The first act follows Dean insisting that they maintain the cartoon's continuity, as the Mystery Gang is clueless about their animated existence.
                                                                    The second act sees the continuity crumbling as the Mystery Gang accepts a dark truth about the universe. In the third act, the Winchesters and Castiel 
                                                                    desperately try to course correct the episode back to grounds that the teenage sleuths are comfortable with, thus saving their sanity.</p>
                                        
                                            <img class="img-fluid rounded d-block mx-auto mb-3" src="images/scoob/sam_velma.jpg" alt="Velma flirting with Sam" />
                                            <p class="card-text">On paper, it's clever to mash the darkness of "Supernatural" with the light of "Scooby-Doo," but fans seemed to resonate 
                                                                    with the less somber moments, too, like the race between the Mystery Machine and Dean's Impala (which one fan seemingly staged in real life) 
                                                                    and Velma flirting with Sam, who is having absolutely none of it. Regardless, the latter had @DestielAlways swooning, "I ship Velma and Sam so badly." </p>
                                        </div><!-- /card-body-->
                                    </div><!-- /card 4-->
                                </div><!-- /right column-->

                            </div><!-- /row-->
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
                 <?php renderComments($conn, 'article', 2, '../cartoon_pages/post_comment.php'); ?>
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
