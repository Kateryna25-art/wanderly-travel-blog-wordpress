<?php
/**
 * Template Name: About Us
 */

defined( 'ABSPATH' ) || exit;

get_header();

$stats = array(
    array( '12+', 'Blogs Published' ),
    array( '18K+', 'Monthly readers' ),
    array( '30K+', 'Community members' ),
);
?>

<main class="main">
    <section class="about-intro">
        <div class="container">
            <div class="about-intro__head">
                <div class="about-intro__card">
                    <p class="label"><?php echo esc_html( blog_field( 'intro_label', 'About us' ) ); ?></p>
                    <h1 class="about-intro__title"><?php echo esc_html( blog_field( 'intro_title', 'We are a team of travellers who share stories from the road' ) ); ?></h1>
                </div>
                <p class="text about-intro__text"><?php echo esc_html( blog_field( 'intro_text', 'Wanderly is a travel and lifestyle blog for people who like to take their time. We write about slow journeys, local food, cosy places to stay and the habits that help us feel at home anywhere in the world.' ) ); ?></p>
            </div>

            <?php
            $intro_image  = blog_field( 'intro_image' );
            $intro_mobile = blog_field( 'intro_image_mobile' );
            $has_intro    = ! empty( $intro_image['ID'] );
            ?>
            <div class="about-intro__media<?php echo $has_intro ? '' : ' about-intro__media--no-image'; ?>">
                <?php if ( $has_intro ) : ?>
                    <picture>
                        <?php if ( ! empty( $intro_mobile['ID'] ) ) : ?>
                            <source media="(max-width: 991px)" srcset="<?php echo esc_url( wp_get_attachment_image_url( $intro_mobile['ID'], 'large' ) ); ?>">
                        <?php endif; ?>
                        <?php echo wp_get_attachment_image( $intro_image['ID'], 'full', false, array( 'class' => 'about-intro__img' ) ); ?>
                    </picture>
                <?php endif; ?>

                <div class="about-intro__stats">
                    <?php foreach ( $stats as $i => $stat ) : ?>
                        <div class="about-intro__stat">
                            <span class="about-intro__number"><?php echo esc_html( blog_field( 'stat_' . ( $i + 1 ) . '_number', $stat[0] ) ); ?></span>
                            <span class="about-intro__stat-label"><?php echo esc_html( blog_field( 'stat_' . ( $i + 1 ) . '_label', $stat[1] ) ); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="mission">
        <div class="container">
            <div class="mission__box">
                <div>
                    <p class="label"><?php echo esc_html( blog_field( 'mission_label', 'Our mission' ) ); ?></p>
                    <h2 class="mission__title"><?php echo esc_html( blog_field( 'mission_title', 'Helping curious people travel slower, deeper and more mindfully' ) ); ?></h2>
                    <p class="text mission__text"><?php echo esc_html( blog_field( 'mission_text', 'We share honest itineraries, local tips and real budgets so every reader can plan a trip that feels personal — and leave each place a little better than they found it.' ) ); ?></p>
                </div>
                <div>
                    <p class="label"><?php echo esc_html( blog_field( 'vision_label', 'Our vision' ) ); ?></p>
                    <h2 class="mission__title"><?php echo esc_html( blog_field( 'vision_title', 'A world that feels closer, kinder and easier to explore' ) ); ?></h2>
                    <p class="text mission__text"><?php echo esc_html( blog_field( 'vision_text', 'We want Wanderly to be the place you open before every trip and after every return: a community where travel stories turn into practical ideas, new friendships and a more balanced everyday life.' ) ); ?></p>
                </div>
            </div>
        </div>
    </section>

    <?php
    get_template_part( 'template-parts/components/media-text', null, array(
        'title'    => blog_field( 'team_title', 'Our team of travellers' ),
        'subtitle' => blog_field( 'team_subtitle', 'Writers, photographers and planners who spend more time on trains than at their desks.' ),
        'text'     => blog_field( 'team_text', 'Each of us has a favourite way to see the world: road trips along the coast, long hikes in the mountains or a week in one neighbourhood with a notebook and a good café nearby. Together we test every route, check every tip and write only about places we have actually visited.' ),
        'image'    => blog_field( 'team_image' ),
        'decor'    => 'square',
    ) );

    get_template_part( 'template-parts/components/media-text', null, array(
        'title'    => blog_field( 'story_title', 'Why we started this Blog' ),
        'subtitle' => blog_field( 'story_subtitle', 'It all started with a shared notebook of tips for friends planning their first big trip.' ),
        'text'     => blog_field( 'story_text', 'Messages with questions about routes, budgets and packing lists kept coming, so we decided to put all the answers in one place. Today Wanderly is a growing collection of guides and personal stories about travel and everyday life — written to help you plan less, notice more and enjoy the journey.' ),
        'image'    => blog_field( 'story_image' ),
        'decor'    => 'circle',
        'reverse'  => true,
    ) );

    get_template_part( 'template-parts/sections/authors', null, array( 'number' => 8 ) );
    get_template_part( 'template-parts/sections/join' );
    ?>
</main>

<?php get_footer(); ?>
