</main>

<footer id="footer_main" class="fixed bottom-0 left-0 w-full">
    <div class="container mx-auto">
        <div class="flex justify-between items-center footer-inner">
            <nav>
                <?php wp_nav_menu(array(
                    'theme_location' => 'menu-2',
                    'menu_class' => 'menu',
                    'walker' => new Image_Menu_Walker()
                )); ?>
            </nav>
            <div class="text-sm">
                The content of this website is by Claudia Bessi @ <?php echo date('Y'); ?> All rights reserved. Please give credit when sharing.
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>

</html>