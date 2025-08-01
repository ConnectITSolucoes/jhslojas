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


        <?php while (have_posts()) : the_post(); ?>
            <article id="id-<?php the_ID(); ?>" <?php post_class('container'); ?>>

                <div class="topo-produto">

                    <div class="image col-md-5">
                        <?php
                        $img_id = get_post_thumbnail_id(get_the_ID());
                        if (!$img_id)
                            continue;
                        $img = wp_get_attachment_image_src($img_id, 'full');
                        $img = $img[0];
                        $img = get_timthumb_url($img, 'w=467&h=420&zc=2&a=c&cc=#eeeeee&ct=1');
                        ?>

                        <!--img src="<?php echo $img; ?>" alt="<?php echo get_the_title(); ?>"> -->


                        <div class="fotos-produto">
                            <div id="slider" class="">
                                <div class="owl-carousel">
                                    <div class="item">
                                        <img src="<?php echo $img; ?>" 
                                             alt="<?php echo get_the_title(); ?>" />

                                    </div>
                                    <?
                                    $attachments = get_posts(array(
                                        'post_type'       => 'attachment',
                                        'posts_per_page'  => -1,
                                        'post_parent'     => get_the_ID(),
                                        'order'           => "asc",
                                        'exclude'         => array($img_id)
                                    ));





                                    if ($attachments) {
                                        foreach ($attachments as $attachment) {
                                            $class = "post-attachment mime-".sanitize_title($attachment->post_mime_type);
                                            $img   = wp_get_attachment_image_src($attachment->ID, 'full');
                                            $url   = get_timthumb_url($img[0], 'w=467&h=467&zc=2&a=c&cc=#eeeeee&ct=1');

                                            if ($attachment->post_mime_type == "image/jpg" || $attachment->post_mime_type == "image/png" || $attachment->post_mime_type == "image/jpeg"):
                                                ?>
                                                <div class="item">
                                                    <img src="<?php echo $url; ?>" 
                                                         alt="<?php echo get_the_title($attachment->ID); ?>"
                                                         title="<?php echo get_the_title($attachment->ID); ?>" />

                                                </div>
                                                <?php
                                            endif;

                                        }
                                    }
                                    ?>
                                </div>
                            </div>
                            
                        </div>



                    </div>

                    <div class="informacoes col-md-6">
                        <header class="entry-title">
                            <?php $terms = wp_get_post_terms(get_the_ID(), 'categoria-produto', array('orderby' => 'ID', 'order' => 'ASC')) ?>
                            <small><?php echo @$terms[0]->name ?></small>
                            <h1><?php echo get_the_title(); ?></h1>
                        </header>

                        <div class="resumo">
                            <?php echo get_field('resumo', get_the_ID(), false) ?>
                        </div>

                        <?php $preco = get_field('preco', get_the_ID(), false);  ?>

                        <?php if ($preco) : ?>

                            <div class="valor">R$ <?php echo $preco; ?> </div>

                        <?php endif; ?>

                        <?php if (@$terms[0]->term_id != 3) : ?>
                        
                        
                            <div class="acoes">

                                <div class="add-item">
                                    <div class="contador">1</div>
                                    <div class="acionador">
                                        <div class="mais" title="Adicione produtos no Orçamento">+</div>
                                        <div class="menos" title="Remova produtos no Orçamento">-</div>
                                    </div>
                                </div>

                                <a href="<?php echo get_permalink(51) . "?addID=" . get_the_ID(); ?>" class="adicionar">Adicionar ao Orçamento</a>

                            </div>

                        <?php endif; ?>

                        <!--div class="categorias">
                            <b>Categorias: </b>
                            <?php
                                $i = 0;
                                foreach ($terms as $term) {

                                    $i++;

                                    if ($i == 1)
                                        continue;

                                    echo '<i>'. $term->name .'</i>';

                                    if ($i < count($terms))
                                        echo ", ";

                                }
                            ?>
                        </div-->
                    </div>

                </div>
                <br>
                <div class="caracteristicas">
                    <header class="title-section">
                        <div class="bar col-md-3"></div>
                        <div class="title">
                            <h1>Características do Produto</h1>
                        </div>
                        <div class="bar col-md-3"></div>
                    </header>

                    <?php the_content(); ?>


                </div>

                <div class="produtos-relacionados">
                    <header class="title-section">
                        <div class="bar col-md-3"></div>
                        <div class="title">
                            <h1>Produtos Relacionados</h1>
                        </div>
                        <div class="bar col-md-3"></div>
                    </header>

                    <?php
                        $termsArray = array();
                        foreach ($terms as $term) {
                            $termsArray[] = $term->slug;
                        }

                    ?>

                    <?php echo do_shortcode('[produtos_relacionados cats="'.implode(',', $termsArray).'" notin="'.get_the_ID().'" ] ') ?>
                </div>

            </article>
        <?php endwhile; ?>
    </section>

<?php get_footer(); ?>