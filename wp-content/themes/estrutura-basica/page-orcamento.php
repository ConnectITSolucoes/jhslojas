<?php

session_start();


if ( isset($_GET['addID']) ){
    $id = filter_input(INPUT_GET, 'addID', FILTER_SANITIZE_NUMBER_INT);
    $qtd = 1;
    $flag = false;


    //verifica se ja tem, se tiver adiciona + 1

    foreach (@$_SESSION['carrinho'] as $i => $item) {
        if (@$_SESSION['carrinho'][$i]['id'] == $id  &&  !$flag) {
            $flag = true;
            @$_SESSION['carrinho'][$i]['qtd'] += 1;
            break;
        }
    }

    //se nao tiver no carrinho, adiciona
    if (!$flag) {
        @$_SESSION['carrinho'][] = array (
            'id'  => $id,
            'qtd' => $qtd
        );
    }

    header("Location: " . get_permalink(51) . "?itemAdd=1");

}elseif ( isset($_GET['exclude']) ){
    $id = filter_input(INPUT_GET, 'exclude', FILTER_SANITIZE_NUMBER_INT);


    foreach (@$_SESSION['carrinho'] as $i => $item) {
        if (@$_SESSION['carrinho'][$i]['id'] == $id) {
            unset($_SESSION['carrinho'][$i]);
            break;
        }
    }


    header("Location: " . get_permalink(51) . "?itemExclude=1");
}

?>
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
                            <h1><?php echo get_the_title(); ?></h1>
                        </div>
                        <div class="bar col-md-3"></div>
                    </header>

                    <br>
                    <?php
                    $itemSucesso = "<div class='sucesso aviso'>O item foi <b>adicionado</b> com sucesso!</div>";
                    $remocaoSucesso = "<div class='sucesso aviso'>O item foi <b>removido</b> com sucesso!</div>";
                    echo ( isset($_GET['itemAdd']) ) ? $itemSucesso : '';
                    echo ( isset($_GET['itemExclude']) ) ? $remocaoSucesso : ''; ?>
                    <br>

                    <div class="entry-content">

                        <?php if (count(@$_SESSION['carrinho'])) { ?>

                        <table border="0" align="center" class="col-md-12 table-carrinho">
                            <tr>
                                <td>&nbsp;</td>
                                <td>Produto</td>
                                <td>Quantidade</td>
                                <td>&nbsp;</td>
                            </tr>


                        <?php


                            foreach (@$_SESSION['carrinho'] as $item) {

                                $produto = get_post($item['id']);

                                $img_id = get_post_thumbnail_id($produto->ID);
                                if (!$img_id)
                                    continue;
                                $img = wp_get_attachment_image_src($img_id, 'medium');
                                $img = $img[0];
                                $img = get_timthumb_url($img, 'w=90&h=90');

                                ?>

                                <tr>
                                    <td>
                                        <div class="image">
                                            <img src="<?php echo $img?>" alt="<?php echo $produto->post_title?>">
                                        </div>
                                    </td>
                                    <td>
                                        <?php echo $produto->post_title?>
                                    </td>
                                    <td>
                                        <div class="acoes">
                                            <div class="add-item id-<?php echo $produto->ID; ?>" rel="<?php echo $produto->ID; ?>">
                                                <div class="contador"><?php echo $item['qtd'] ?></div>
                                                <div class="acionador">
                                                    <div class="mais" title="Adicione produtos no Orçamento">+</div>
                                                    <div class="menos" title="Remova produtos no Orçamento">-</div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="?exclude=<?php echo $item['id'] ?>" class="exclude">X</a>
                                    </td>
                                </tr>

                                <?php

                            }



                        ?>


                        </table>

                        <div class="solicitar-orcamento">
                            <a href="<?php echo get_permalink(9) ?>?cart=1#id-9" class="button">SOLICITAR ORÇAMENTO</a>
                        </div>


                        <?php }else { ?>

                            <p>Nenhum produto no Orçamento!</p>

                        <?php }?>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>

    </section>

<?php get_footer(); ?>