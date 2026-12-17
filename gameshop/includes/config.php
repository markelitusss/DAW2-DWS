<?php
    //Nombre del sitio y eslogan
    define('SITE_NAME',"GameShop");
    define('SITE_SLOGAN',"Los mejores videojuegos al mejor precio");
    define('SITE_VERSION',"1.0");

    //Email de contacto
    define('SITE_CONTACT',"info@gameshop.es");

    //Configuración del carrito (Esto para la UD3)
    define('IVA',0.21);
    define('ENVIO_GRATIS_DESDE', 50);
    define('COSTE_ENVIO', 4.95);
    define("MAX_POR_PRODUCTO", 10);

    //Para cuando nuestra web está en subcarpeta 
    //IMPORTANTE!!!! (pon la ruta a tu subcarpeta)
    define('BASE_URL',"http://localhost/gameshop");

    const PAGINAS_VOLVER = ['catalogo.php', 'carrito.php', 'checkout.php'];

    if (session_status() === PHP_SESSION_NONE) {
        ini_set('session.use_strict_mode', '1'); 
        session_set_cookie_params([
            'lifetime' => 0, 
            'path' => '/',
            'httponly' => true, 
            'samesite' => 'Lax',
            'secure' => isset($_SERVER['HTTPS']),
        ]);

        session_start();
    }

    if (!isset($_SESSION["carrito"])) {
        $_SESSION["carrito"] = [];
    }

    const DB_HOST = 'localhost';
    const DB_NAME = 'gameshop';
    const DB_USER = 'root';
    const DB_PASS = '';
    
?>