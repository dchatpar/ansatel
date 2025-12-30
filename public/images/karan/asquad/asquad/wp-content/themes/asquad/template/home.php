<?php
/**
 * Template Name: Home
 */
get_header(); 
?>


<?php $fields = get_field('hero_section'); ?>

<!-- Hero Section -->
<section class="relative h-screen flex items-center justify-center bg-primary dark:bg-accent overflow-hidden">
  <div class="absolute inset-0 bg-black opacity-50"></div>
  <video autoplay muted loop class="absolute w-full h-full object-cover">
    <source src="<?= $fields['background_video'] ?>" type="video/mp4" />
  </video>

  <div class="relative z-10 text-center px-6 text-white" data-aos="fade-up" data-aos-anchor-placement="center-bottom">
    <h1 class="text-4xl md:text-6xl lg:text-7xl font-heading font-bold mb-6">
      <?= $fields['heading'] ?>
    </h1>
    <p class="text-xl md:text-2xl mb-8 max-w-2xl mx-auto">
      <?= $fields['paragraph'] ?>
    </p>
    <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
      <a href="<?= $fields['button_1_link'] ?>"
        class="px-8 py-3 bg-secondary hover:bg-purple-600 rounded-full font-medium transition-colors"><?= $fields['button_1_text'] ?></a>
      <a href="<?= $fields['button_2_link'] ?>"
        class="px-8 py-3 bg-transparent border-2 border-white hover:bg-white hover:text-primary rounded-full font-medium transition-colors"><?= $fields['button_2_text'] ?></a>
    </div>
  </div>

  <div class="absolute bottom-10 left-0 right-0 flex justify-center animate-bounce">
    <a href="#classes" class="text-white text-2xl">
      <i class="fas fa-chevron-down"></i>
    </a>
  </div>
</section>



<?php $fields = get_field('dance_classes_section') ;?>

<!-- Classes Section -->
<section id="classes" class="py-20 bg-white dark:bg-accent">
  <div class="container mx-auto px-6">
    <div class="text-center mb-16" data-aos="fade-down" data-aos-easing="ease-out-cubic">
      <h2 class="text-3xl md:text-4xl font-heading font-bold mb-4 text-primary dark:text-light">
        <?= $fields['heading'] ?>
      </h2>
      <div class="w-20 h-1 bg-secondary mx-auto mb-6"></div>
      <p class="max-w-2xl mx-auto text-accent dark:text-gray-300">
        <?= $fields['paragraph'] ?>

      </p>
    </div>

    <!-- Swiper Classes -->
    <div class="swiper classes-swiper" data-aos="flip-up" data-aos-delay="200">
      <div class="swiper-wrapper pb-12">
        <?php $slider = $fields['dance_class_card'] ?>


        <!-- Class Slider -->
        <?php foreach ($slider as $slide): ?>
          <div class="swiper-slide">
            <div
              class="class-card bg-white dark:bg-primary rounded-xl shadow-lg overflow-hidden transition-all duration-300 flex flex-col h-full">

              <div class="h-50 bg-gradient-to-r from-primary to-accent flex items-center justify-center">
                <img src="<?php echo esc_url($slide['image']); ?>" alt="<?php echo esc_attr($slide['image']); ?>"
                  class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
              </div>

              <div class="p-6 flex flex-col justify-between flex-grow">
                <h3 class="text-xl font-heading font-bold mb-2 text-primary dark:text-light">
                  <?php echo esc_html($slide['class_name']); ?>
                </h3>
                <p class="text-accent dark:text-gray-300 mb-4">
                  <?php echo esc_html($slide['class_intro_paragraph']); ?>
                </p>
                <div class="flex justify-between items-center">
                  <span class="text-accent dark:text-gray-300"><i
                      class="fas fa-clock mr-2"></i><?php echo esc_html($slide['day_&_time']); ?></span>
                  <a href="<?php echo esc_url($slide['button_link']); ?>"
                    class="text-secondary hover:text-purple-600"><?php echo esc_html($slide['button_']); ?></a>
                </div>
              </div>

            </div>
          </div>
        <?php endforeach; ?>




      </div>
      <!-- Add Pagination -->
      <div class="swiper-pagination"></div>
    </div>

    <div class="text-center mt-12" data-aos="zoom-in" data-aos-delay="300">
      <a href="#"
        class="inline-block px-8 py-3 bg-primary hover:bg-secondary text-white rounded-full font-medium transition-colors">
        View All Classes
      </a>
    </div>
  </div>
