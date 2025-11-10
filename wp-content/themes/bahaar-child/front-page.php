<?php
/**
 * Front page template for Bahaar Child Theme
 */

get_header();
?>
<header class="header-lux">
    <div class="container header-inner">
        <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
            <?php if ( has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
            <?php endif; ?>
            <span><?php bloginfo( 'name' ); ?></span>
        </a>
        <?php
        wp_nav_menu( [
            'theme_location' => 'primary',
            'container'      => 'nav',
            'menu_class'     => 'primary-menu',
        ] );
        ?>
        <a class="header-cta" href="#journal">
            <?php esc_html_e( 'Book a scent session', 'bahaar-child' ); ?>
            <?php echo bahaar_render_svg_icon( 'sparkle' ); ?>
        </a>
    </div>
</header>

<main id="primary" class="site-main">
    <section class="hero-section">
        <div class="container hero-grid">
            <div class="hero-content">
                <span class="section-subtitle"><?php esc_html_e( 'New Arrival', 'bahaar-child' ); ?></span>
                <h1><?php esc_html_e( 'Gilded Reverie Eau de Parfum', 'bahaar-child' ); ?></h1>
                <p><?php esc_html_e( 'Indulge in an opulent blend of saffron, amber, and white florals. Crafted by master perfumers for those who adore the art of slow luxury.', 'bahaar-child' ); ?></p>
                <div class="hero-actions">
                    <a class="bahaar-btn" href="#collections">
                        <?php esc_html_e( 'Discover Collection', 'bahaar-child' ); ?>
                        <?php echo bahaar_render_svg_icon( 'arrow-right' ); ?>
                    </a>
                    <a class="header-cta" href="#story"><?php esc_html_e( 'Shop Signature Oils', 'bahaar-child' ); ?></a>
                </div>
                <ul class="highlight-strip">
                    <li><?php esc_html_e( 'Hand-poured in small batches with ethically sourced oils.', 'bahaar-child' ); ?></li>
                    <li><?php esc_html_e( 'Complimentary personal engraving with every bottle.', 'bahaar-child' ); ?></li>
                    <li><?php esc_html_e( 'Free international delivery on orders over $150.', 'bahaar-child' ); ?></li>
                </ul>
                <div class="hero-meta">
                    <div class="hero-meta-item">
                        <span><?php esc_html_e( 'Sillage', 'bahaar-child' ); ?></span>
                        <strong><?php esc_html_e( '12 hrs', 'bahaar-child' ); ?></strong>
                    </div>
                    <div class="hero-meta-item">
                        <span><?php esc_html_e( 'Notes', 'bahaar-child' ); ?></span>
                        <strong><?php esc_html_e( 'Saffron · Amber · Musk', 'bahaar-child' ); ?></strong>
                    </div>
                    <div class="hero-meta-item">
                        <span><?php esc_html_e( 'Launch', 'bahaar-child' ); ?></span>
                        <strong><?php esc_html_e( 'Autumn 2024', 'bahaar-child' ); ?></strong>
                    </div>
                </div>
            </div>
            <div class="hero-bottle">
                <img src="https://images.unsplash.com/photo-1563170351-be82bc888aa4?auto=format&fit=crop&w=700&q=80" alt="Luxury perfume bottle" />
                <h4><?php esc_html_e( 'Limited Reserve', 'bahaar-child' ); ?></h4>
                <p><?php esc_html_e( 'No. 08 of 300 bottles worldwide', 'bahaar-child' ); ?></p>
                <span class="price"><?php esc_html_e( '$280', 'bahaar-child' ); ?></span>
            </div>
        </div>
    </section>

    <section class="bahaar-section signature-section" id="signature">
        <div class="container signature-grid">
            <div class="signature-card">
                <span class="section-subtitle"><?php esc_html_e( 'Signature oils', 'bahaar-child' ); ?></span>
                <h2 class="section-title"><?php esc_html_e( 'Crafted to linger like a treasured memory.', 'bahaar-child' ); ?></h2>
                <p><?php esc_html_e( 'Each Bahaar concentrate is aged for 120 days to create a silken dry-down that embraces your skin. We work with artisanal distillers across the Middle East and the French Riviera, bottling only the rarest attars and absolutes.', 'bahaar-child' ); ?></p>
                <p><?php esc_html_e( 'Let our scent stylists compose an olfactory wardrobe that speaks your name in gold.', 'bahaar-child' ); ?></p>
                <a class="bahaar-btn" href="#story">
                    <?php esc_html_e( 'Explore the atelier', 'bahaar-child' ); ?>
                    <?php echo bahaar_render_svg_icon( 'arrow-right' ); ?>
                </a>
            </div>
            <div class="signature-notes">
                <div class="signature-note">
                    <h3><?php esc_html_e( 'The Aura Ritual', 'bahaar-child' ); ?></h3>
                    <p><?php esc_html_e( 'Layer gilded hair mists with velvet body elixirs for a mesmerising halo.', 'bahaar-child' ); ?></p>
                </div>
                <div class="signature-note">
                    <h3><?php esc_html_e( 'Rare Ingredients', 'bahaar-child' ); ?></h3>
                    <p><?php esc_html_e( 'Taif rose, Mysore sandalwood and Madagascan vanilla aged in amber resin.', 'bahaar-child' ); ?></p>
                </div>
                <div class="signature-note">
                    <h3><?php esc_html_e( 'Bespoke Gifting', 'bahaar-child' ); ?></h3>
                    <p><?php esc_html_e( 'Hand-calligraphed notes and custom engraved flacons for every keepsake.', 'bahaar-child' ); ?></p>
                </div>
            </div>
        </div>
    </section>

    <section class="bahaar-section collection-section" id="collections">
        <div class="container">
            <span class="section-subtitle"><?php esc_html_e( 'Curated collections', 'bahaar-child' ); ?></span>
            <h2 class="section-title"><?php esc_html_e( 'Bestsellers loved by fragrance connoisseurs.', 'bahaar-child' ); ?></h2>
            <div class="collection-grid">
                <?php
                $collections = [
                    [
                        'title'       => __( 'Majestic Oud Extrait', 'bahaar-child' ),
                        'description' => __( 'A magnetic fusion of smoky oud, black rose and molten amber with a golden shimmer.', 'bahaar-child' ),
                        'image'       => 'https://images.unsplash.com/photo-1556228578-8c89e6adf883?auto=format&fit=crop&w=800&q=80',
                        'badge'       => __( 'Iconic', 'bahaar-child' ),
                    ],
                    [
                        'title'       => __( 'Citrine Blossom', 'bahaar-child' ),
                        'description' => __( 'White jasmine petals floating on neroli nectar with crystalline citrus zest.', 'bahaar-child' ),
                        'image'       => 'https://images.unsplash.com/photo-1487412912498-0447578fcca8?auto=format&fit=crop&w=800&q=80',
                        'badge'       => __( 'Limited', 'bahaar-child' ),
                    ],
                    [
                        'title'       => __( 'Nocturne Velvet', 'bahaar-child' ),
                        'description' => __( 'Dark plum, black pepper and cashmere woods for evenings draped in silk.', 'bahaar-child' ),
                        'image'       => 'https://images.unsplash.com/photo-1503342452485-86b7f54527dd?auto=format&fit=crop&w=800&q=80',
                        'badge'       => __( 'Editor’s Pick', 'bahaar-child' ),
                    ],
                    [
                        'title'       => __( 'Azure Mirage', 'bahaar-child' ),
                        'description' => __( 'Salt-kissed breeze, aquatic florals and luminous coconut musk.', 'bahaar-child' ),
                        'image'       => 'https://images.unsplash.com/photo-1523362628745-0c100150b504?auto=format&fit=crop&w=800&q=80',
                        'badge'       => __( 'New', 'bahaar-child' ),
                    ],
                ];

                foreach ( $collections as $collection ) :
                    ?>
                    <article class="collection-card">
                        <span class="badge"><?php echo esc_html( $collection['badge'] ); ?></span>
                        <img src="<?php echo esc_url( $collection['image'] ); ?>" alt="<?php echo esc_attr( $collection['title'] ); ?>" />
                        <div class="collection-content">
                            <h3><?php echo esc_html( $collection['title'] ); ?></h3>
                            <p><?php echo esc_html( $collection['description'] ); ?></p>
                        </div>
                    </article>
                    <?php
                endforeach;
                ?>
            </div>
        </div>
    </section>

    <section class="bahaar-section story-section" id="story">
        <div class="container story-wrapper">
            <div class="story-image">
                <img src="https://images.unsplash.com/photo-1515377905703-c4788e51af15?auto=format&fit=crop&w=1000&q=80" alt="Perfume atelier" />
            </div>
            <div class="story-content">
                <span class="section-subtitle"><?php esc_html_e( 'Our story', 'bahaar-child' ); ?></span>
                <h2 class="section-title"><?php esc_html_e( 'Born from the whispers of desert evenings and Parisian salons.', 'bahaar-child' ); ?></h2>
                <p><?php esc_html_e( 'Bahaar Scent Atelier was imagined when founder Alina Rahman blended heritage Arabian attars with French haute perfumery. Today, our maisons in Dubai, Doha and Mumbai host intimate scent ceremonies for collectors across the world.', 'bahaar-child' ); ?></p>
                <p><?php esc_html_e( 'From crystal decanters to silk-wrapped oils, every detail is curated to transform your rituals into luminous experiences.', 'bahaar-child' ); ?></p>
                <div class="story-counters">
                    <div class="story-counter">
                        <strong><?php esc_html_e( '28+', 'bahaar-child' ); ?></strong>
                        <span><?php esc_html_e( 'Artisanal distillers', 'bahaar-child' ); ?></span>
                    </div>
                    <div class="story-counter">
                        <strong><?php esc_html_e( '18', 'bahaar-child' ); ?></strong>
                        <span><?php esc_html_e( 'Signature accords', 'bahaar-child' ); ?></span>
                    </div>
                    <div class="story-counter">
                        <strong><?php esc_html_e( '12K', 'bahaar-child' ); ?></strong>
                        <span><?php esc_html_e( 'Devotees worldwide', 'bahaar-child' ); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bahaar-section testimonials-section" id="testimonials">
        <div class="container">
            <span class="section-subtitle"><?php esc_html_e( 'Testimonials', 'bahaar-child' ); ?></span>
            <h2 class="section-title"><?php esc_html_e( 'Stories from the Bahaar inner circle.', 'bahaar-child' ); ?></h2>
            <div class="testimonials-grid">
                <?php
                $testimonials = [
                    [
                        'quote'  => __( 'This is the only fragrance house that truly understands the nuances of oud. Every drop feels couture.', 'bahaar-child' ),
                        'author' => __( 'Sahar M.', 'bahaar-child' ),
                        'title'  => __( 'Fine Fragrance Collector', 'bahaar-child' ),
                    ],
                    [
                        'quote'  => __( 'Their atelier experience is unlike anything else. The team composed a scent wardrobe that mirrors my travels.', 'bahaar-child' ),
                        'author' => __( 'Lina P.', 'bahaar-child' ),
                        'title'  => __( 'Luxury Editor', 'bahaar-child' ),
                    ],
                    [
                        'quote'  => __( 'Gifting Bahaar oils has become my signature. The calligraphy, the textures, the fragrances — perfection.', 'bahaar-child' ),
                        'author' => __( 'Arjun S.', 'bahaar-child' ),
                        'title'  => __( 'Art Patron', 'bahaar-child' ),
                    ],
                ];

                foreach ( $testimonials as $testimonial ) :
                    ?>
                    <div class="testimonial-card">
                        <div class="icon">
                            <?php echo bahaar_render_svg_icon( 'quote' ); ?>
                        </div>
                        <p><?php echo esc_html( $testimonial['quote'] ); ?></p>
                        <div class="author">
                            <strong><?php echo esc_html( $testimonial['author'] ); ?></strong>
                            <span><?php echo esc_html( $testimonial['title'] ); ?></span>
                        </div>
                    </div>
                    <?php
                endforeach;
                ?>
            </div>
        </div>
    </section>

    <section class="bahaar-section journal-section" id="journal">
        <div class="container">
            <span class="section-subtitle"><?php esc_html_e( 'Journal', 'bahaar-child' ); ?></span>
            <h2 class="section-title"><?php esc_html_e( 'Letters from our perfumers.', 'bahaar-child' ); ?></h2>
            <?php bahaar_render_posts(); ?>
        </div>
    </section>

    <section class="bahaar-section newsletter-section" id="newsletter">
        <div class="container">
            <div class="newsletter-card">
                <span class="section-subtitle"><?php esc_html_e( 'Bahaar Society', 'bahaar-child' ); ?></span>
                <h2 class="section-title"><?php esc_html_e( 'Receive private previews and atelier invitations.', 'bahaar-child' ); ?></h2>
                <p><?php esc_html_e( 'Join our inner circle to discover pre-release elixirs, fragrance layering rituals and limited edition ateliers.', 'bahaar-child' ); ?></p>
                <form class="newsletter-form">
                    <label class="screen-reader-text" for="newsletter-email"><?php esc_html_e( 'Email', 'bahaar-child' ); ?></label>
                    <input id="newsletter-email" type="email" placeholder="<?php esc_attr_e( 'Enter your email address', 'bahaar-child' ); ?>" required />
                    <button class="bahaar-btn" type="submit">
                        <?php esc_html_e( 'Join the society', 'bahaar-child' ); ?>
                        <?php echo bahaar_render_svg_icon( 'arrow-right' ); ?>
                    </button>
                </form>
            </div>
        </div>
    </section>
</main>

<footer class="footer-section">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <?php if ( has_custom_logo() ) : ?>
                    <?php the_custom_logo(); ?>
                <?php endif; ?>
                <span><?php bloginfo( 'name' ); ?></span>
            </a>
            <p><?php esc_html_e( 'Luxurious oils and parfums inspired by golden bazaars, moonlit dunes and Parisian soirées.', 'bahaar-child' ); ?></p>
        </div>
        <div class="footer-nav">
            <?php
            wp_nav_menu( [
                'theme_location' => 'secondary',
                'menu_class'     => 'footer-menu',
                'container'      => 'nav',
            ] );
            ?>
        </div>
        <div class="footer-widget">
            <?php if ( is_active_sidebar( 'footer-fragrance' ) ) : ?>
                <?php dynamic_sidebar( 'footer-fragrance' ); ?>
            <?php endif; ?>
        </div>
    </div>
    <div class="container footer-bottom">
        <p>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>.</p>
        <p><?php esc_html_e( 'Crafted with devotion to the poetry of scent.', 'bahaar-child' ); ?></p>
    </div>
</footer>
<?php
get_footer();
