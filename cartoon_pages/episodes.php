<?php
    session_start();
    include '../db_connect.php';
    require 'comments_include.php';

    $imgDir = "/db_images/";

    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    $stmt = $conn->prepare("SELECT title, year, creator, genre, image_path, rating FROM CartoonSearch WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $cartoon = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$cartoon) {
        http_response_code(404);
        die("Cartoon not Found. <a href='../SearchPage.php'>Back</a>");
    }

    $stmt = $conn->prepare(
        "SELECT season, episode_number, title, description
        FROM Episodes WHERE cartoon_id = ?
        ORDER BY season, episode_number"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $episodes = $stmt->get_result();


    $allowed = ['light', 'dark'];
    $theme = $_COOKIE['theme'] ?? 'light';
    if(!in_array($theme, $allowed, true)) $theme = 'light';
    
    $isSaved = false;
    if(isset($_SESSION['user_id'])){
        $user_id = (int) $_SESSION['user_id'];
        $stmt = $conn->prepare("SELECT 1 FROM CartoonSaved WHERE user_id = ? AND cartoon_id = ?");
        $stmt->bind_param("ii", $user_id, $id);
        $stmt->execute();
        $isSaved = $stmt->get_result()->num_rows > 0;
        $stmt->close();
    }
    
    ?>

    <!DOCTYPE html>
    <html>
        <head>
          
            <meta charset="UTF-8">
             <meta name="viewport" content="width=device-width, initial-scale=1">
            <title><?= htmlspecialchars($cartoon['title']) ?> | Gismo</title>

            
            <link href="css/rating.css" rel="stylesheet">
            <link href="../bootstrap/css/bootstrap.css" rel="stylesheet">
            <link rel="icon" type="image/x-icon" href="../img/favicon.ico" />
             <link href="../css/style_gismo.css" rel="stylesheet">
           
             <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
           
        </head>
        <body class="<?= $theme === 'dark' ? 'dark' : ''?>">
            <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
                <div class="container">
                    <a class="navbar-brand" href="../index.php"><img src="../img/gismo_logo.png" alt="Logo"class="img-fluid logo"/></a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                            <li class="nav-item"><a class="nav-link"  href="../index.php">Home</a></li>
                            <li class="nav-item"><a class="nav-link active" aria-current="page" href="../SearchPage.php">Search</a></li>
                            <li class="nav-item"><a class="nav-link"  href="../blog_page/blog.php">Blog</a></li>
                        </ul>
                        
                    </div>
                    <a href="../userLoginPage.php" class="profile-btn" aria-label="Profile"></a>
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
                
            </nav>

             <div class="container my-4">
                <a href="../SearchPage.php">&larr; Back to cartoons</a>

            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 my-3">
                <!--Image and Title -->
                <div class="d-flex align-items-center gap-3 my-3">
                                <?php if (!empty($cartoon['image_path'])): ?>
                                    <img src="../<?= htmlspecialchars($cartoon['image_path']) ?>"
                                        alt="<?= htmlspecialchars($cartoon['title']) ?>"
                                        class="cartoon-cover">
                                <?php endif; ?>
                                <div>
                                    <h1 class="mb-1"><?= htmlspecialchars($cartoon['title']) ?></h1>
                                    <p class="text-muted mb-0"  id="muted">
                                        <?= (int)$cartoon['year'] ?> &middot;
                                        <?= htmlspecialchars($cartoon['creator']) ?> &middot;
                                        <?= htmlspecialchars($cartoon['genre']) ?> &middot;
                                        <?= htmlspecialchars($cartoon['rating']) ?>
                                    </p>
                                </div>
                                
                </div>
               <div class="cartoon-actions">
                <!-- RATING -->
                    <div class="card rating-card text-center flex-shrink-0">
                        <h3 class="small fw-semibold mb-1">Choose Your Rating</h3>
                            <div id="rating-box" data-id="<?= $id ?>" class="d-flex justify-content-center gap-1">
                                <span onclick="gfg(1)" class="star">★</span>
                                <span onclick="gfg(2)" class="star">★</span>
                                <span onclick="gfg(3)" class="star">★</span>
                                <span onclick="gfg(4)" class="star">★</span>
                                <span onclick="gfg(5)" class="star">★</span>
                            </div>
                            <p id="output" class="small text-muted mb-0">Rating is: 0/5</p>
                    </div>
<!-- saving to the account -->
<div class="save-block">
                    <form id="save_form" >
                        <label class="chk-heart-like">
                            <input type="checkbox" name="cartoon_id" value="<?= (int) $id ?>"
                                    onchange="addToSave(this)" <?= $isSaved ? 'checked' : '' ?>>
                            <span class="chk-heart-like-icon">
                                <span class="chk-heart-like-ring"></span>
                                <span class="chk-heart-like-dots"><i style="--i:0"></i><i style="--i:1"></i><i style="--i:2"></i><i style="--i:3"></i><i style="--i:4"></i><i style="--i:5"></i><i style="--i:6"></i><i style="--i:7"></i></span>
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20.3s-7.8-4.7-9.3-9.6C1.7 7.4 3.7 4.2 7 4.2c2.1 0 3.6 1.1 5 3 1.4-1.9 2.9-3 5-3 3.3 0 5.3 3.2 4.3 6.5-1.5 4.9-9.3 9.6-9.3 9.6z"/></svg>
                            </span>
                            <span class="chk-heart-like-text">Save to Capsule</span>
                        </label>
                    </form>
                    <div id="saveResponse"></div>
                    </div>
</div> <!-- closing tag for cartoon actions -->

            </div>

                
                 <h2>Episodes</h2>

        <?php
            $episodeList = $episodes->fetch_all(MYSQLI_ASSOC);
            $perSlide    = 3;

            // one reusable card, so the grid and the carousel look the same
            function episodeCard(array $ep, string $imgDir): string {
                $img = !empty($ep['image_path']) ? $imgDir . $ep['image_path'] : $imgDir . "header.jpg";
                
                return "
                <div class='col'>
                    
                        <div class='card h-100'>
                            <img src='" . htmlspecialchars($img) . "' class='card-img-top' alt='" . htmlspecialchars($ep['title']) . "' style='height:160px; object-fit:cover;'>
                            <div class='card-body'>
                                <h5 class='card-title'>S" . (int)$ep['season'] . "E" . (int)$ep['episode_number'] . " - " . htmlspecialchars($ep['title']) . "</h5>
                                <p class='card-text'>" . htmlspecialchars($ep['description']) . "</p>
                            </div>
                        </div>
                    </a>
                </div>";
            }
            ?>

            <?php if (count($episodeList) === 0): ?>
                <p class="text-muted" id="muted">No episodes have been added for this cartoon yet.</p>

            <?php elseif (count($episodeList) <= $perSlide): ?>
                <div class="row row-cols-1 row-cols-md-3 g-4">
                    <?php foreach ($episodeList as $ep) echo episodeCard($ep, $imgDir); ?>
                </div>

            <?php else: ?>
                <div id="episodesCarousel" class="carousel slide px-5" data-bs-ride="false">
                    <div class="carousel-inner">
                        <?php foreach (array_chunk($episodeList, $perSlide) as $i => $group): ?>
                            <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                                <div class="row row-cols-1 row-cols-md-3 g-4">
                                    <?php foreach ($group as $ep) echo episodeCard($ep, $imgDir); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#episodesCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#episodesCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            <?php endif; ?>

        <hr class="my-5">
        <?php renderComments($conn, 'cartoon', $id); ?>
    </div>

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
    <script src="../bootstrap/js/bootstrap.js"></script>
    <script>
            const cookieName = 'rating_<?= $id ?>';

            function setCookie(name, value, days = 365) {
            const expires = new Date(Date.now() + days * 864e5).toUTCString();
            document.cookie = name + '=' + encodeURIComponent(value) + '; expires=' + expires + '; path=/; SameSite=Lax';
            }

            function getCookie(name) {
            const match = document.cookie.split('; ').find(c => c.startsWith(name + '='));
            return match ? decodeURIComponent(match.split('=')[1]) : null;
            }

            function showRating(n) {
            document.querySelectorAll('.star').forEach((star, i) => {
                star.style.color = i < n ? 'pink' : '';
            });
            document.getElementById('output').textContent = 'Rating is: ' + n + '/5';
            }

            function gfg(n) {
            showRating(n);
            setCookie(cookieName, n);
            }

            const saved = parseInt(getCookie(cookieName), 10);
            if (saved >= 1 && saved <= 5) showRating(saved);
    </script>
    
</body>
</html>
<?php

$conn->close();
?>
        <script src="../js/saveScript.js"></script>
        </body>
    </html>
