<article class="blog-card bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition duration-300" data-categories="<?php echo strip_tags(get_the_category_list(',', '', get_the_ID())); ?>">
    <div class="overflow-hidden h-48">
        <?php if(has_post_thumbnail()): ?>
            <img src="<?php the_post_thumbnail_url('medium_large'); ?>" alt="<?php the_title(); ?>" class="w-full h-full object-cover blog-image transition duration-500">
        <?php endif; ?>
    </div>
    <div class="p-6">
        <?php 
        $categories = get_the_category();
        if(!empty($categories)): ?>
            <span class="text-secondary text-xs font-medium uppercase tracking-wider">
                <?php echo esc_html($categories[0]->name); ?>
            </span>
        <?php endif; ?>
        <h3 class="text-xl font-display font-bold mt-2 mb-3">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h3>
        <p class="text-gray-600 mb-4">
            <?php echo get_the_excerpt(); ?>
        </p>
        <div class="flex justify-between items-center">
            <span class="text-sm text-gray-500"><?php echo get_the_date(); ?></span>
            <?php 
            $reading_time = get_field('reading_time');
            if($reading_time): ?>
                <span class="text-sm text-gray-500"><?php echo $reading_time; ?> min read</span>
            <?php endif; ?>
            <a href="<?php the_permalink(); ?>" class="text-primary hover:text-secondary font-medium text-sm">
                Read More →
            </a>
        </div>
    </div>
</article>