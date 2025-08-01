<aside id="main-sidebar" role="complementary" class="col-md-3">
    <div class="busca-produto">
        <form action="">
            <input type="text" name="q" placeholder="Buscar Produto...">
            <button type="submit" class="search">&nbsp;</button>
        </form>
    </div>


    <?php
    $taxonomy = 'categoria-produto';
    $terms = get_terms($taxonomy, array(
        "orderby"    => "name",
        "order"    => "asc",
        "hide_empty" => false
    ));
    $i = 0;

    if ($terms) :
        $hierarchy = _get_term_hierarchy($taxonomy);
        ?>


        <div class="sidecontainer">
            <div class="accordian">
                <div class="categorias"><h3>Categorias de Produtos</h3></div>
                <ul id="lista-pai">


                    <?php
                    foreach ($terms as $term) :
                        $checked = false;
                        $i++;

                        if (@$_GET['cat'] == $term->slug)
                            $checked = true;

                        if($term->parent)
                            continue;

                        $hierarchy = _get_term_hierarchy($taxonomy);


                        ?>

                        <li class="categoria-mae">
                            <label class="label" for="produto-<?php echo $i; ?>">
                                <a href="<?php echo get_permalink('7') . "?cat=" . $term->slug; ?>" class="<?php echo ($checked) ? 'active' : '' ?>" title="<?php echo $term->name; ?>">
                                    <div class="item-list <?php echo ($checked) ? 'active' : ''; ?>  <?php echo (array_key_exists($term->term_id, $hierarchy)) ? "has-child" : '' ?>"><?php echo $term->name; ?></div>
                                </a>
                                <?php echo (array_key_exists($term->term_id, $hierarchy)) ? "<div class='drop'></div>" : '' ?>
                            </label>
                            <?php if(array_key_exists($term->term_id, $hierarchy)) : ?>

                                <ul class="child">

                                    <?php

                                    foreach($hierarchy[$term->term_id] as $child) :
                                        $child = get_term($child, $taxonomy);
                                        $checked = false;
                                        $i++;

                                        if (@$_GET['cat'] == $child->slug)
                                            $checked = true;
                                        ?>

                                        <li class="categoria-mae">
                                            <label class="label" for="produto-<?php echo $i; ?>">
                                                <a href="<?php echo get_permalink('7') . "?cat=" . $child->slug; ?>" class="<?php echo ($checked) ? 'active' : '' ?>" title="<?php echo $child->name; ?>">
                                                    <div class="item-list <?php echo ($checked) ? 'active' : ''; ?>"><?php echo $child->name; ?></div>
                                                </a>
                                            </label>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </li>

                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

    <?php endif;?>
</aside>
