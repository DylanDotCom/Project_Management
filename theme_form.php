<!DOCTYPE html>
<head>


</head>
<body>


<form id="themeForm" method="POST">
    <select name="theme" id="theme">
        <option value="light" <?php echo ($theme ?? '') == 'light' ? 'selected' : ''; ?>>Light Mode</option>
        <option value="dark"  <?php echo ($theme ?? '') == 'dark' ? 'selected' : ''; ?>>Dark Mode</option>
    </select>
</form>

<script>
document.getElementById('themeForm').addEventListener('change', function(e) {
    if(e.target.name === 'theme') {
        const selectedTheme = e.target.value;
        //Sending AJAX request for updating cookie theme. 
        fetch('set_theme.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded' }, 
            body: 'theme=' + encodeURIComponent(selectedTheme)
        }).then(() => {
            //update css theme dynamically
            const cssLink = document.getElementById('theme-css');
            cssLink.href = 'themes/styles_' + selectedTheme + '.css';
            const themeImg = document.getElementById('themeCatImg');
            themeImg.src = 'db_images/' + selectedTheme + '.jpg';
            
        });
    }
});

</script>

</body>