<?php
/** 
 * As configurações básicas do WordPress.
 *
 * Esse arquivo contém as seguintes configurações: configurações de MySQL, Prefixo de Tabelas,
 * Chaves secretas, Idioma do WordPress, e ABSPATH. Você pode encontrar mais informações
 * visitando {@link http://codex.wordpress.org/Editing_wp-config.php Editing
 * wp-config.php} Codex page. Você pode obter as configurações de MySQL de seu servidor de hospedagem.
 *
 * Esse arquivo é usado pelo script ed criação wp-config.php durante a
 * instalação. Você não precisa usar o site, você pode apenas salvar esse arquivo
 * como "wp-config.php" e preencher os valores.
 *
 * @package WordPress
 */

// ** Configurações do MySQL - Você pode pegar essas informações com o serviço de hospedagem ** //
/** O nome do banco de dados do WordPress */
define('DB_NAME', 'jhslojas_al');

/** Usuário do banco de dados MySQL */
define('DB_USER', 'jhslojas_al');

/** Senha do banco de dados MySQL */
define('DB_PASSWORD', 'FC34e41#');

/** nome do host do MySQL */
define('DB_HOST', 'localhost');

/** Conjunto de caracteres do banco de dados a ser usado na criação das tabelas. */
define('DB_CHARSET', 'utf8mb4');

/** O tipo de collate do banco de dados. Não altere isso se tiver dúvidas. */
define('DB_COLLATE', '');

/**#@+
 * Chaves únicas de autenticação e salts.
 *
 * Altere cada chave para um frase única!
 * Você pode gerá-las usando o {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 * Você pode alterá-las a qualquer momento para desvalidar quaisquer cookies existentes. Isto irá forçar todos os usuários a fazerem login novamente.
 *
 * @since 2.6.0
 */
define('AUTH_KEY',         'AfDdaGKZ*H+u<_#]s|AIF$G?=?2tDt03IU+e6pXySr%;uTAqe>m&(>P<w%/%zF-e');
define('SECURE_AUTH_KEY',  'Z(jqZaA@!8q~W~=/4@w8#KdUF|`uk,?w!*OD.sh9(v3++{f$,h4gn<`],EsRME9o');
define('LOGGED_IN_KEY',    'y1-+6`6UdD;YM/ @NWjAXGs/J`Cqw|!i7-C^%VN9UR%#+^k3%RTNJDX~AG1feRp7');
define('NONCE_KEY',        'K(4sN~V<^>y2Hv[;y&KDoTRAipM8>672MR,f^zlzvVej==&u*~q-so;CVl,jfYz@');
define('AUTH_SALT',        'O+lM<gl33`BI~]*F&HDax$Pzid,}.R.Sfk@|F]+>$+A4>rtc>v#,p5teNYD,$(@ ');
define('SECURE_AUTH_SALT', ':}S^0gV[jk_$A>L`3EsY^fu|HQBEsn7l8ZTQo<H(=gie/tz-Dr1KVlrmz4eAr ;z');
define('LOGGED_IN_SALT',   ')XjxOy1M8c>`GI%JHPr2|uf-*uhty|M,tvh@NS+EEcQykzF-!&@dPec0{<-Kdk|t');
define('NONCE_SALT',       ',|9zVH1CHi3ZLqbI)-nvTw,[plRsqEp(-8w3I,ob+$+XhAAf<zg!O:RP0D*=*b_-');

/**#@-*/

/**
 * Prefixo da tabela do banco de dados do WordPress.
 *
 * Você pode ter várias instalações em um único banco de dados se você der para cada um um único
 * prefixo. Somente números, letras e sublinhados!
 */
$table_prefix  = 'al_';


/**
 * Para desenvolvedores: Modo debugging WordPress.
 *
 * altere isto para true para ativar a exibição de avisos durante o desenvolvimento.
 * é altamente recomendável que os desenvolvedores de plugins e temas usem o WP_DEBUG
 * em seus ambientes de desenvolvimento.
 */
define('WP_DEBUG', true); // colocar false
define('DISABLE_WP_CRON', true);
define('WP_DEBUG_DISPLAY', true); // comentar
define('SCRIPT_DEBUG', true); // comentar
define('SAVEQUERIES', true); // comentar
//define('DISALLOW_FILE_EDIT', true); // descomentar
//define('DISALLOW_FILE_MODS', true); // descomentar
define('WP_AUTO_UPDATE_CORE', 'minor');
define('WP_POST_REVISIONS', 3);
define('EMPTY_TRASH_DAYS', 7);
define('AUTOSAVE_INTERVAL', 300);
define('COMPRESS_CSS', true);
define('COMPRESS_SCRIPTS', true);
define('CONCATENATE_SCRIPTS', true);
define('ENFORCE_GZIP', true);

/* Isto é tudo, pode parar de editar! :) */

/** Caminho absoluto para o diretório WordPress. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');
	
/** Configura as variáveis do WordPress e arquivos inclusos. */
require_once(ABSPATH . 'wp-settings.php');
