<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- WordPress & Plugin Hooks -->
    <?php wp_head(); ?>
</head>

<body class="font-sans bg-light dark:bg-accent transition-colors duration-300" <?php body_class(); ?>>

    <?php if (is_front_page() || is_home()): ?>
        <!-- Intro Screen -->
        <div id="intro-screen"
            class="fixed inset-0 w-full h-full bg-primary flex flex-col justify-center items-center z-50 text-white">
            <h1 id="welcome-text" class="text-lg md:text-xl font-heading font-bold mb-4 uppercase">
                <span class="letter">W</span><span class="letter">e</span><span class="letter">l</span><span
                    class="letter">c</span><span class="letter">o</span><span class="letter">m</span><span
                    class="letter">e</span><span class="letter">&nbsp;</span><span class="letter">t</span><span
                    class="letter">o</span>
            </h1>

            <h1 id="studio-name"
                class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-heading font-extrabold mb-8 bg-gradient-to-r from-blue-500 via-purple-500 to-pink-500 bg-clip-text text-secondary">
                <span class="letter">A</span><span class="letter">s</span><span class="letter">q</span><span
                    class="letter">u</span><span class="letter">a</span><span class="letter">d</span><span
                    class="letter">&nbsp;</span><span class="letter">D</span><span class="letter">a</span><span
                    class="letter">n</span><span class="letter">c</span><span class="letter">e</span><span
                    class="letter">&nbsp;</span><span class="letter">S</span><span class="letter">t</span><span
                    class="letter">u</span><span class="letter">d</span><span class="letter">i</span><span
                    class="letter">o</span><span class="letter"></span>
            </h1>

            <p id="subtitle" class="text-sm md:text-lg">
                <span class="letter">W</span><span class="letter">h</span><span class="letter">e</span><span
                    class="letter">r</span><span class="letter">e</span><span class="letter">&nbsp;</span><span
                    class="letter">m</span><span class="letter">o</span><span class="letter">v</span><span
                    class="letter">e</span><span class="letter">m</span><span class="letter">e</span><span
                    class="letter">n</span><span class="letter">t</span><span class="letter">&nbsp;</span><span
                    class="letter">b</span><span class="letter">e</span><span class="letter">c</span><span
                    class="letter">o</span><span class="letter">m</span><span class="letter">e</span><span
                    class="letter">s</span><span class="letter">&nbsp;</span><span class="letter">a</span><span
                    class="letter">r</span><span class="letter">t</span>
            </p>
        </div>
    <?php endif; ?>


    <!-- Main Content -->
    <div id="main-content" class="<?php echo (is_front_page() || is_home()) ? 'opacity-0 invisible' : ''; ?>">
        <nav
            class="sticky top-0 w-full bg-white dark:bg-accent bg-opacity-90 dark:bg-opacity-90 text-primary dark:text-white z-40 transition-all duration-300 py-2 shadow-lg">
            <div class="container mx-auto px-6 flex justify-between items-center">

                <?php $value = get_field('logo', 'option'); ?>


                <img src="<?php echo $value; ?>" alt="Asquad" class="h-20" />

                <div class="hidden md:flex space-x-8 items-center desktop-nav">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'main_menu',
                        'container' => false,
                        'items_wrap' => '%3$s',
                        'fallback_cb' => false,
                        'walker' => new Main_Menu_Walker()
                    ));
                    ?>

                    <!-- Dark Mode Toggle -->
                    <div class="relative inline-block w-12 ml-6 align-middle select-none">
                        <input type="checkbox" name="toggle" id="toggle"
                            class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer" />
                        <label for="toggle"
                            class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer"></label>
                    </div>
                </div>

                <div class="flex items-center md:hidden space-x-6">
                    <!-- Dark Mode Toggle Mobile -->
                    <div class="relative inline-block w-10 align-middle select-none">
                        <input type="checkbox" name="toggle-mobile" id="toggle-mobile"
                            class="toggle-checkbox absolute block w-5 h-5 rounded-full bg-white border-4 appearance-none cursor-pointer" />
                        <label for="toggle-mobile"
                            class="toggle-label block overflow-hidden h-5 rounded-full bg-gray-300 cursor-pointer"></label>
                    </div>

                    <!-- Hamburger Menu -->
                    <button id="mobile-menu-button" class="hamburger-dance focus:outline-none">
                        <div
                            class="line w-6 h-0.5 mb-1.5 bg-primary dark:bg-accent dark:bg-white dark:bg-opacity-90 dark:text-primary">
                        </div>
                        <div
                            class="line w-6 h-0.5 mb-1.5 bg-primary dark:bg-accent dark:bg-white dark:bg-opacity-90 dark:text-primary">
                        </div>
                        <div
                            class="line w-6 h-0.5 bg-primary dark:bg-accent dark:bg-white dark:bg-opacity-90 dark:text-primary">
                        </div>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu"
                class="mobile-menu md:hidden bg-primary dark:bg-accent bg-white dark:bg-accent dark:bg-opacity-90 text-primary dark:text-white z-40 transition-all duration-300">
                <div class="container mx-auto px-6 py-4 flex flex-col space-y-4">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'main_menu',
                        'container' => false,
                        'menu_class' => 'flex flex-col space-y-4',
                        'link_before' => '<span class="hover:text-secondary transition-colors py-2 border-b border-secondary border-opacity-20">',
                        'link_after' => '</span>',
                        'walker' => new Mobile_Menu_Walker()
                    ));
                    ?>
                </div>
            </div>
        </nav>