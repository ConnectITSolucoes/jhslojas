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

        <iframe src="https://www.google.com/maps/d/embed?mid=1yv7Nbf6B4KXXgBJHEHB3ppnoogs" width="100%" height="480"></iframe>


        <div class="container">
            <?php while (have_posts()) : the_post(); ?>
                <article id="id-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <header class="title-section">
                        <div class="bar col-md-3"></div>
                        <div class="title">
                            <h1>Entre em contato conosco</h1>
                        </div>
                        <div class="bar col-md-3"></div>
                    </header>

                    <div class="entry-content">

                        <div class="col-md-9">
                            <?php echo do_shortcode('[contact-form-7 id="37" title="Formulário de contato 1"]'); ?>
                        </div>

                        <div class="col-md-3 side-contato">
                            <div class="dados-contato">
                                <div class="dado">
                                    <div class="titulo">Endereço - Matriz</div>
                                    <p>
                                        JHS Lojas<br>
                                        Rua Cel. Feddersen nº 1920, Centro<br>
                                        Taió - SC<br>
                                        Cep: 89190-000
                                    </p>
                                </div>

                                <div class="dado">
                                    <div class="titulo">Telefone - Matriz</div>
                                    <p>
                                        <a href="tel:+554735620531">
                                            <img class="alignnone size-medium wp-image-112" style="position: relative; top: 4px;" src="<?php echo wp_get_attachment_image_src(112)[0] ?>" alt="" width="20" /> (47) 3562-0531</a><br>
                                        <a href="tel:+554735622091">
                                            <img class="alignnone size-medium wp-image-112" style="position: relative; top: 4px;" src="<?php echo wp_get_attachment_image_src(112)[0] ?>" alt="" width="20" /> (47) 3562-2091</a><br>
                                        <a href="tel:+5547999802983">
                                            <img class="alignnone size-medium wp-image-109" style="position: relative; top: 4px;" src="<?php echo wp_get_attachment_image_src(109)[0] ?>" alt="" width="20" /> (47) 99980-2983
                                            
                                        </a>
                                    </p>
                                </div>

                               <!--  <div class="dado">
                                    <div class="titulo">E-mal - Matriz</div>
                                    <p>
                                        <a href="mailto:atendimento@jhslojas.com.br">atendimento@jhslojas.com.br</a>
                                    </p>
                                </div> -->
                            </div>

                            <a href="<?php echo get_permalink(54) ?>" class="trabalhe-conosco">Trabalhe Conosco</a>
                        </div>




                    </div>
                </article>
            <?php endwhile; ?>
        </div>

    </section>

<?php get_footer(); ?>