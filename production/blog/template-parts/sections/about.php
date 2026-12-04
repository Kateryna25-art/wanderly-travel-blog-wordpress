<?php
defined( 'ABSPATH' ) || exit;

$link = blog_link( blog_front_field( 'about_link' ), 'Read More >', blog_page_url( 'about-us' ) );
?>
<section class="about">
    <div class="container">
        <div class="about__box">
            <div class="about__col">
                <p class="label"><?php echo esc_html( blog_front_field( 'about_label', 'About us' ) ); ?></p>
                <h2 class="about__title"><?php echo esc_html( blog_front_field( 'about_title', 'We are a community of travellers who share stories from the road' ) ); ?></h2>
                <p class="text about__text"><?php echo esc_html( blog_front_field( 'about_text', 'Wanderly is a travel and lifestyle blog about slow journeys, hidden corners of familiar cities and the small everyday rituals that make any place feel like home.' ) ); ?></p>
                <?php if ( $link['url'] ) : ?>
                    <a class="link-more about__link" href="<?php echo esc_url( $link['url'] ); ?>"<?php echo blog_link_target( $link ); ?>><?php echo esc_html( $link['title'] ); ?></a>
                <?php endif; ?>
            </div>

            <div class="about__col">
                <p class="label"><?php echo esc_html( blog_front_field( 'mission_label', 'Our mission' ) ); ?></p>
                <h3 class="about__subtitle"><?php echo esc_html( blog_front_field( 'mission_title', 'Helping curious people travel slower, deeper and more mindfully' ) ); ?></h3>
                <p class="text about__text"><?php echo esc_html( blog_front_field( 'mission_text', 'We share honest itineraries, local tips and real budgets so you can plan trips that feel personal and unhurried — whether it is a weekend escape or a whole year abroad.' ) ); ?></p>
            </div>
        </div>
    </div>
</section>