</section>



<?php $fields = get_field('choreographer_section') ;?>
<!-- Instructors/Choreographers Section -->
<section id="instructors" class="py-20 bg-gray-100 dark:bg-primary overflow-hidden">
  <div class="container mx-auto px-6">
    <div class="text-center mb-16" data-aos="fade-down">
      <h2 class="text-3xl md:text-4xl font-heading font-bold mb-4 text-primary dark:text-light">
        <?= $fields['heading'] ?>
      </h2>
      <div class="w-20 h-1 bg-secondary mx-auto mb-6"></div>
      <p class="max-w-2xl mx-auto text-accent dark:text-gray-300">
        <?= $fields['paragraph'] ?>
      </p>
    </div>

    <!-- Instructors Grid for Desktop -->
    <div class="hidden md:grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8" id="instructors-grid">
      <?php foreach ($fields['choreogrpaher_card'] as $index => $choreographer): ?>
        <div class="instructor-card bg-white dark:bg-accent rounded-lg shadow-md overflow-hidden text-center p-6 h-full"
          data-aos="fade-up" data-aos-delay="<?= 100 + ($index * 100) ?>">
          <div class="w-32 h-32 mx-auto mb-4 rounded-full overflow-hidden border-4 border-secondary border-opacity-30">
            <img src="<?= esc_url($choreographer['choreographer_image']) ?>"
              alt="<?= esc_attr($choreographer['choreographer_name']) ?>" class="w-full h-full object-cover" />
          </div>
          <h3 class="text-xl font-heading font-bold mb-1 text-primary dark:text-light">
            <?= esc_html($choreographer['choreographer_name']) ?>
          </h3>
          <p class="text-secondary mb-4"><?= esc_html($choreographer['choreographer_tag']) ?></p>
          <p class="text-accent dark:text-gray-300 mb-4">
            <?= esc_html($choreographer['choreographer_intro']) ?>
          </p>
          <?php if (
            !empty($choreographer['choreographer_social_link']['instagram']) ||
            !empty($choreographer['choreographer_social_link']['tweeter']) ||
            !empty($choreographer['choreographer_social_link']['linkdein'])
          ): ?>
            <div class="flex justify-center space-x-4">
              <?php if (!empty($choreographer['choreographer_social_link']['instagram'])): ?>
                <a href="<?= esc_url($choreographer['choreographer_social_link']['instagram']) ?>"
                  class="text-accent dark:text-gray-300 hover:text-secondary">
                  <i class="fab fa-instagram"></i>
                </a>
              <?php endif; ?>

              <?php if (!empty($choreographer['choreographer_social_link']['tweeter'])): ?>
                <a href="<?= esc_url($choreographer['choreographer_social_link']['tweeter']) ?>"
                  class="text-accent dark:text-gray-300 hover:text-secondary">
                  <i class="fab fa-twitter"></i>
                </a>
              <?php endif; ?>

              <?php if (!empty($choreographer['choreographer_social_link']['linkdein'])): ?>
                <a href="<?= esc_url($choreographer['choreographer_social_link']['linkdein']) ?>"
                  class="text-accent dark:text-gray-300 hover:text-secondary">
                  <i class="fab fa-linkedin"></i>
                </a>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Swiper Instructors for Mobile -->
    <div class="md:hidden swiper instructors-swiper-mobile px-7" data-aos="fade-up">
      <div class="swiper-wrapper pb-12">
        <?php foreach ($fields['choreogrpaher_card'] as $choreographer): ?>
          <div class="swiper-slide">
            <div class="bg-white dark:bg-accent rounded-lg shadow-md overflow-hidden text-center p-6 h-full">
              <div
                class="w-32 h-32 mx-auto mb-4 rounded-full overflow-hidden border-4 border-secondary border-opacity-30">
                <img src="<?= esc_url($choreographer['choreographer_image']) ?>"
                  alt="<?= esc_attr($choreographer['choreographer_name']) ?>" class="w-full h-full object-cover" />
              </div>
              <h3 class="text-xl font-heading font-bold mb-1 text-primary dark:text-light">
                <?= esc_html($choreographer['choreographer_name']) ?>
              </h3>
              <p class="text-secondary mb-4"><?= esc_html($choreographer['choreographer_tag']) ?></p>
              <p class="text-accent dark:text-gray-300 mb-4">
                <?= esc_html($choreographer['choreographer_intro']) ?>
              </p>
              <?php if (
                !empty($choreographer['choreographer_social_link']['instagram']) ||
                !empty($choreographer['choreographer_social_link']['tweeter']) ||
                !empty($choreographer['choreographer_social_link']['linkdein'])
              ): ?>
                <div class="flex justify-center space-x-4">
                  <?php if (!empty($choreographer['choreographer_social_link']['instagram'])): ?>
                    <a href="<?= esc_url($choreographer['choreographer_social_link']['instagram']) ?>"
                      class="text-accent dark:text-gray-300 hover:text-secondary">
                      <i class="fab fa-instagram"></i>
                    </a>
                  <?php endif; ?>

                  <?php if (!empty($choreographer['choreographer_social_link']['tweeter'])): ?>
                    <a href="<?= esc_url($choreographer['choreographer_social_link']['tweeter']) ?>"
                      class="text-accent dark:text-gray-300 hover:text-secondary">
                      <i class="fab fa-twitter"></i>
                    </a>
                  <?php endif; ?>

                  <?php if (!empty($choreographer['choreographer_social_link']['linkdein'])): ?>
                    <a href="<?= esc_url($choreographer['choreographer_social_link']['linkdein']) ?>"
                      class="text-accent dark:text-gray-300 hover:text-secondary">
                      <i class="fab fa-linkedin"></i>
                    </a>
                  <?php endif; ?>
                </div>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <!-- Add Pagination -->
      <div class="swiper-pagination dark:text-white"></div>
    </div>
  </div>
