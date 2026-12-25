<nav class="navbar">
    <div class="container">

        <div class="logo">
            <?php the_custom_logo(); ?>
        </div>

        <?php
        wp_nav_menu(array(
            'theme_location' => 'primary',
            'menu_class'     => 'menu'
        ));
        ?>

    </div>
</nav>