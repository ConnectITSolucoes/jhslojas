<?php get_header(); ?>

    <section role="main">
        <div class="migalha">
            <div class="container">
                <div class="titulo">
                    Todos os Produtos
                </div>
                <?php custom_breadcrumbs(); ?>
            </div>
        </div>

        <br>
        <br>
        <br>
        <br>

        <?php

            $tax_query['tax_query'] = array();

            if(isset($_GET['cat']))
                $tax_query['tax_query'] = array(
                    array(
                        'taxonomy' => 'categoria-produto',
                        'field' => 'slug',
                        'terms' => $_GET['cat']
                    )
                );

            $q = (isset($_GET['q'])) ? filter_input(INPUT_GET, 'q', FILTER_SANITIZE_STRING) : '';

            $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
            $posts_per_page = 9 ;
            $order = (isset($_GET['order'])) ? filter_var($_GET['order'], FILTER_SANITIZE_STRING) : 'ASC';
            
            $args = array(
                'post_type'      => 'produto',
                'order'          => $order,
                'orderby'        => 'post_title',
                'title_filter'   => $q,
                'posts_per_page' => $posts_per_page,
                'paged'          => $paged,
                'tax_query'      => $tax_query['tax_query']
            );

            $produtos = new WP_Query($args);
            // echo "<pre>";
            // var_dump($produtos);
            // echo "</pre>";
            // die;

        ?>

        <div class="container">
            <article id="lista-produtos" <?php post_class('col-md-9'); ?>>
            <div class="filtro clear">
                <div class="left">
                    Mostrando
                    <?php echo ($paged != 1) ? $paged * $posts_per_page - $posts_per_page + 1 : $paged   ?> -
                    <?php echo (($atual = $paged * $posts_per_page) > $produtos->found_posts || ($atual == -1)) ? $produtos->found_posts : $atual ?> de
                    <?php echo (int) $produtos->found_posts ?> resultado<?php echo ($produtos->found_posts > 1) ? 's' : '' ?>
                </div>
                <div class="right">
                    <select name="order" id="order">
                        <option value="asc"  <?php echo (@$_GET['order'] == 'asc') ? 'selected' : '' ?> >Nome A-Z</option>
                        <option value="desc" <?php echo (@$_GET['order'] == 'desc') ? 'selected' : '' ?>>Nome Z-A</option>
                    </select>
                </div>
            </div>

            <br><br>

            <?php
                if ($q && !$produtos->get_posts()) {
                    echo '<h2>Nenhum produto encontrado.</h2>';
                    echo '<small><a href="'.get_permalink(7).'">Remover Filtro</a></a></small><br><br>';
                }elseif ($q && $produtos) {
                    echo '<h2 class="clear">Exibindo produtos com base na pesquisa: "' . $q . '"</h2>';
                    echo '<small><a href="'.get_permalink(7).'">Remover Filtro</a></a></small><br><br>';
                }
            ?>

            <div class="produtos">
                <?php

                if ($produtos->found_posts == 0)
                    echo "<p>Nenhum produto encontrado</p><br><br>";

                    while ($produtos->have_posts()) : $produtos->the_post();
                        $img_id = get_post_thumbnail_id(get_the_ID());
                        if (!$img_id)
                            continue;
                        $img = wp_get_attachment_image_src($img_id, 'medium');
                        $img = $img[0];
                        $img = get_timthumb_url($img, 'w=250&h=250&zc=2');


                    ?>

                        <div class="produto no-padding">
                            <div class="image">
                                <img src="<?php echo $img; ?>" alt="<?php echo get_the_title(); ?>">
                                <div class="hover">
                                    <?php $terms = wp_get_post_terms(get_the_ID(), 'categoria-produto', array('orderby' => 'ID', 'order' => 'ASC')) ?>
                                    
                                    <?php if (@$terms[0]->term_id != 3) : ?>
                                        <div class="botao">
                                            <a href="<?php echo get_permalink(51) . "?addID=" . get_the_ID(); ?>">Adicionar ao Orçamento</a>
                                        </div>
                                    <?php endif; ?>

                                    <div class="botao">
                                        <a href="<?php echo get_permalink(get_the_ID()); ?>">Ver Produto</a>
                                    </div>
                                </div>
                            </div>
                            <div class="title">
                                <a href="<?php echo get_permalink() ?>"><?php echo get_the_title(); ?></a>
                            </div>


                        </div>

                <?php endwhile; ?>

            </div>

            <?php echo paginator($produtos, get_permalink(7), 3); ?>


            </article>

            <?php get_sidebar('produtos'); ?>
        </div>

    </section>

<?php get_footer(); ?>