<?php
/**
 * Template Name: Blog
 */
get_header(); 
?>

<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-primary to-accent text-light py-20 overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-full h-full bg-[url('<?php echo get_theme_file_uri('/images/dance-bg.jpg'); ?>')] bg-cover bg-center"></div>
    </div>
    <div class="container mx-auto px-6 relative z-10">
        <div class="max-w-3xl">
            <h1 class="text-4xl md:text-6xl font-display font-bold mb-6" id="hero-title">
                Dance <span class="gradient-text">Insights</span>
            </h1>
            <p class="text-xl md:text-2xl mb-8 opacity-90">
                Explore our latest articles, dance tips, and studio news to enhance your dancing journey.
            </p>
            <a href="#featured" class="bg-secondary hover:bg-purple-600 text-white font-medium py-3 px-8 rounded-full transition duration-300 inline-block">
                Read Articles
            </a>
        </div>
    </div>
</section>

<!-- Featured Posts Slider -->
<section id="featured" class="py-8 md:py-16 bg-gray-50 portfolio-fiter-btn">
    <div class="container mx-auto px-4 md:px-6">
        <h2 class="text-2xl md:text-3xl font-display font-bold text-center mb-8 md:mb-12 text-primary">
            Featured Posts
        </h2>

        <?php
        $featured_posts = new WP_Query(array(
            'posts_per_page' => 3,
            'meta_key' => 'featured_post',
            'meta_value' => '1'
        ));
        
        if($featured_posts->have_posts()):
        ?>
        <div class="swiper featured-swiper rounded-lg md:rounded-xl shadow-lg md:shadow-2xl overflow-hidden">
            <div class="swiper-wrapper">
                <?php while($featured_posts->have_posts()): $featured_posts->the_post(); ?>
                <div class="swiper-slide">
                    <div class="relative h-64 sm:h-80 md:h-96 w-full">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent z-10"></div>
                        <?php if(has_post_thumbnail()): ?>
                            <img src="<?php the_post_thumbnail_url('large'); ?>" alt="<?php the_title(); ?>" class="w-full h-full object-cover">
                        <?php endif; ?>
                        <div class="absolute bottom-0 left-0 p-4 md:p-8 z-20 text-light">
                            <?php 
                            $categories = get_the_category();
                            if(!empty($categories)): ?>
                                <span class="bg-secondary text-xs font-medium px-3 py-1 rounded-full mb-2 md:mb-3 inline-block">
                                    <?php echo esc_html($categories[0]->name); ?>
                                </span>
                            <?php endif; ?>
                            <h3 class="text-xl md:text-2xl lg:text-3xl font-display font-bold mb-2 md:mb-3">
                                <?php the_title(); ?>
                            </h3>
                            <p class="text-sm md:text-base mb-3 md:mb-4 opacity-90 line-clamp-2">
                                <?php echo get_the_excerpt(); ?>
                            </p>
                            <a href="<?php the_permalink(); ?>" class="text-secondary text-sm md:text-base font-medium hover:underline">
                                Read More
                            </a>
                        </div>
                    </div>
                </div>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>
            <div class="swiper-pagination"></div>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Blog Posts Grid -->
<section class="py-16 portfolio-fiter-btn">
    <div class="container mx-auto px-6">
        <div class="flex flex-col md:flex-row justify-between items-center mb-12">
            <h2 class="text-3xl font-display font-bold text-primary dark:text-white">
                Latest Articles
            </h2>
            <div class="flex space-x-4">
                <?php 
                // Get all categories
                $categories = get_categories(array(
                    'orderby' => 'name',
                    'order'   => 'ASC'
                ));
                
                echo '<button class="px-4 py-2 bg-primary text-light rounded-full text-sm font-medium" data-category="all">All</button>';
                
                foreach($categories as $category) {
                    echo '<button class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-full text-sm font-medium transition" data-category="' . $category->slug . '">' . $category->name . '</button>';
                }
                ?>
            </div>
        </div>
            

        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="posts-container">
            <?php
            $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
            $args = array(
                'post_type' => 'post',
                'posts_per_page' => 6,
                'paged' => $paged,
            );
            
            $query = new WP_Query($args);
            
            if($query->have_posts()):
                while($query->have_posts()): $query->the_post();
                    get_template_part('template/content', 'blog-card');
                endwhile;
                wp_reset_postdata();
            else:
                echo '<p class="col-span-full text-center">No articles found.</p>';
            endif;
            ?>
        </div>

        <?php if($query->max_num_pages > 1): ?>
        <div class="mt-12 text-center">
            <button id="load-more" class="bg-primary hover:bg-accent text-light font-medium py-3 px-8 rounded-full transition duration-300 inline-block" 
                    data-page="1" 
                    data-max="<?php echo $query->max_num_pages; ?>">
                Load More Articles
            </button>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Newsletter Section -->
<section class="py-16 bg-gradient-to-r from-primary to-accent text-light overflow-hidden">
    <div class="container mx-auto px-6 text-center">
        <h2 class="text-3xl font-display font-bold mb-4">
            Stay Updated With Our Studio
        </h2>
        <p class="max-w-2xl mx-auto mb-8 opacity-90">
            Subscribe to our newsletter for the latest dance tips, class updates, and exclusive offers.
        </p>
        <?php echo do_shortcode('[your_newsletter_shortcode]'); ?>
    </div>
</section>

<script>
// AJAX load more and category filtering
jQuery(document).ready(function($) {
    // Load more posts
    $('#load-more').on('click', function() {
        var button = $(this);
        var page = button.data('page');
        var maxPages = button.data('max');
        var category = $('.portfolio-fiter-btn .bg-primary').data('category');
        
        $.ajax({
            url: '<?php echo admin_url('admin-ajax.php'); ?>',
            type: 'POST',
            data: {
                action: 'load_more_posts',
                page: page,
                category: category
            },
            beforeSend: function() {
                button.text('Loading...');
            },
            success: function(response) {
                if(response) {
                    button.data('page', page + 1);
                    $('#posts-container').append(response);
                    button.text('Load More Articles');
                    
                    if(page + 1 >= maxPages) {
                        button.remove();
                    }
                } else {
                    button.remove();
                }
            }
        });
    });
    
    // Category filtering
    $('.portfolio-fiter-btn button').on('click', function() {
        var category = $(this).data('category');
        
        $('.portfolio-fiter-btn button').removeClass('bg-primary text-light').addClass('bg-gray-100');
        $(this).removeClass('bg-gray-100').addClass('bg-primary text-light');
        
        $.ajax({
            url: '<?php echo admin_url('admin-ajax.php'); ?>',
            type: 'POST',
            data: {
                action: 'filter_posts',
                category: category
            },
            beforeSend: function() {
                $('#posts-container').html('<div class="col-span-full text-center">Loading...</div>');
            },
            success: function(response) {
                $('#posts-container').html(response);
                $('#load-more').data('page', 1);
                
                if($('#posts-container').children().length < 6) {
                    $('#load-more').hide();
                } else {
                    $('#load-more').show();
                }
            }
        });
    });
});
</script>

<?php get_footer(); ?>