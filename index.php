<?php
/**
 * Kanat Homepage Template
 * 
 * @package kanat
 */

get_header();
?>

<!-- Main Banner Section -->
<section class="main-banner">
    <div class="banner-bg" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/main-banner.svg');"></div>
    <div class="banner-overlay"></div>
    <div class="banner-content">
        <div class="cta-button">
            <span><?php esc_html_e( 'לפרטים נוספים', 'kanat' ); ?></span>
            <svg width="8" height="13" viewBox="0 0 8 13" fill="none" stroke="white" stroke-width="2">
                <path d="M1 1L6.5 6.5L1 12" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <h1 class="banner-title"><?php esc_html_e( 'קנק - טבע קן', 'kanat' ); ?><br><?php esc_html_e( 'להתחבר לטבע', 'kanat' ); ?></h1>
        <h2 class="banner-subtitle"><?php esc_html_e( 'להתחבר לטבע', 'kanat' ); ?></h2>
        <p class="banner-description"><?php esc_html_e( 'קן טבע עם הקן שלך קסעה לע נגה', 'kanat' ); ?></p>
    </div>
</section>

<!-- Services Section -->
<section class="services-section">
    <h2 class="section-title"><?php esc_html_e( 'עץ חוטב מחוצה', 'kanat' ); ?></h2>
    
    <div class="services-container">
        <!-- Service 1 -->
        <div class="service-item">
            <div class="service-number">01</div>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/image-113.png" alt="Service 1" class="service-image">
            <div class="service-info">
                <h3><?php esc_html_e( 'חמוצה יפנע', 'kanat' ); ?></h3>
                <svg width="9" height="14" viewBox="0 0 9 14" fill="none" stroke="#452A7A" stroke-width="2">
                    <path d="M1 1L8.5 7L1 13" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
        </div>

        <!-- Service 2 -->
        <div class="service-item">
            <div class="service-number">02</div>
            <svg class="service-image" viewBox="0 0 214 225" xmlns="http://www.w3.org/2000/svg">
                <image href="<?php echo get_template_directory_uri(); ?>/assets/images/gallery-image-1.svg" width="214" height="225"/>
            </svg>
            <div class="service-info">
                <h3><?php esc_html_e( 'יחה יפנע', 'kanat' ); ?></h3>
                <svg width="9" height="14" viewBox="0 0 9 14" fill="none" stroke="#452A7A" stroke-width="2">
                    <path d="M1 1L8.5 7L1 13" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
        </div>

        <!-- Service 3 -->
        <div class="service-item">
            <div class="service-number">03</div>
            <svg class="service-image" viewBox="0 0 214 225" xmlns="http://www.w3.org/2000/svg">
                <image href="<?php echo get_template_directory_uri(); ?>/assets/images/gallery-image-2.svg" width="214" height="225"/>
            </svg>
            <div class="service-info">
                <h3><?php esc_html_e( 'םייללכ םיפנע', 'kanat' ); ?></h3>
                <svg width="9" height="14" viewBox="0 0 9 14" fill="none" stroke="#452A7A" stroke-width="2">
                    <path d="M1 1L8.5 7L1 13" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
        </div>
    </div>
</section>

<!-- Gallery/About Section -->
<section class="about-section">
    <div class="gallery-cta">
        <span><?php esc_html_e( 'הירלגב הייפצל', 'kanat' ); ?></span>
        <svg width="8" height="13" viewBox="0 0 8 13" fill="none" stroke="white" stroke-width="2">
            <path d="M1 1L6.5 6.5L1 12" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>
    
    <div class="gallery-images">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gallery-image-1.svg" alt="Gallery 1" class="gallery-img">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gallery-image-2.svg" alt="Gallery 2" class="gallery-img">
    </div>
    
    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gallery-image-3.png" alt="Gallery 3" class="gallery-featured">
    
    <div class="gallery-content">
        <h2><?php esc_html_e( 'תיאלקחה היירלגה', 'kanat' ); ?></h2>
        <p><?php esc_html_e( 'תפשוח טנק לש "תיאלקחה הירלגה" תורחת לש הלודגה התמורת תא בחרה רוביצל תאו הנידמה לש החותיפל תואלקחה עבטה ,תואלקחה לש ביהרמה םייפוי .לארשיב ףונהו', 'kanat' ); ?></p>
    </div>
