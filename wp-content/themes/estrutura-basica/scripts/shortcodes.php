<?php
/*function example_shortcode($atts, $content) {
	extract(shortcode_atts(
		array(
			'attr' => null,
		), $atts)
	);
}
add_shortcode('example', 'example_shortcode');*/

function produtos_relacionados_shortcode($atts) {
    extract(shortcode_atts(
            array(
                'cats' => null,
                'notin' => null
            ), $atts)
    );

    if ($atts['cats']) :

        $exclude_ids = array( $atts['notin'] );


        ob_start();


        $tax_query['tax_query'] = array(
            array(
                'taxonomy' => 'categoria-produto',
                'field' => 'slug',
                'terms' => explode(',', $atts['cats'])
            )
        );

        $args = array(
            'post_type'      => 'produto',
            'order'          => 'DESC',
            'orderby'        => 'rand',
            'posts_per_page' => '4',
            'tax_query'      => $tax_query,
            'post__not_in'   => $exclude_ids
        );

        $produtos = new WP_Query($args);

        // if ($_SERVER["REMOTE_ADDR"] == '186.209.29.135') {
        //   var_dump($produtos);
        // }


        if ($produtos->found_posts) :



        echo '<div class="produtos">';

        while ($produtos->have_posts()) : $produtos->the_post();
            $img_id = get_post_thumbnail_id(get_the_ID());
            if (!$img_id)
                continue;
            $img = wp_get_attachment_image_src($img_id, 'medium');
            $img = $img[0];
            $img = get_timthumb_url($img, 'w=250&h=250');
    ?>

            <div class="produto">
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

    <?php
            endwhile;
        endif;

        echo "</div>";

        echo ob_get_clean();

    else:
        echo "<p>Nenhum produto relacionado encontrado.</p>";
    endif;


}
add_shortcode('produtos_relacionados', 'produtos_relacionados_shortcode');

function lojas_shortcode() {

    ob_start();

    ?>

    <section>
        <div class="container">
            <header class="title-section">
                <div class="bar col-md-3"></div>
                <div class="title">
                    <h1>Lojas do Grupo</h1>
                </div>
                <div class="bar col-md-3"></div>
            </header>

            <div class="block-empresas">
                <?php
                $args = array(
                    'post_type' => 'empresa',
                    'orderby'   => 'menu_order',
                    'order'     => 'asc'
                );

                $empresas = new WP_Query($args);
                $empresas = $empresas->get_posts();
                $i = 0;

                foreach ($empresas as $empresa) :
                    $image = get_the_post_thumbnail_url($empresa->ID);
                    $imageID = get_post_thumbnail_id($empresa->ID);
                    $urlPrincipal = $image;
                    if ($image):
                        $i++;
                        $image = get_timthumb_url($image, 'w=180&h=180&zc=1');

                        ?>

                        <div class="empresa">
                            <a class="group<?php echo $i ?>" rel="<?php echo get_field('local', $empresa->ID, true)->post_name ?>" title="<?php echo $empresa->post_title ?>" rel="group<?php echo $i ?>" href="<?php echo $urlPrincipal ?>">
                                <img src="<?php echo $image ?>" alt="<?php echo $empresa->post_title ?>">
                            </a>
                            <div class="hidden">
                                <?
                                $attachments = get_posts(array(
                                    'post_type'       => 'attachment',
                                    'posts_per_page'  => -1,
                                    'post_parent'     => $empresa->ID,
                                    'orderby'   => 'menu_order'
                                ));

                                if ($attachments) {
                                    foreach ($attachments as $attachment) {
                                        $img   = wp_get_attachment_image_src($attachment->ID, 'full');

                                        if ($attachment->ID == $imageID)
                                            continue;

                                        ?>
                                        <a href="<?php echo $img[0] ?>" class="group<?php echo $i ?>" rel="group<?php echo $i ?>">
                                            <img src="<?php echo $img[0] ?>" alt="<?php echo $empresa->post_title ?>">
                                        </a>
                                        <?php

                                    }
                                }
                                ?>
                            </div>
                        </div>

                        <?php

                    endif;
                endforeach;
                ?>
                <div class="hidden totalblocos" data-totalblocos="<?php echo $i ?>"></div>
            </div>
        </div>
    </section>

    <?php


    return ob_get_clean();
}
add_shortcode('lojas', 'lojas_shortcode');

// add_action( 'wpcf7_init', 'custom_add_shortcode_orcamento' );

// function custom_add_shortcode_orcamento() {
//     wpcf7_add_form_tag( 'orcamento', 'orcamento_handler' );
// }

function orcamento_handler( $tag ) {

    $texto = '';

    if (@$_GET['cart']  &&  count(@$_SESSION['carrinho'])) {

        $texto = "Olá, gostaria de saber quanto será o orçamento de ";
        $i = 0;
        foreach (@$_SESSION['carrinho'] as $item) {

            $produto = get_post($item['id']);

            $texto .= $item['qtd'] . " unidade" . (($item['qtd'] > 1) ? 's' : '') . " de ";
            $texto .= $produto->post_title;

            if ($i < count($_SESSION['carrinho']) - 1)
                $texto .= ', ';


            $i++;
        }
        $texto .= ", aguardo retorno.";
    }

    $return  = '<span class="wpcf7-form-control-wrap your-message">  ';
    $return .= ' <textarea name="your-message" cols="40" rows="10" class="wpcf7-form-control wpcf7-textarea wpcf7-validates-as-required form-control" aria-required="true" aria-invalid="false" placeholder="Digite aqui sua mensagem">'.$texto.'</textarea>';
    if (@$_GET['cart'])
        $return .= ' <div class="hidden is-orcamento"></div> <div class="hidden clear-cart-onsend"></div>';
    $return .= '</span>';

    return $return;
}

add_shortcode('orcamento', 'orcamento_handler');
