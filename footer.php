<?php
/**
 * Kanat Footer Template
 * 
 * @package kanat
 */

?>

        <!-- Footer -->
        <footer class="site-footer">
            <div class="footer-top">
                <div class="contact-section">
                    <button class="contact-btn">
                        <span><?php esc_html_e( 'צור קשר איתנו', 'kanat' ); ?></span>
                        <svg width="7" height="11" viewBox="0 0 7 11" stroke="white" stroke-width="2" fill="none">
                            <path d="M1 1L5.5 5.5L1 10" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <div class="contact-info">
                        <p><?php esc_html_e( 'כתובת: רחוב מנחם בגין 74, ת.ד 51231', 'kanat' ); ?><br><?php esc_html_e( 'תל-אביב 151676', 'kanat' ); ?></p>
                        <p><?php esc_html_e( 'טלפון: 03-6270200', 'kanat' ); ?><br><?php esc_html_e( 'פקס: 03-6270206', 'kanat' ); ?><br><?php esc_html_e( 'דוא"ל: kanat@kanat.co.il', 'kanat' ); ?></p>
                    </div>
                    <h3><?php esc_html_e( '!אנחנו כאן בשבילכם ונוסעים לעולם', 'kanat' ); ?></h3>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="footer-logo">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/footer-logo.png" alt="Footer Logo">
                </div>
                <div class="footer-links">
                    <span><?php esc_html_e( 'תנאת ושימוש', 'kanat' ); ?></span>
                    <span><?php esc_html_e( 'הצהרת פרטיות', 'kanat' ); ?></span>
                </div>
                <div class="footer-copyright">
                    <span><?php esc_html_e( 'כל הזכויות שמורות לקנק 2021©', 'kanat' ); ?></span>
                    <span><?php esc_html_e( 'מפת אתר', 'kanat' ); ?></span>
                </div>
                <div class="footer-brand">dooble</div>
            </div>
        </footer>
    </div>

    <?php wp_footer(); ?>
</body>
</html>
