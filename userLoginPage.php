<?php
    include 'db_connect.php';

    session_start();

    $allowed = ['light', 'dark'];
    $theme = $_COOKIE['theme'] ?? 'light';
    if(!in_array($theme, $allowed, true)) $theme = 'light';

    $avatar    = basename($_SESSION['avatar'] ?? '');
    $avatarSrc = ($avatar !== '' && is_file(__DIR__ . '/img/avatars/' . $avatar))
        ? 'img/avatars/' . $avatar
        : 'img/header.jpg';
?>

<!DOCTYPE html> 
<html>
   <head>
   
     <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link href="bootstrap/css/bootstrap.css" rel="stylesheet">
    <script src="bootstrap/js/bootstrap.js"></script>

    <!-- our own styles -->
    <link href="css/style_gismo.css" rel="stylesheet">
    <title>Capsule | Gismo</title>

     <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="img/favicon.ico" />

      <!-- fonts -->
      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <link href="https://fonts.googleapis.com/css2?family=Freckle+Face&display=swap" rel="stylesheet">
      <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
      
      <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
      <link href="css/styles.css" rel="stylesheet">
      
   
   </head>
	
   <body class="<?= $theme === 'dark' ? 'dark' : '' ?>">

   		<header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand" href="index.php"><img src="img/gismo_logo.png" alt="Logo"class="img-fluid logo"/></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link"  href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link"  href="SearchPage.php">Search</a></li>
                        <li class="nav-item"><a class="nav-link"  href="blog_page/blog.php">Blog</a></li>
                        <li class="nav-item ative" aria-current="page"><a href="userLoginPage.php" class="profile-btn" aria-label="Profile"></a></li>
                    </ul>
                     
                </div>
                  <button id="themeToggle" type="button" onclick="darkMode()">
                      <?= $theme === 'dark' ? '𖤓˚࿔' : '࣪☾.' ?>
                </button>
                  <script>
                    function darkMode() {
                      const isDark = document.body.classList.toggle("dark");
                      const theme = isDark ? 'dark' : 'light';

                      document.getElementById('themeToggle').textContent = isDark ? '𖤓˚࿔' : '࣪☾.';

                      fetch('theme/set_theme.php', {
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
    </header>
   
        
    <main class="flex-grow-1">

        <div id="login_modal" class="box3 div-border div-no-border form-container"></div>
        <div id="basket_modal" class="box3 div-border div-no-border form-container"></div>
         <div id="image_modal" class="box3 div-border div-no-border form-container"></div>
         <div id="logout_modal" class="box3 div-border div-no-border form-container"></div>
        <div id="backdrop"></div>

        <div id="colour_settings_modal" class="box3a div-border div-no-border">
          <span class="close cursor" onclick="closeColourSettings()">&times;</span>
           <?php include 'themeForm.php'; ?>
        </div>
        
        <div class="container profile-layout">
            <!-- USER INFORMATION -->
             <aside class="profile-card">
                <span id="avatarimage" <?= isset($_SESSION['user_id']) ? 'onclick="showModalImages()"' : '' ?>>
                  <img class="profile-avatar" src="<?= htmlspecialchars($avatarSrc) ?>" title="Change Avatar" alt="Avatar">
                </span>

                <h2 id="user_name" class="profile-name">
                  <?= !empty($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Guest' ?>
                </h2>

                <div class="profile-actions">
                    <?php if (isset($_SESSION['user_id'])): ?>
                      <a class="button3" onclick="logoutUser()">Logout</a>
                    <?php else: ?>
                        <button class="button3" onclick="showLoginModal()">Login</button>
                    <?php endif; ?> 
                </div>
                
             </aside>

              <!-- saved cartoons -->
                <section class="saved-panel">
                    <h2>Saved cartoons</h2>
                    <div id="savedCartoons" class="saved-grid">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <?php
                            $user_id = (int) $_SESSION['user_id'];

                            $stmt = $conn->prepare(
                                "SELECT CartoonSearch.id, CartoonSearch.title, CartoonSearch.image_path
                                FROM CartoonSaved
                                JOIN CartoonSearch ON CartoonSaved.cartoon_id = CartoonSearch.id
                                WHERE CartoonSaved.user_id = ?"
                            );
                            $stmt->bind_param("i", $user_id);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            ?>

                            <?php if ($result->num_rows === 0): ?>
                                <p>You haven't saved any cartoons yet.</p>
                            <?php endif; ?>

                            <?php while ($saved = $result->fetch_assoc()): ?>
                                <a class="saved-card" href="cartoon_pages/episodes.php?id=<?= (int) $saved['id'] ?>">
                                    <img src="<?= htmlspecialchars($saved['image_path']) ?>"
                                        alt="<?= htmlspecialchars($saved['title']) ?>">
                                    <p><?= htmlspecialchars($saved['title']) ?></p>
                                </a>
                            <?php endwhile; ?>

                            <?php $stmt->close(); ?>
                        <?php else: ?>
                            <p>Login to view saved cartoons</p>
                        <?php endif; ?>
                    </div>
                </section>
            </div>
        </div>

	</main> 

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

          <a class="footer-logo" href="index.php">
            <img src="img/gismo_logo.png" alt="Gismo logo">
          </a>

          <p class="footer-side footer-right m-0 text-white">copyright &copy; Gismo 2026</p>

        </div>
      </footer>
	
    <script src = "js/script.js" defer></script>
    <script src = "js/loginScript.js" defer></script>
    <script src = "js/saveScript.js" defer></script>

</body>