</section>

<!-- News Section -->
<section class="news-section">
    <h2 class="section-title"><?php esc_html_e( '?טנקב שדח המ', 'kanat' ); ?></h2>
    
    <div class="news-grid">
        <?php
        $news_posts = new WP_Query( array(
            'posts_per_page' => 3,
            'post_type'      => 'post',
            'orderby'        => 'date',
            'order'          => 'DESC',
        ) );

        if ( $news_posts->have_posts() ) :
            $counter = 0;
            while ( $news_posts->have_posts() ) :
                $news_posts->the_post();
                $counter++;
                $featured_class = ( 1 === $counter ) ? 'featured' : '';
                ?>
                <div class="news-card <?php echo esc_attr( $featured_class ); ?>">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="news-image">
                            <?php the_post_thumbnail( 'large', array( 'class' => 'news-thumbnail' ) ); ?>
                            <div class="news-overlay"></div>
                        </div>
                    <?php endif; ?>
                    <div class="news-text">
                        <h3><?php the_title(); ?></h3>
                        <p><?php echo wp_trim_words( get_the_excerpt(), 20 ); ?></p>
                        <div class="news-meta">
                            <span class="author"><?php esc_html_e( 'דוע ארק', 'kanat' ); ?></span>
                            <span class="date"><?php echo esc_html( get_the_date( 'd.m.y' ) ); ?></span>
                        </div>
                    </div>
                </div>
                <?php
            endwhile;
            wp_reset_postdata();
        else :
            echo '<p>' . esc_html__( 'אין חדשות זמינות כרגע', 'kanat' ) . '</p>';
        endif;
        ?>
    </div>

    <div class="news-cta">
        <button class="cta-button purple">
            <span><?php esc_html_e( 'תושדחה לכל', 'kanat' ); ?></span>
            <svg width="8" height="13" viewBox="0 0 8 13" fill="none" stroke="white" stroke-width="2">
                <path d="M1 1L6.5 6.5L1 12" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
    </div>
</section>

<!-- Services Menu -->
<section class="services-menu">
    <h3><?php esc_html_e( 'םיריהמ םיתוריש', 'kanat' ); ?></h3>
    <div class="services-menu-items">
        <div class="menu-item">
            <svg width="35" height="40" viewBox="0 0 35 40" xmlns="http://www.w3.org/2000/svg">
                <circle cx="20" cy="20" r="15" fill="none" stroke="#452A7A" stroke-width="2"/>
            </svg>
            <span><?php esc_html_e( 'ןוכדע םיישיא םיטרפ', 'kanat' ); ?></span>
        </div>
        <div class="menu-item">
            <svg width="35" height="40" viewBox="0 0 35 40" xmlns="http://www.w3.org/2000/svg">
                <path d="M10 20 L25 20 M17.5 12.5 L17.5 27.5" stroke="#452A7A" stroke-width="2" fill="none"/>
            </svg>
            <span><?php esc_html_e( 'השקב תשגה קזנ תעדוהל', 'kanat' ); ?></span>
        </div>
        <div class="menu-item">
            <svg width="35" height="40" viewBox="0 0 35 40" xmlns="http://www.w3.org/2000/svg">
                <circle cx="20" cy="20" r="12" fill="none" stroke="#452A7A" stroke-width="2"/>
                <circle cx="20" cy="20" r="8" fill="none" stroke="#452A7A" stroke-width="2"/>
            </svg>
            <span><?php esc_html_e( 'רוריב העיבת סוטטס', 'kanat' ); ?></span>
        </div>
        <div class="menu-item">
            <svg width="35" height="40" viewBox="0 0 35 40" xmlns="http://www.w3.org/2000/svg">
                <path d="M10 10 L10 30 M25 10 L25 30 M10 15 L25 15 M10 20 L25 20 M10 25 L25 25" stroke="#452A7A" stroke-width="1.5" fill="none"/>
            </svg>
            <span><?php esc_html_e( 'ילש תוסילופה', 'kanat' ); ?></span>
        </div>
    </div>
</section>

<?php get_footer(); ?>
