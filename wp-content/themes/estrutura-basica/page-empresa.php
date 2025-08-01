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
                            <h1>Sobre Nós</h1>
                        </div>
                        <div class="bar col-md-3"></div>
                    </header>

                    <div class="entry-content">
                        <div class="text-align-center">
                            <img src="<?php echo get_image_url('sobre-nos.png') ?>" alt="Primeira Loja">
                        </div>

                        <br><br>

                        <?php echo the_content(); ?>



                        <header class="title-section">
                            <div class="bar col-md-3"></div>
                            <div class="title">
                                    <h1>Eventos do Grupo JHS</h1>
                            </div>
                            <div class="bar col-md-3"></div>
                        </header>                            

                        <div class="fotos-empresa">


                            <?php
                                $attachments = get_posts(array(
                                    'post_type'       => 'attachment',
                                    'posts_per_page'  => -1,
                                    'post_parent'     => get_the_ID(),
                                    'order'           => "asc"
                                ));



                                if ($attachments) {
                                    foreach ($attachments as $attachment) {
                                        $class = "post-attachment mime-".sanitize_title($attachment->post_mime_type);
                                        $img   = wp_get_attachment_image_src($attachment->ID, 'full');
                                        $url   = get_timthumb_url($img[0], 'w=200&h=200&zc=2&a=c&cc=eeeeee&ct=1');

                                        if ($attachment->post_mime_type == "image/jpg" || $attachment->post_mime_type == "image/png" || $attachment->post_mime_type == "image/jpeg"):
                                            ?>
                                            <div class="item">
                                                <a href="<?php echo $img[0]; ?>" class="groupEmpresa" rel="groupEmpresa" title="<?php echo get_the_title($attachment->ID); ?>">
                                                    <img src="<?php echo $url; ?>" alt="<?php echo get_the_title($attachment->ID); ?>" title="<?php echo get_the_title($attachment->ID); ?>" />
                                                </a>
                                            </div>
                                            <?php
                                        endif;

                                    }
                                }
                            ?>                            
                        </div>


                        <div class="missoes">
                            <div class="col-md-3 missao col-sm-5">
                                <header class="title-section">
                                    <div class="bar col-md-2"></div>
                                    <div class="title">
                                        <h2>Nossa Missão</h2>
                                    </div>
                                    <div class="bar col-md-2"></div>
                                </header>

                                <div class="image">
                                    <img src="<?php echo get_image_url('nossa-missao.png') ?>" alt="Nossa Missão">
                                </div>
                                <br>
                                <p>
                                    Empresa referência na oferta para construção e decoração, sempre
                                    pensando nas inovações, com
                                    qualidade em seus melhores
                                    resultados.
                                </p>
                            </div>

                            <div class="col-md-3 missao col-sm-5">
                                <header class="title-section">
                                    <div class="bar col-md-2 col-sm-4"></div>
                                    <div class="title">
                                        <h2>Nossa Visão</h2>
                                    </div>
                                    <div class="bar col-md-2 col-sm-4"></div>
                                </header>

                                <div class="image">
                                    <img src="<?php echo get_image_url('nossa-visao.png') ?>" alt="Nossa Missão">
                                </div>
                                <br>
                                <p>
                                    A JHS tem a visão voltada ao
                                    desenvolvimento da região, nos setores urbano,
                                    industrial e rural, promovendo as atividades do
                                    comércio de material de construção, resultando em
                                    progresso e bem estar social.
                                </p>
                            </div>

                            <div class="col-md-3 missao col-sm-5">
                                <header class="title-section">
                                    <div class="bar col-md-2"></div>
                                    <div class="title">
                                        <h2>Nossos Valores</h2>
                                    </div>
                                    <div class="bar col-md-2"></div>
                                </header>

                                <div class="image">
                                    <img src="<?php echo get_image_url('nossos-valores.png') ?>" alt="Nossa Missão">
                                </div>
                                <br>
                                <p>
                                    A JHS tem como valores: Ética,
                                    Honestidade, Profissionalismo,
                                    Confiança, Respeito ao cliente,
                                    Atendimento, Inovação e Tradição.
                                </p>
                            </div>
                        </div>

                    </div>
                </article>
            <?php endwhile; ?>
        </div>

        

        <?php echo do_shortcode('[lojas]'); ?>
    </section>

<?php get_footer(); ?>