</section>



<?php $fields = get_field('our_achievement_section'); ?>
<!-- Counter Section -->
<section class="py-20 bg-gray-100 dark:bg-primary overflow-hidden">
  <div class="container mx-auto px-4">
    <div class="text-center mb-16">
      <h2 class="text-3xl md:text-4xl font-heading font-bold mb-4 text-primary dark:text-light">
        <?php echo $fields['heading']; ?>
      </h2>
      <div class="w-20 h-1 bg-secondary mx-auto mb-6"></div>
      <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
        <?php echo $fields['paragraph']; ?>
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
      <?php
      // Loop through the counter_section array and generate each counter item
      foreach ($fields['counter_section'] as $counter):
        $tag_name = $counter['tag_name'];
        $counter_number = $counter['counter_number'];
        ?>
        <div class="text-center dark:text-secondary" data-aos="fade-up" data-aos-delay="200">
          <div class="text-5xl font-bold mb-2 counter" data-target="<?php echo $counter_number; ?>">
            0 <span class="text-lg">+</span>
          </div>
          <p class="text-gray-700 dark:text-gray-300 uppercase tracking-wider text-sm">
            <?php echo $tag_name; ?>
          </p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>



<?php $fields = get_field('portfolio_section') ;?>
<!-- Portfolio Section -->
<section class="py-20 bg-gray-100 dark:bg-primary overflow-hidden">
  <div class="container mx-auto px-4">
    <div class="text-center mb-16">
      <h2 class="text-3xl md:text-4xl font-heading font-bold mb-4 text-primary dark:text-light">
        <?php echo $fields['heading']; ?>
      </h2>
      <div class="w-20 h-1 bg-secondary mx-auto mb-6"></div>
      <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
        <?php echo $fields['paragraph']; ?>
      </p>
    </div>

    <!-- Portfolio Filter -->
    <div class="flex justify-center mb-12 " data-aos="fade-up">
      <div class="inline-flex flex-wrap gap-2">
      <button class="px-4 py-2 rounded-full bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 filter-btn"
            data-filter="all">
            <?php echo "All" ; ?>
          </button>
        <?php foreach ($fields['category_type'] as $category): ?>
          <button class="px-4 py-2 rounded-full bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 filter-btn"
            data-filter="<?php echo strtolower($category['lists_of_dance_category']); ?>">
            <?php echo $category['lists_of_dance_category']; ?>
          </button>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Portfolio Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 overflow-hidden" id="portfolio-grid">
      <?php foreach ($fields['portfolio_card'] as $portfolio): ?>
        <div class="portfolio-item group relative overflow-hidden rounded-lg shadow-lg"
          data-category="<?php echo strtolower($portfolio['category_tag']); ?>" data-aos="fade-up" data-aos-delay="200">
          <img src="<?php echo $portfolio['image']; ?>" alt="<?php echo $portfolio['dance_name']; ?>"
            class="w-full h-64 object-cover transition duration-500 group-hover:scale-110" />
          <div
            class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300">
            <div class="text-center p-4">
              <h3 class="text-white text-xl font-bold mb-2"><?php echo $portfolio['organizer_name']; ?></h3>
              <p class="text-gray-200"><?php echo $portfolio['dance_name']; ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<script>
  const filterBtns = document.querySelectorAll(".filter-btn");
  const portfolioItems = document.querySelectorAll(".portfolio-item");

  filterBtns.forEach((btn) => {
    btn.addEventListener("click", function () {
      // Update active button
      filterBtns.forEach((b) =>
        b.classList.remove(
          "active",
          "bg-primary-500",
          "dark:bg-secondary-600",
          "text-white"
        )
      );
      filterBtns.forEach((b) =>
        b.classList.add(
          "bg-gray-200",
          "dark:bg-gray-700",
          "text-gray-800",
          "dark:text-gray-200"
        )
      );

      this.classList.add(
        "active",
        "bg-primary-500",
        "dark:bg-secondary-600",
        "text-white"
      );
      this.classList.remove(
        "bg-gray-200",
        "dark:bg-gray-700",
        "text-gray-800",
        "dark:text-gray-200"
      );

      // Filter items
      const filter = this.getAttribute("data-filter");

      portfolioItems.forEach((item) => {
        if (
          filter === "all" ||
          item.getAttribute("data-category") === filter
        ) {
          item.style.display = "block";
          anime({
            targets: item,
            opacity: [0, 1],
            duration: 600,
            easing: "easeInOutQuad",
          });
        } else {
          item.style.display = "none";
        }
      });
    });
  });
