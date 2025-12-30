<?php get_header(); ?>

<main class="container mx-auto px-6 py-12">
    <div class="max-w-4xl mx-auto">
        <!-- Breadcrumbs -->
        <div class="mb-6 text-sm text-gray-600">
            <?php
            if (function_exists('yoast_breadcrumb')) {
                yoast_breadcrumb('<p id="breadcrumbs">', '</p>');
            }
            ?>
        </div>
        
        <!-- Featured Image -->
        <?php if(has_post_thumbnail()): ?>
        <div class="mb-8 rounded-xl overflow-hidden">
            <img src="<?php the_post_thumbnail_url('large'); ?>" alt="<?php the_title(); ?>" class="w-full h-auto">
        </div>
        <?php endif; ?>
        
        <!-- Post Header -->
        <header class="mb-8">
            <?php 
            $categories = get_the_category();
            if(!empty($categories)): ?>
                <span class="bg-secondary text-light text-xs font-medium px-3 py-1 rounded-full mb-4 inline-block">
                    <?php echo esc_html($categories[0]->name); ?>
                </span>
            <?php endif; ?>
            
            <h1 class="text-3xl md:text-4xl font-display font-bold mb-4"><?php the_title(); ?></h1>
            
            <div class="flex items-center text-sm text-gray-600">
                <span class="mr-4"><?php echo get_the_date(); ?></span>
                <?php 
                $reading_time = get_field('reading_time');
                if($reading_time): ?>
                    <span><?php echo $reading_time; ?> min read</span>
                <?php endif; ?>
            </div>
        </header>
        
        <!-- Post Content -->
        <article class="prose max-w-none mb-12">
            <?php the_content(); ?>
        </article>
        
        <!-- Tags -->
        <?php if(has_tag()): ?>
        <div class="mb-12">
            <h3 class="text-sm font-medium text-gray-900 mb-2">Tags:</h3>
            <div class="flex flex-wrap gap-2">
                <?php the_tags('', '', ''); ?>
            </div>
        </div>
        <?php endif; ?>
        
       
        
        <!-- Related Posts -->
        <?php 
        $related_posts = get_field('related_posts');
        if($related_posts || get_the_category()): ?>
        <section class="mb-12">
            <h2 class="text-2xl font-display font-bold mb-6">Related Articles</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php 
                if($related_posts) {
                    foreach($related_posts as $post):
                        setup_postdata($post);
                        get_template_part('template/content', 'blog-card');
                    endforeach;
                    wp_reset_postdata();
                } else {
                    // Fallback to same category posts if no related posts selected
                    $categories = get_the_category();
                    $category_id = $categories[0]->term_id;
                    
                    $args = array(
                        'category__in' => array($category_id),
                        'post__not_in' => array(get_the_ID()),
                        'posts_per_page' => 3,
                        'orderby' => 'rand'
                    );
                    
                    $related_query = new WP_Query($args);
                    
                    if($related_query->have_posts()):
                        while($related_query->have_posts()): $related_query->the_post();
                            get_template_part('template/content', 'blog-card');
                        endwhile;
                        wp_reset_postdata();
                    else:
                        echo '<p>No related articles found.</p>';
                    endif;
                }
                ?>
            </div>
        </section>
        <?php endif; ?>
        
       
    </div>
</main>

<?php get_footer(); ?>