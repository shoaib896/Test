<?php
/**
 * Helper template tags for Bahaar Child Theme.
 */

if ( ! function_exists( 'bahaar_render_svg_icon' ) ) {
    function bahaar_render_svg_icon( $icon ) {
        $icons = [
            'arrow-right' => '<svg viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.75 10h12.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><path d="M10 4.375 16.25 10 10 15.625" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>',
            'sparkle'     => '<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 3.5V5.4M12 18.6v1.9M5.4 12H3.5M20.5 12h-1.9M17.37 6.63l-1.34 1.34M7.97 16.03l-1.34 1.34M6.63 6.63l1.34 1.34M16.03 16.03l1.34 1.34" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="12" r="3.5" stroke="currentColor" stroke-width="1.4"/></svg>',
            'quote'       => '<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10 7H6.6a1.6 1.6 0 0 0-1.6 1.6v2.8A1.6 1.6 0 0 0 6.6 13H8a4 4 0 0 1-4 4" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/><path d="M20 7h-3.4a1.6 1.6 0 0 0-1.6 1.6v2.8a1.6 1.6 0 0 0 1.6 1.6h1.4a4 4 0 0 1-4 4" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        ];

        return $icons[ $icon ] ?? '';
    }
}

if ( ! function_exists( 'bahaar_render_posts' ) ) {
    function bahaar_render_posts( $query_args = [] ) {
        $default_args = [
            'posts_per_page'      => 3,
            'ignore_sticky_posts' => true,
            'post_status'         => 'publish',
        ];

        $posts_query = new WP_Query( wp_parse_args( $query_args, $default_args ) );

        if ( ! $posts_query->have_posts() ) {
            echo '<p class="bahaar-empty">' . esc_html__( 'No journal entries found. Keep sharing your scent stories.', 'bahaar-child' ) . '</p>';
            wp_reset_postdata();
            return;
        }

        echo '<div class="journal-grid">';

        while ( $posts_query->have_posts() ) {
            $posts_query->the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class( 'journal-card' ); ?>>
                <?php if ( has_post_thumbnail() ) : ?>
                    <a href="<?php the_permalink(); ?>" class="journal-thumbnail">
                        <?php the_post_thumbnail( 'large' ); ?>
                    </a>
                <?php endif; ?>

                <div class="journal-content">
                    <span class="meta"><?php echo esc_html( get_the_date() ); ?></span>
                    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                    <p><?php echo wp_kses_post( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
                    <a class="bahaar-btn" href="<?php the_permalink(); ?>">
                        <?php esc_html_e( 'Read Story', 'bahaar-child' ); ?>
                        <?php echo bahaar_render_svg_icon( 'arrow-right' ); ?>
                    </a>
                </div>
            </article>
            <?php
        }

        echo '</div>';

        wp_reset_postdata();
    }
}