</script>



<!-- Testimonials -->
<?php $fields = get_field('testinomial_review_section') ;?>
<section id="testimonials" class="py-20 bg-primary dark:bg-accent text-white overflow-hidden">
  <div class="container mx-auto px-6">
    <div class="text-center mb-16" data-aos="zoom-in">
      <h2 class="text-3xl md:text-4xl font-heading font-bold mb-4">
        <?php echo $fields['heading']; ?>
      </h2>
      <div class="w-20 h-1 bg-secondary mx-auto mb-6"></div>
    </div>

    <!-- Swiper Testimonials -->
    <div class="swiper testimonials-swiper" data-aos="fade-up" data-aos-anchor-placement="top-bottom">
      <div class="swiper-wrapper pb-12">
        <!-- Loop through each testimonial -->
        <?php foreach ($fields['user_name_rating_&_review'] as $review) { ?>
          <div class="swiper-slide">
            <div class="bg-white bg-opacity-10 dark:bg-opacity-20 rounded-lg p-8 backdrop-blur-sm h-full">
              <div class="flex items-center mb-6">
                <div class="w-16 h-16 rounded-full overflow-hidden mr-4 border-2 border-secondary">
                  <img src="<?php echo $review['picture']; ?>" alt="Student" class="w-full h-full object-cover" />
                </div>
                <div>
                  <h4 class="font-heading font-bold"><?php echo $review['name']; ?></h4>
                  <div class="flex text-yellow-400">
                    <?php
                    // Dynamically add the stars based on the rating
                    $rating = intval($review['rating_out_of_5']);
                    for ($i = 0; $i < $rating; $i++) {
                      echo '<i class="fas fa-star"></i>';
                    }
                    ?>
                  </div>
                </div>
              </div>
              <p class="text-gray-300">
                "<?php echo $review['comment']; ?>"
              </p>
            </div>
          </div>
        <?php } ?>
      </div>

      <!-- Add Pagination -->
      <div class="swiper-pagination"></div>
    </div>
  </div>
</section>







<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-primary to-secondary text-white overflow-hidden">
  <div class="container mx-auto px-6 text-center" data-aos="zoom-out">
    <h2 class="text-3xl md:text-4xl font-heading font-bold mb-6">
      Ready to Start Your Dance Journey?
    </h2>
    <p class="text-xl mb-8 max-w-2xl mx-auto">
      Join our community today and discover the joy of movement.
    </p>
    <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
      <a href="#"
        class="px-8 py-4 bg-white text-primary hover:bg-gray-100 rounded-full font-medium transition-colors">Sign Up
        Now</a>
      <a href="#"
        class="px-8 py-4 bg-transparent border-2 border-white hover:bg-white hover:text-primary rounded-full font-medium transition-colors">Book
        a Trial Class</a>
    </div>
  </div>
</section>

<?php get_footer(); ?>