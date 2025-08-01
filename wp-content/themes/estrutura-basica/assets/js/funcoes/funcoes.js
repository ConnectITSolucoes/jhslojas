$(function() {
    if (!document.addEventListener) {
        window.location = 'http://www.arealocal.com.br/ie6/oculta-site-ie6.php';
    }

    var templateUrl = al_url['templateUrl'];
    var homeUrl = al_url['homeUrl'];

    $(document).ready(function () {

        for (var i = 1; i <= $('div.totalblocos').data('totalblocos'); i++) {
            $(".group"+i).colorbox({rel:'group'+i,maxWidth: "90%", maxHeight: "90%"});
        }

        function enderecos (endereco) {
            var nomeLocalizacao = endereco;

            $('.localizacoes .localizacao').removeClass('ativo');
            $('.localizacoes .localizacao#'+nomeLocalizacao).addClass('ativo');

            $('.localizacoes .enderecos address').removeClass('ativo');
            $('.localizacoes .enderecos address[rel="'+nomeLocalizacao+'"').addClass('ativo');
        }

        $('.block-empresas .empresa').stop().hover(function () {
            enderecos($(this).find('a').attr('rel'));
        });

        $('.localizacoes .localizacao').stop().hover(function () {
            enderecos($(this).attr('id'));
        });

        $('.localizacoes.mobile .localizacao').click(function () {
            $('.localizacoes.mobile .localizacao').find('address').stop().slideUp();
            $(this).find('address').stop().slideToggle();
        });

        $('.single-produto .mais').click(function () {
            contador = $('.contador');
            valor = parseInt(contador.html()) + 1;
            contador.html( valor );
        });

        $('.single-produto .menos').click(function () {
            contador = $('.contador');
            valor = parseInt(contador.html()) - 1;

            if (valor < 1)
                contador.html( '1' );
            else
                contador.html( valor );
        });

        $('.page-id-51 .mais').click(function () {
            id = $(this).parent().parent().attr('rel');
            contador = $('.add-item.id-'+id+' .contador');
            valor = parseInt(contador.html()) + 1;

            contador.html( valor );

            $.ajax({
                method: "POST",
                url: al_url['templateUrl'] + '/scripts/ajax/ajax-carrinho.php',
                data: { id: id, qtd: valor }
            });
        });

        $('.page-id-51 .menos').click(function () {
            id = $(this).parent().parent().attr('rel');
            contador = $('.add-item.id-'+id+' .contador');
            valor = parseInt(contador.html()) - 1;

            if (valor < 1){
                contador.html( '1' );
                valor = 1;
            }else {
                contador.html( valor );
            }

            $.ajax({
                method: "POST",
                url: al_url['templateUrl'] + '/scripts/ajax/ajax-carrinho.php',
                data: { id: id, qtd: valor }
            });


        });

        $("#main-sidebar .drop").click(function () {
            $(this).parent().next('.child').stop().slideToggle('fast');
            $(this).toggleClass('active');
            $('input#s').focus();
        })

        if ($('.clear-cart-onsend')) {

            $('.wpcf7-submit').click(function () {
                setTimeout(function () {
                    if ($('.wpcf7-response-output').hasClass('wpcf7-mail-sent-ok')) {
                        $.ajax({
                            method: "POST",
                            url: al_url['templateUrl'] + '/scripts/ajax/ajax-limpa-carrinho.php',
                        });
                    }else {
                        console.log('nop')
                    }
                }, 4000);
            });
        }

        $('.actions .search').click(function () {
            $('.form-pesquisa').toggleClass('active');
        });

        $('select#order').change(function (){
            location.href = al_url['homeUrl'] + '/produtos?order=' + $(this).val();
        });

        $('.block.materiais .flip-container').hover(function () {
            $('.static-banner').addClass('bottom');
        });

        $('.block.acabamento .flip-container').hover(function () {
            $('.static-banner').removeClass('bottom');
        });

    });
});