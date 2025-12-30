<!-- Footer -->
<footer id="contact" class="relative bg-primary dark:bg-accent text-white pt-20 pb-10">
  <div class="container mx-auto px-6">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
      <!-- About -->
      <div data-aos="fade-right">
        <h3 class="text-xl font-heading font-bold mb-4">
          Asquad Dance Studio
        </h3>
        <p class="text-gray-300">
          Founded in 2010, we're dedicated to providing exceptional dance
          education in a welcoming, inclusive environment.
        </p>
      </div>

      <!-- Quick Links -->
      <div data-aos="fade-right" data-aos-delay="100">
        <h3 class="text-xl font-heading font-bold mb-4">Quick Links</h3>
        <?php
        wp_nav_menu(array(
          'theme_location' => 'footer_menu',
          'container' => false,
          'menu_class' => '',
          'items_wrap' => '<ul class="space-y-2">%3$s</ul>',
          'depth' => 1,
          'walker' => new Footer_Menu_Walker(),
          'fallback_cb' => false
        ));
        ?>
      </div>

      <?php $value = get_field('contact_information', 'option'); ?>
      <!-- Contact -->
      <div data-aos="fade-right" data-aos-delay="200">
        <h3 class="text-xl font-heading font-bold mb-4">Contact Us</h3>
        <ul class="space-y-2 text-gray-300">
          <li class="flex items-start">
            <i class="fas fa-map-marker-alt mt-1 mr-3"></i>
            <span><?php echo $value['studio_address'] ?></span>
          </li>
          <li class="flex items-center">
            <i class="fas fa-phone-alt mr-3"></i>
            <span><?php echo $value['mobile_number_1'] ?></span>
          </li>
          <li class="flex items-center">
            <i class="fas fa-envelope mr-3"></i>
            <span><?php echo $value['email'] ?></span>
          </li>
        </ul>
      </div>


      <?php $value = get_field('social_media_links', 'option'); ?>

      <!-- Social -->
      <div data-aos="fade-right" data-aos-delay="300">
        <h3 class="text-xl font-heading font-bold mb-4">Follow Us</h3>
        <div class="flex space-x-4">
          <a href="<?php echo $value['instagram'] ?>"
            class="w-10 h-10 rounded-full bg-white bg-opacity-10 hover:bg-secondary flex items-center justify-center transition-colors">
            <i class="fab fa-facebook-f"></i>
          </a>
          <a href="<?php echo $value['facebook'] ?>"
            class="w-10 h-10 rounded-full bg-white bg-opacity-10 hover:bg-secondary flex items-center justify-center transition-colors">
            <i class="fab fa-instagram"></i>
          </a>
          <a href="<?php echo $value['youtube'] ?>"
            class="w-10 h-10 rounded-full bg-white bg-opacity-10 hover:bg-secondary flex items-center justify-center transition-colors">
            <i class="fab fa-twitter"></i>
          </a>
          <a href="<?php echo $value['twitter__x_'] ?>"
            class="w-10 h-10 rounded-full bg-white bg-opacity-10 hover:bg-secondary flex items-center justify-center transition-colors">
            <i class="fab fa-youtube"></i>
          </a>
        </div>

        <h4 class="mt-6 mb-2 font-heading font-bold">Newsletter</h4>
        <form class="flex" data-aos="fade-right" data-aos-delay="400">
          <input type="email" placeholder="Your email"
            class="px-4 py-2 bg-white bg-opacity-10 text-white rounded-l focus:outline-none  w-full placeholder-gray-300" />
          <button type="submit" class="px-4 bg-secondary hover:bg-purple-600 rounded-r">
            <i class="fas fa-paper-plane"></i>
          </button>
        </form>
      </div>
    </div>

    <div class="border-t border-gray-700 mt-12 pt-8 text-center text-gray-300">
      <p>&copy; 2023 Asquad Dance Studio. All rights reserved.</p>
    </div>
  </div>
</footer>

<?php wp_footer(); ?>
</body>

</html>