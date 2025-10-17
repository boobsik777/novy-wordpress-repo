<?php
get_header();
?>

<div class="main-content" style="padding-top: 100px;">
    <?php
    // Simple logic to load blog.php when user clicks Blog
        if ( isset($_GET['page']) && $_GET['page'] === 'blog' ) {
            include('blog.php'); // load blog content
        } else {
            echo '<h1>Not Working</h1>';
        }
    ?>
</div>

<?php 
get_footer();
?>