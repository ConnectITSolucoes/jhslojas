<?php
flush_rewrite_rules();

register_post_type('empresa', array(
    'labels' => array(
        'name' => _x('Empresas', 'post type general name'),
        'singular_name' => _x('Empresa', 'post type singular name'),
        'parent_item_colon' => '',
        'menu_name' => 'Empresas'
    ),
    'public' => true,
    'menu_position' => 4,
    'menu_icon' => 'dashicons-screenoptions',
    'supports' => array('title', 'thumbnail', 'editor'),
    'rewrite' => array('slug' => '', 'with_front' => false)
));

register_post_type('localizacao', array(
    'labels' => array(
        'name' => _x('Localizações', 'post type general name'),
        'singular_name' => _x('Localização', 'post type singular name'),
        'parent_item_colon' => '',
        'menu_name' => 'Localizações'
    ),
    'public' => true,
    'menu_position' => 4,
    'menu_icon' => 'dashicons-location-alt',
    'supports' => array('title', 'thumbnail', 'editor'),
    'rewrite' => array('slug' => '', 'with_front' => false)
));

register_post_type('produto', array(
    'labels' => array(
        'name' => _x('Produtos', 'post type general name'),
        'singular_name' => _x('Produto', 'post type singular name'),
        'parent_item_colon' => '',
        'menu_name' => 'Produtos'
    ),
    'public' => true,
    'menu_position' => 4,
    'menu_icon' => 'dashicons-cart',
    'supports' => array('title', 'thumbnail', 'editor'),
    'rewrite' => array('slug' => '', 'with_front' => false)
));

register_taxonomy('categoria-produto', 'produto',
    array(
        "label"          => "Categorias de Produtos",
        "singular_label" => "Categoria de Produto",
        "rewrite"        => true,
        "hierarchical"   => true
    )
);
