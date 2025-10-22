<?php

namespace Controllers;

// use Classes\Paginacion;
use MVC\Router;
// use Model\Ponente;
// use Intervention\Image\ImageManagerStatic as Image;

class RegalosController {

    public static function index(Router $router) {
       
        $router->render('admin/regalos/index', [
            'titulo' => 'Gifts'
        ]);
    }
}
