<?php
/**
 * Template Name: Service
 */
get_header();
?>


<?php $fields = get_field('our_service_section') ;?>
<!-- Service section -->
<section class="py-20 bg-primary dark:bg-accent text-white overflow-hidden">
    <div class="container mx-auto px-6">
        <h2 class="text-3xl md:text-4xl font-heading font-bold mb-4 text-center">
            <?= $fields['heading'] ?>
        </h2>
        <div class="w-20 h-1 bg-secondary mx-auto mb-6"></div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
            <?php foreach($fields['service_card'] as $service): ?>
                <div class="service-card bg-white p-4 rounded-2xl shadow-lg hover:shadow-xl transition-all" data-aos="zoom-in">
                    <div class="dance-icon w-24 h-24 mx-auto mb-3 couple-animation">
                        <img src="<?= $service['service_gifimage'] ?>" alt="<?= $service['service_name'] ?>" />
                    </div>
                    <h3 class="text-2xl font-display font-bold text-center mb-2 text-black">
                        <?= $service['service_name'] ?>
                    </h3>
                    <p class="text-gray-600 text-center">
                        <?= $service['service_details'] ?>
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



<?php get_footer(); ?>