<?php get_header(); ?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700;900&display=swap');
    /* Hiding the default WordPress theme junk */
    header.site-header, footer.site-footer { display: none !important; }
    
   /* 3. Hero Section */
    body { 
    margin: 0; 
    background: #e0e0e0; 
    font-family: 'Montserrat', sans-serif; /* Applied premium font */
}

    .mobile-app { max-width: 414px; margin: 0 auto; background: #fff; min-height: 100vh; overflow-x: hidden; box-shadow: 0 0 20px rgba(0,0,0,0.2); }
    
    /* 1. Announcement Bar */
    .announcement { background: #000; color: #fff; text-align: center; padding: 10px; font-size: 12px; }
    
    /* 2. Top Navigation */
    .top-nav { display: flex; justify-content: space-between; align-items: center; padding: 15px 20px; font-weight: 900; font-size: 24px; }
    .nav-icons span { margin-left: 15px; font-size: 18px; cursor: pointer; }
    
    /* 3. Hero Section */
    body { 
    margin: 0; 
    background: #e0e0e0; 
    font-family: 'Montserrat', sans-serif; /* Applied premium font */
}

/* 2. The Pro Hero Overlay */
.hero {
    position: relative;
    background-image: url('<?php echo esc_url(get_field('hero_background')); ?>');
    background-size: cover; 
    background-position: center top; /* Keeps faces/clothes in frame */
    padding: 100px 20px; 
    text-align: center; 
    color: #fff; /* White text looks much cleaner */
    z-index: 1;
}

/* This creates a sleek, dark tint over the image so white text pops */
.hero::before {
    content: "";
    position: absolute;
    top: 0; left: 0; width: 100%; height: 100%;
    background: rgba(0, 0, 0, 0.6); /* 50% dark overlay */
    z-index: -1;
}

/* Upgraded Typography spacing */
.hero h1 { 
    font-size: 42px; /* Bigger, bolder impact */
    font-weight: 900; 
    margin: 0 0 15px 0; 
    text-transform: uppercase; 
    line-height: 1.1; 
    letter-spacing: -1px; /* Tighter letter spacing looks modern */
    text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
}
.hero p { 
    font-size: 14px; 
    margin: 0 0 30px 0; 
    font-weight: 500; 
    line-height: 1.5;
    opacity: 0.9;
}
.hero .btn { 
    display: inline-block; 
    background: #fff; /* Inverted button for contrast */
    color: #000; 
    padding: 15px 45px; 
    text-decoration: none; 
    border-radius: 30px; 
    font-weight: 700; 
    text-transform: uppercase;
    font-size: 14px;
    transition: all 0.3s ease;
}

/* 3. The Logo Blend Fix */
.brands { 
    background: #000; 
    padding: 25px 20px; 
    display: flex; 
    justify-content: space-evenly; 
    align-items: center; 
}
.brands img { 
   max-height: 50px; 
   width: auto;/* Made them slightly bigger so they look balanced */
    filter: grayscale(100%) invert(1) brightness(200%); /* Removes color, then inverts, then brightens */
    mix-blend-mode: screen; /* Makes the background completely vanish */
    opacity: 0.9;
}
    /* 5. Products Section */
    .products-section { padding: 30px 20px; }
    .products-section h2 { text-align: center; font-size: 28px; text-transform: uppercase; margin-bottom: 20px; font-weight: 900; }
    .product-grid { display: flex; gap: 15px; overflow-x: auto; padding-bottom: 20px;
    -webkit-overflow-scrolling: touch; /* Smooth scroll on iPhones */
}
    .product-card { flex: 0 0 160px; }
    .product-card img { width: 100%; height: 200px; object-fit: cover; border-radius: 15px; background: #f0f0f0; }
    .product-title { font-weight: bold; font-size: 14px; margin: 10px 0 5px; }
    .product-rating { color: #FFC107; font-size: 13px; margin-bottom: 5px; }
    .product-price { font-weight: bold; font-size: 18px; }
    .original-price { text-decoration: line-through; color: #999; font-size: 14px; margin-left: 5px; font-weight: normal; }
</style>

<div class="mobile-app">
    
    <div class="announcement">
        <?php the_field('announcement_text'); ?>
    </div>

    <div class="top-nav">
        <div class="logo">SHOP.CO</div>
        <div class="nav-icons">
            <span>🔍</span> <span>🛒</span> <span>👤</span>
        </div>
    </div>

   <style>
    /* Stats Section CSS */
    .stats { 
        display: flex; 
        justify-content: space-around; 
        padding: 20px 10px; 
        background: #fff; 
        text-align: center;
    }
    .stat-item h3 { font-size: 24px; font-weight: 900; margin: 0; }
    .stat-item p { font-size: 12px; color: #666; margin: 5px 0 0; }
    .stat-divider { width: 1px; background: #eee; height: 40px; align-self: center; }

    /* View All Button CSS */
    .view-all-container { text-align: center; margin-top: 20px; }
    .view-all-btn { 
        display: inline-block; 
        width: 90%; 
        padding: 15px; 
        border: 1px solid #eee; 
        border-radius: 30px; 
        text-decoration: none; 
        color: #000; 
        font-weight: 500; 
    }
</style>

<div class="hero">
    <h1><?php the_field('hero_heading'); ?></h1>
    <p><?php the_field('hero_subheading'); ?></p>
    <a href="<?php echo esc_url(get_field('hero_button_link')); ?>" class="btn">
        <?php the_field('hero_button_text'); ?>
    </a>
</div>

<div class="stats">
    <div class="stat-item">
        <h3><?php the_field('stat_1_number'); ?></h3>
        <p>International Brands</p>
    </div>
    <div class="stat-divider"></div>
    <div class="stat-item">
        <h3><?php the_field('stat_2_number'); ?></h3>
        <p>High-Quality Products</p>
    </div>
    <div class="stat-divider"></div>
    <div class="stat-item">
        <h3><?php the_field('stat_3_number'); ?></h3>
        <p>Happy Customers</p>
    </div>
</div>

    <div class="brands">
        <?php if(get_field('brand_logo_1')): ?><img src="<?php echo esc_url(get_field('brand_logo_1')); ?>" alt="Brand"><?php endif; ?>
        <?php if(get_field('brand_logo_2')): ?><img src="<?php echo esc_url(get_field('brand_logo_2')); ?>" alt="Brand"><?php endif; ?>
        <?php if(get_field('brand_logo_3')): ?><img src="<?php echo esc_url(get_field('brand_logo_3')); ?>" alt="Brand"><?php endif; ?>
    </div>

    <div class="products-section"id="new-arrivals">
        <h2>New Arrivals</h2>
        <div class="product-grid">
            <?php
            // This is the engine that fetches your 2 products
            $product_query = new WP_Query(array(
                'post_type' => 'post',
                'posts_per_page' => 10,
                'orderby' => 'date',
                'order' => 'DESC'
            ));

            if ($product_query->have_posts()) :
                while ($product_query->have_posts()) : $product_query->the_post(); 
            ?>
                <div class="product-card">
                    <?php if (has_post_thumbnail()) { the_post_thumbnail('medium'); } ?>
                    <div class="product-title"><?php the_title(); ?></div>
                    <div class="product-rating">⭐⭐⭐⭐ <?php the_field('star_rating'); ?>/5</div>
                    <div class="product-price">
                        <?php the_field('current_price'); ?>
                        <?php if(get_field('original_price')): ?>
                            <span class="original-price"><?php the_field('original_price'); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php 
                endwhile;
                wp_reset_postdata(); 
            endif; 
            
            ?>
        </div><div class="view-all-container">
        <a href="#" class="view-all-btn">View All</a>
    </div>
    </div>

</div>

<?php get_footer(); ?>