<?php get_header(); ?>

<section class="" role="main">
    <header class="static-banner">
        <div class="container">
            <div class="blocks">
                <div class="block acabamento col-md-5">

                    <div class="flip-container" ontouchstart="this.classList.toggle('hover');">
                        <div class="flipper">
                            <div class="front">
                                <div class="exibicao">
                                    <img src="<?php echo get_image_url('acabamento-branco.png') ?>" alt="Simbol">
                                    <h2>Acabamentos e Pisos</h2>
                                </div>
                            </div>
                            <div class="back">
                                <img src="<?php echo get_image_url('acabamento.png') ?>" alt="Simbol">
                                <h2>Acabamentos e Pisos</h2>
                                <p>Linhas de porcelanatos nacionais e importados, revestimentos cerâmicos em grandes formatos, pisos laminados de madeira, 
                                mosaicos, pastilhas de vidro, interruptores elétricos, lustres, tintas, tubos, conexões, móveis de banheiros, cubas, 
                                acessórios de cozinha, banheiras de hidromassagem e spas.</p>
                                <a href="<?php echo get_permalink(7) ?>?cat=acabamentos-e-pisos" class="button">Veja Nossos Produtos</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="block materiais col-md-5 col-xs-2 col-md-offset-1">
                    <div class="flip-container" ontouchstart="this.classList.toggle('hover');">
                        <div class="flipper">
                            <div class="front">
                                <div class="exibicao">
                                    <img src="<?php echo get_image_url('materiais.png') ?>" alt="Simbol">
                                    <h2>Materiais de Construção</h2>
                                </div>
                            </div>
                            <div class="back">
                                <img src="<?php echo get_image_url('materiais-preto.png') ?>" alt="Simbol">
                                <h2>Materiais de Construção</h2>
                                <p>Confira nossa linha de produtos para construção, com uma estrutura voltada para o bom atendimento 
                                e satisfação de nossos clientes. Possuímos toda a linha de materiais de construção, do fundamento ao acabamento.</p>
                                <a href="<?php echo get_permalink(7) ?>?cat=materiais-de-construcao" class="button">Veja Nossos Produtos</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="display-blocks hidden">

                <div class="back">
                    <img src="<?php echo get_image_url('acabamento.png') ?>" alt="Simbol">
                    <h2>Acabamentos e Pisos</h2>
                    <p>Linhas de porcelanatos nacionais e importados, revestimentos cerâmicos em grandes formatos, pisos laminados de madeira,
                        mosaicos e pastilhaas de vidro, interruptores elétricos e lustres, tintas, tubos e conexões, móveis de banheiros, cubas e acessórios de
                        cozinha, banheiras de hidromassagem e spas.</p>
                    <a href="<?php echo get_permalink(7) ?>" class="button">Veja Nossos Produtos</a>
                </div>

                <div class="back">
                    <img src="<?php echo get_image_url('materiais-preto.png') ?>" alt="Simbol">
                    <h2>Materiais de Construção</h2>
                    <p>Confira nossa linha de produtos para construção, com uma
                        estrutura voltada para o bom atendimento e satisfação de seus
                        clientes. Possuimos toda a linha para materiais de construção, desde as reformas até as grandes obras.</p>
                    <a href="<?php echo get_permalink(7) ?>" class="button">Veja Nossos Produtos</a>
                </div>
            </div>

        </div>
    </header>
</section>

<?php echo do_shortcode('[lojas]'); ?>

<?php get_footer(); ?>