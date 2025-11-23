<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Produtos::index');
$routes->get('produtos', 'Produtos::index');
$routes->get('produtos/criar', 'Produtos::criar');
$routes->post('produtos/salvar', 'Produtos::salvar');
$routes->get('produtos/editar/(:num)', 'Produtos::editar/$1');
$routes->post('produtos/atualizar/(:num)', 'Produtos::atualizar/$1');
$routes->get('produtos/excluir/(:num)', 'Produtos::excluir/$1');


$routes->get('produtos/categoria/(:any)', 'Produtos::porCategoria/$1');