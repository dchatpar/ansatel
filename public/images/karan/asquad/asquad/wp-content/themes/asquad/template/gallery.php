<?php
/**
 * Template Name: Gallery
 */
get_header();
?>



<?php $fields = get_field('gallery_section'); ?>
<!-- Gallery Section -->
<section class="py-10 bg-gray-100 dark:bg-primary overflow-hidden">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-heading font-bold mb-4 text-primary dark:text-light">
                <?php echo $fields['heading']; ?>
            </h2>
            <div class="w-20 h-1 bg-secondary mx-auto mb-6"></div>
            <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto" data-aos="fade-up"
                data-aos-delay="100">
                <?php echo $fields['paragraph']; ?>
            </p>
        </div>

        <!-- Gallery Grid - Masonry Style -->
        <div class="columns-1 sm:columns-2 lg:columns-3 gap-4 space-y-4" id="gallery-grid">
            <!-- Loop through the images -->
            <?php foreach ($fields['images_of_moments'] as $image) { ?>
                <div class="gallery-item relative group break-inside-avoid overflow-hidden rounded-lg" data-aos="fade-up">
                    <img src="<?php echo $image['image']; ?>" alt="Dance Moment"
                        class="w-full h-auto object-cover transition duration-500 group-hover:scale-105" />
                </div>
            <?php } ?>
        </div>
    </div>

    <!-- View More Button -->
    <div class="text-center mt-12" data-aos="fade-up">
        <button
            class="px-8 py-3 bg-primary-500 hover:bg-primary-600 dark:bg-secondary-600 dark:hover:bg-secondary-700 text-white rounded-full font-medium transition duration-300">
            View More
        </button>
    </div>
</section>


<?php $fields = get_field('youtube_section'); ?>
<!-- Main Gallery Section -->
<section class="py-20 bg-primary-100 dark:bg-primary-900 overflow-hidden">
    <div class="container mx-auto px-4">

        <!-- Heading & Paragraph -->
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-heading font-bold mb-4 text-primary dark:text-light">
                <?php echo esc_html($fields['heading']); ?>
            </h2>
            <div class="w-20 h-1 bg-secondary mx-auto mb-6"></div>
            <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
                <?php echo esc_html($fields['paragraph']); ?>
            </p>
        </div>

        <!-- YouTube Videos -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php if (!empty($fields['youtube_video_links'])): ?>
                <?php foreach ($fields['youtube_video_links'] as $index => $video): ?>
                    <?php
                    // Extract video ID from youtu.be or youtube.com URL
                    $url = $video['enter_the_youtube_video_link'];
                    preg_match('/(?:youtu\.be\/|youtube\.com\/watch\?v=)([^\&\?\/]+)/', $url, $matches);
                    $video_id = $matches[1] ?? '';
                    ?>
                    <?php if ($video_id): ?>
                        <div class="relative overflow-hidden rounded-lg shadow-lg" data-aos="zoom-in"
                            data-aos-delay="<?php echo $index * 100; ?>">
                            <iframe width="100%" height="315"
                                src="https://www.youtube.com/embed/<?php echo esc_attr($video_id); ?>?autoplay=0" frameborder="0"
                                allow="autoplay; encrypted-media" allowfullscreen></iframe>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    </div>
</section>



<?php get_footer(); ?>