<?php
/**
 * Template Name: About
 */
get_header();
?>



<?php $fields = get_field('banner_slider'); ?>
<!-- Banner Slider -->
<div class="swiper sliderSwiper rounded-sm overflow-hidden ">
  <div class="swiper-wrapper object-cover h-30">
    <?php foreach ($fields as $img): ?>
      <div class="swiper-slide ">
        <img src="<?php echo $img['image']; ?>" class="w-full object-cover md:h-[500px]" />
      </div>
    <?php endforeach; ?>
  </div>
  <!-- <div class="swiper-pagination"></div> -->
</div>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const sliderSwiper = new Swiper(".sliderSwiper", {
      loop: true,
      effect: "cube",
      autoplay: {
        delay: 5000,
        disableOnInteraction: false,
      },
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
      speed: 1500,
    });
  });

</script>

<?php $fields = get_field('founder_section'); ?>
<?php
// var_dump($fields);
?>

<!-- Founder Section -->
<section class="py-5 bg-white dark:bg-primary text-white">
  <div class="container mx-auto px-3">
    <div class="grid md:grid-cols-2 gap-16 items-center" data-aos="fade-up">

      <!-- Content Box -->
      <div class="relative group">
        <div class="journey-pattern absolute -inset-8 rounded-3xl transform -skew-y-3"></div>
        <div class="relative bg-white rounded-xl py-8 px-2 shadow-sm text-justify dark:bg-accent dark:text-white">

          <div class="space-y-6 text-gray-600 dark:text-white p-3 text-justify">
            <h2 class="text-3xl md:text-4xl font-heading font-bold mb-1 text-primary text-center dark:text-light">
              <?php echo esc_html($fields['heading']); ?>
            </h2>
            <div class="w-20 h-1 bg-secondary mx-auto mb-2"></div>
            <?php echo $fields['content_about_us']; ?>
          </div>
        </div>
      </div>

      <!-- Founder Image + Name -->
      <div class="relative" data-aos="zoom-in">
        <div class="founder-frame bg-gradient-to-br from-secondary to-primary p-1 rounded-2xl">
          <img src="<?php echo esc_url($fields['founder_image']); ?>" class="lazy w-full object-cover rounded-2xl"
            alt="Founder <?php echo esc_attr($fields['founder_name']); ?>" loading="lazy" />
        </div>
        <div class="absolute -bottom-8 left-1/2 -translate-x-1/2 bg-white px-6 py-3 rounded-full shadow-lg">
          <h3 class="font-display font-bold text-primary text-2xl text-center p-3">
            <?php echo esc_html($fields['founder_name']); ?>
          </h3>
          <?php if (!empty($fields['founder_label'])): ?>
            <p class="text-sm text-secondary text-center">
              <?php echo esc_html($fields['founder_label']); ?>
            </p>
          <?php endif; ?>
        </div>
      </div>

    </div>
  </div>
</section>


<?php $fields = get_field('family_section'); ?>
<!-- Team Section -->
<section class="py-20 bg-accent text-light">
  <div class="container mx-auto px-6">
    <h2 class="text-3xl md:text-4xl font-heading font-bold mb-4 text-primary text-white text-center">
      <?php echo esc_html($fields['heading']); ?>
    </h2>
    <div class="w-20 h-1 bg-secondary mx-auto mb-6"></div>

    <div class="grid md:grid-cols-3 gap-12">
      <?php if (!empty($fields['']) && is_array($fields[''])): ?>
        <?php foreach ($fields[''] as $member): ?>
          <div class="team-card bg-white/10 p-8 rounded-2xl backdrop-blur-sm hover:bg-white/20 transition-all" data-aos="flip-left">
            <div class="team-photo relative w-48 h-48 mx-auto mb-6 transition-transform">
              <img src="<?php echo esc_url($member['member_picture']); ?>"
                   class="lazy w-full h-full object-cover rounded-full border-4 border-secondary"
                   loading="lazy"
                   alt="<?php echo esc_attr($member['member_name']); ?>" />
              <div class="absolute inset-0 border-2 border-light/30 rounded-full animate-pulse"></div>
            </div>
            <h3 class="text-2xl font-display font-bold text-center mb-2">
              <?php echo esc_html($member['member_name']); ?>
            </h3>
            <p class="text-secondary text-center mb-4">
              <?php echo esc_html($member['member_tag']); ?>
            </p>
            <p class="text-center text-light/80">
              <?php echo esc_html($member['member_speciality']); ?>
            </p>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>



<?php get_footer(); ?>