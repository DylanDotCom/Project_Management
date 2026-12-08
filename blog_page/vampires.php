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
        <title>The School for Vampires</title>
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
                            <h1 class="fw-bolder mb-1">The School For Vampires</h1>
                            <!-- Post meta content-->
                            <div class="text-muted fst-italic mb-2">Posted on November 4, 2026 by Gismo</div>
                            <!-- Post categories-->
                            <a class="badge bg-secondary text-decoration-none link-light" href="#!">Interesting Facts</a>
                           
                        </header>

                         <figure class="mb-4">
                            <img class="img-fluid w-100 rounded" src="images/school/school.jpg" alt="Vampires' school"
                                style="max-height: 450px; object-fit: cover;" />
                        </figure>
                        <!-- Post content-->
                        <section class="mb-5">
                            <div class="row">

                                <!-- Left column of cards-->
                                <div class="col-lg-6">
                                    <!-- Card 1-->
                                    <div class="card mb-4">
                                        <img class="card-img-top" src="images/school/characters.jpg" alt="Main Characters" />
                                        <div class="card-body">
                                            <div class="small text-muted">November 4, 2026</div>
                                            <h2 class="card-title h4">The School for Vampires</h2>
                                            <p class="card-text">School for Vampires (German: Die Schule der kleinen Vampire, Italian: Scuola di vampiri) 
                                                is a 2006 horror-comedy animated television series, based on the children's book <i>Die Schule der kleinen Vampire</i> by Jackie Niebisch in 1983.</p>
                                           
                                        </div><!-- /card-body-->
                                        
                                    </div><!-- /card 1-->

                                    <!-- Card 2-->
                                    <div class="card mb-4">
                                        <img class="card-img-top" src="images/school/person.jpg" alt="Gothetta as human" />
                                        <div class="card-body">
                                            <div class="small text-muted">November 4, 2026</div>
                                            <h2 class="card-title h4">Our Vampires are Different</h2>
                                            <p class="card-text">A human that became a vampire (after being bitten by a vampire during a full moon) 
                                                                can become human again by replacing all his/her vampire blood with human blood in a blood trasfusion.</p>
                                            
                                            <img src="images/school/boy.jpg" alt="A vampirchik" class="img-fluid rounded d-block mx-auto mb-3" />
                                            <p class="card-text">Also, a vampire that is exposed to sunlight does not die, but is instead reduced 
                                                                to a living/undead pile of ash that can still speak and retains the same personality. </p>
                                            
                                            
                                            
                                            <p class="card-text"> Apparently, in this universe, there are vampires that are born as vampires and those who were turned by bite. 
                                                                    Probably as a logic consequence, these vampires grow up and age. They are still immortal, though.</p>
                                            
                                            <img src="images/school/candies.jpg" alt="Candy " class="img-fluid rounded d-block mx-auto mb-3" />
                                            <p class="card-text">Blood is not a necessaty to the vampires, at least not the vampire children who are not allowed to drink blood until they graduate the school for vampires. 
                                                                    They eat all kinds of non-blood food, the vampire children even love human sweets.</p>

                                            <img src="images/school/bats.jpg" alt="Bat versions" class="img-fluid rounded d-block mx-auto mb-3" />
                                            <p class="card-text">Other vampiric powers include hypnosis,bringing one's shadow to life and turning into bats (but retaining their human faces).</p>
                                        </div><!-- /card-body-->
                                        
                                    </div><!-- /card 2-->
                                </div><!-- /left column-->

                                <!-- Right column of cards-->
                                <div class="col-lg-6">
                                    <!-- Card 3-->
                                    <div class="card mb-4">
                                        <img class="card-img-top" src="images/school/oscar_sunshine.jpg" alt="Oscar and Sunshine" />
                                        <div class="card-body">
                                            <div class="small text-muted">November 4, 2026</div>
                                            <h2 class="card-title h4">Romeo and Juliet? - Cartoon Main Ship</h2>
                                            <p class="card-text">Oskar is best friends with Sunshine, going through many hardships because Sunshine's grandfather 
                                                                is a vampire hunter, Oskar has a crush on her. He's constantly concerned about Sunshine finding out he's a vampire,
                                                                 but he always makes time to see her, going on dates and even attending events such as her school dance. 
                                                                 He protects Sunshine whenever she is in danger, and goes to long lengths to keep her safe. Trusting her with his problems,
                                                                  although hiding that they come from the fact that he's a vampire, they've shared many moments together throughout the series, although it is never clarified if they're a couple or if they only like each other.</p>
                                        </div><!-- /card-body-->
                                    </div><!-- /card 3-->

                                    <!-- Card 4-->
                                    <div class="card mb-4">
                                        <img class="card-img-top" src="images/school/oscar_gothetta.jpg" alt="Gothetta and Oscar" />
                                        <div class="card-body">
                                            <div class="small text-muted">November 4, 2026</div>
                                            <h2 class="card-title h4">Our Opinion</h2>
                                            <p class="card-text">When I was watching it at first, I did not like the main ship at all... I have a better option: Gothetta and Oscar. 
                                                                While Oskar and Sunshine follow the Romeo and Juliet formula of two wordss colliding, I preffered Gothetta and Oskar
                                                                because their bond is built on daily friendship, mutual support and complementary personalities rather than just the thrill of forbidden.
                                                                I still can not handle that the sources describe Gothetta's feelings as unrequited.
                                            </p>
                                        
                                            <img class="img-fluid rounded d-block mx-auto mb-3" src="images/school/gothetta.jpg" alt="Gothetta herself" />
                                            <p class="card-text">Gothetta is Oskar's only female friend at his school, since she is the only female student. 
                                                                Gothetta has a crush on Oskar but the feeling is unrequited, and seems to be oblivious to Oskar, who only sees her as a 
                                                                best friend and who is in love with Sunshine Polidori instead. Despite this, the two are very close friends and they trust 
                                                                each other with almost all of their situations, and they are always there for each other. Gothetta shows a lot of jealousy when
                                                                 it comes to the relationship between Oskar and Sunshine, and rages on Oskar on how wrong it is for a vampire to be in love with a human; 
                                                                 but despite this, she'll help him through all his troubles with her, saving him in multiple scenarios where he is in danger with Professor Polidori.

</p>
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
                 <?php renderComments($conn, 'article', 3, '../cartoon_pages/post_comment.php'); ?>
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
