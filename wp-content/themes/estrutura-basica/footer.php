    </div>
    
    <div id="footer-container">
        <div class="container">
            <div class="localizacoes hidden-xs hidden-sm">
                <?php
                $args = array(
                    'post_type' => 'localizacao',
                    'orderby'   => 'menu_order'
                );
                $localizacoes = new WP_Query($args);
                $localizacoes = $localizacoes->get_posts();
                $i = 0;
                $IDs = array();
                $names = array();
                $addresses = array();


                foreach ($localizacoes as $localizacao) :
                    $IDs[]       = $localizacao->ID;
                    $names[]     = $localizacao->post_name;
                    $addresses[] = $localizacao->post_content;
                    ?>

                    <div class="localizacao <?php echo ($i == 0) ? 'ativo' : '' ?>" id="<?php echo $localizacao->post_name ?>">
                        <div class="nome"><?php echo $localizacao->post_title ?></div>
                        <div class="extra">
                            <?php
                                if ($subtitulo = get_field('subtitulo', $localizacao->ID, true))
                                    echo $subtitulo;
                            ?>
                        </div>
                    </div>

                    <?php $i++; endforeach; ?>

                <div class="enderecos">

                    <?php for ($j = 0; $j < $i; $j++) :  ?>

                        <address class="<?php echo ($j == 0) ? 'ativo' : '' ?>" rel="<?php echo $names[$j] ?>">
                            <?php echo $addresses[$j] ?>
                        </address>

                    <?php endfor; ?>

                </div>
            </div>

            <div class="localizacoes mobile hidden-md hidden-lg">
                <?php
                $args = array(
                    'post_type' => 'localizacao',
                    'orderby'   => 'ID',
                    'order'     => 'ASC'
                );
                $localizacoes = new WP_Query($args);
                $localizacoes = $localizacoes->get_posts();
                $i = 0;
                $IDs = array();
                $names = array();
                $addresses = array();


                foreach ($localizacoes as $localizacao) :
                    ?>

                    <div class="localizacao <?php echo ($i == 0) ? 'ativo' : '' ?>" id="<?php echo $localizacao->post_name ?>">
                        <div class="nome"><?php echo $localizacao->post_title ?></div>
                        <div class="extra">
                            <?php
                            if (get_field('matriz', $localizacao->ID, true))
                                echo 'Matriz';
                            elseif (get_field('filial', $localizacao->ID, true))
                                echo 'Filial'
                            ?>
                        </div>
                        <address class="<?php echo ($i == 0) ? 'ativo' : '' ?>" rel="<?php echo $localizacao->post_name ?>">
                            <?php echo $localizacao->post_content ?>
                        </address>
                    </div>

                    <?php $i++; endforeach; ?>

                <div class="enderecos">



                </div>
            </div>
            <div class="descricoes">
                <div class="col-md-4">
                    <div class="title">
                        <h3>Nossa História</h3>
                    </div>
                    <p>
                        A história da JHS começou em 01 de Janeiro de 1971 com a fundação da
                        Indústria e Comércio Taioense LTDA, tendo como primeiros sócios Benvindo Gadotti
                        e José Mainhardt. Inicialmente as atividades estavam vinculadas ao ramo de atafona,
                        engarrafamento de bebidas e comércio em geral.
                    </p>

                    <div class="o_procon" style="display: inline-block;font-size: 1rem; color: #666; min-width: 200px; padding: 20px; text-align: center; max-width: 250px;margin: 10px 0 10px auto; transform:translateY(15px);">
                        <a style="font-size: 1rem; color: #666;" target="_blank" href="http://www.procon.sc.gov.br/index.php/atendimento">
                            <p>Para reclamações, clique aqui</p>
                            <img src="<?php echo get_image_url('procon.png') ?>" alt="" style="max-width: 100%;">
                        </a>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="title">
                        <h3>Links</h3>
                    </div>
                    <div class="mostramenu">
                        <?php
                            ob_start();
                                wp_nav_menu(array('theme_location' => 'principal', 'container' => false));
                            echo ob_get_clean();
                        ?>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="title">
                        <h3>Siga a Gente</h3>
                    </div>
                    <p>
                    <div id="fb-root"></div>
                    <script>(function(d, s, id) {
                            var js, fjs = d.getElementsByTagName(s)[0];
                            if (d.getElementById(id)) return;
                            js = d.createElement(s); js.id = id;
                            js.src = "//connect.facebook.net/pt_BR/sdk.js#xfbml=1&version=v2.8&appId=1395575330753565";
                            fjs.parentNode.insertBefore(js, fjs);
                        }(document, 'script', 'facebook-jssdk'));</script>
                    <div class="fb-page"
                         data-href="https://www.facebook.com/jhsacabamentosepisos/"
                         data-tabs="timeline"
                         data-width="260"
                         data-height="200"
                         data-small-header="false"
                         data-adapt-container-width="true"
                         data-hide-cover="false"
                         data-show-facepile="true">
                        <blockquote cite="https://www.facebook.com/jhsacabamentosepisos/"
                                    class="fb-xfbml-parse-ignore">
                            <a href="https://www.facebook.com/jhsacabamentosepisos/">JHS Pisos e Acabamentos Ltda</a>
                        </blockquote>
                    </div>


                    

                    </p>
                </div>

                <div class="col-md-3">
                    <div class="title">
                        <h3>&nbsp;</h3>
                    </div>

                    <p>
                        <div class="fb-page"
                             data-href="https://www.facebook.com/JHSMateriais/"
                             data-tabs="timeline"
                             data-width="260"
                             data-height="200"
                             data-small-header="false"
                             data-adapt-container-width="true"
                             data-hide-cover="false"
                             data-show-facepile="true">
                            <blockquote cite="https://www.facebook.com/JHSMateriais/"
                                        class="fb-xfbml-parse-ignore">
                                <a href="https://www.facebook.com/JHSMateriais/">JHS Materiais De Construção Ltda</a>
                            </blockquote>
                        </div>
                    </p>
                </div>


            </div>
            <footer id="main-footer">
                <a href="http://www.arealocal.com.br" target="_blank" title="Desenvolvido por: Área Local">Desenvolvido por: Área Local</a>
                <a href="https://webmail.jhslojas.com.br/" target="_blank" style="float: right" title="Acesse o Webmail da JHS">Acesso ao Webmail</a>
            </footer>
        </div>
    </div>

    <script>/*<![CDATA[*/var al_url={"templateUrl":"<?php echo addslashes(get_bloginfo('template_url')); ?>","homeUrl":"<?php echo addslashes(home_url()); ?>"};/*]]>*/</script>
    <script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/assets/js/funcoes.min.js" async></script>
    <?php wp_footer(); ?>
</body>
</html>