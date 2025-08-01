<!DOCTYPE html>
<html lang="pt-BR" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <script>
      (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
      (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
      m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
      })(window,document,'script','https://www.google-analytics.com/analytics.js','ga');

      ga('create', 'UA-60374915-16', 'auto');
      ga('send', 'pageview');

    </script>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1"/>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="web_author" content="Área Local">
    <title><?php wp_title(''); ?></title>
    <link rel="icon" href="<?php image_url('favicon.ico'); ?>">
    <link rel="pingback" href="<?php bloginfo('pingback_url'); ?>" />
    <link rel="stylesheet" type="text/css" media="all" href="<?php bloginfo('stylesheet_url'); ?>">

    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <div id="header-container">
        <header id="main-header">
            <div class="topo">
                <div class="container">
                    <div class="left">
                        <div class="telefones">
                            <span><a href="tel:+554735620531">(47) 3545-1727</a></span>
                            <span class="separator">|</span>
                            <span><a href="tel:+554735622091">(47) 3545-1668</a></span>
                        </div>
                    </div>
                    <div class="right">

                        <div class="emails">
                            <span><a href="mailto:atendimento@jhslojas.com.br">atendimento@jhslojas.com.br</a></span>
                        </div>

                        <div class="socials">
                            <div class="fb">
                                <a href="https://www.facebook.com/JHSMateriais/" target="_blank">
                                    <img src="<?php echo get_image_url('fb.png') ?>" alt="Facebook">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="logo-menu">

                <div class="container bottom">

                    <?php get_logo(); ?>

                    <nav id="main-menu">

                        <div class="actions">
                            <a href="<?php echo get_permalink(51) ?>">
                                <div class="cart" title="Visualizar Orçamento">
                                    <span class="qtd">
                                        <?php

                                            if (session_id() == "")
                                                @session_start();

                                            $count = 0;

                                            if(@$_SESSION['carrinho']){
                                                foreach (@$_SESSION['carrinho'] as $item):

                                                    $count += @$item["qtd"];

                                                endforeach;
                                            }

                                            echo $count;
                                        ?>
                                    </span>
                                </div>
                            </a>
                            <div class="form-pesquisa">
                                <form id="search-form" role="search" method="get" action="<?php echo get_permalink(7) ?>">
                                    <label for="s">
                                        <input type="search" value="" name="q" id="s" placeholder="Faça uma busca">
                                    </label>
                                </form>
                            </div>
                            <div class="search" title="Faça uma Pesquisa"></div>
                        </div>

                        <?php wp_nav_menu(array('theme_location' => 'principal', 'container' => false)); ?>
                    </nav>

                </div>
            </div>
        </header>
    </div>

    <div id="wrapper">