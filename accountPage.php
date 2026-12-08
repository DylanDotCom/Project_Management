<!DOCTYPE html!> 
<html>
   <head>
   <meta charset="utf-8">
      <title>Home Page</title>
       <?php
                    $theme = $_COOKIE['theme'] ?? 'light';
                    if(!isset($_COOKIE["selected_avatar"])) {
                        setcookie("selected_avatar", "avatar.jpg", time() + (86400 * 30), "/");
                    }
        ?>
      <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
      <link href="css/styles.css" rel="stylesheet">
      <link id="theme-css" rel="stylesheet" href="themes/styles_<?php echo htmlspecialchars($theme); ?>.css">
      
   </head>
	
   <body>
   
        <div id="header">
            <ul>
                <li><h1>Project Management</h1></li>
				<li><a href="Index.html">Home</a></li>
				<li><a href="userLoginPage.php" class='on'>User Login</a></li>
				<li><a href="SearchPage.php">Search</a></li>

			</ul>
		</div>
        <div id="backdrop" class=""></div>
        <div id="colour_settings_modal" class="box3a div-border div-no-border">
            <span class="close cursor" onclick="closeColourSettings()">&times;</span>
            <?php
             $theme=isset($_COOKIE['theme']) ? $_COOKIE["theme"] :"dark";
             include 'theme_form.php'?>
        </div>

        <span id="colourThemeSelect">
            <img 
              id="themeCatImg"
              onclick="showColourSettings()"
              src="db_images/<?php echo htmlspecialchars($theme); ?>.jpg"
              title="Change Colour Settings"
              alt="Colour Changing"
              width="180px">
        </span>
        
        <div id="login_modal" class="box3 div-border div-no-border form-container"></div>
        <div id="basket_modal" class="box3 div-border div-no-border form-container"></div>
        <div id="image_modal" class="box3 div-border div-no-border"></div>
        

        <span onclick="showModalImages()">
            <span id="avatarimage"><img src="db_images/<?php echo $_COOKIE["selected_avatar"]?>" title="Change Avatar" width="120px">
            <img src="db_images/avatar.jpg" width="85px"></span>
        </span>
       

    <script src = "js/script.js" defer></script>
    <script src = "js/loginScript.js" defer></script>
</body>