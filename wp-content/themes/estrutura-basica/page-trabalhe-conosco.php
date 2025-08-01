<?php get_header(); ?>

    <section role="main">
        <div class="migalha">
            <div class="container">
                <div class="titulo">
                    <?php echo get_the_title(); ?>
                </div>
                <?php custom_breadcrumbs(); ?>
            </div>
        </div>

        <div class="container">
            <?php while (have_posts()) : the_post(); ?>
                <article id="id-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <header class="title-section">
                        <div class="bar col-md-3"></div>
                        <div class="title">
                            <h1>Trabalhe conosco</h1>
                        </div>
                        <div class="bar col-md-3"></div>
                    </header>

                    <div class="entry-content">

                        <div class="col-md-9">
                            <?php echo do_shortcode('[contact-form-7 id="55"]'); ?>
                        </div>

                    




                    </div>
                </article>
            <?php endwhile; ?>
        </div>

    </section>

<?php get_footer(); ?>