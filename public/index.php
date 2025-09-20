<?php
require_once __DIR__ . '/../app/routes/Router.php';//arrumar a navegação das telas
require_once __DIR__ . '/../app/controller/ContatoController.php';
require_once __DIR__ . '/../app/controller/UsuarioController.php';
require_once __DIR__ . '/../app/controller/ListaController.php';

$router = new Router();
$controller = new ContatoController();
$usuarioController = new UsuarioController();
$listaController = new ListaController();

$router->get('/', fn() => header('Location: /contatos'));
$router->get('/listas', fn() => $listaController->index());
$router->get('/listas/create', fn() => $listaController->create());
$router->post('/listas', fn() => $listaController->store());
$router->get('/login', fn() => $usuarioController->login());
$router->post('/login', fn() => $usuarioController->login());
$router->get('/logout', fn() => $usuarioController->logout());
$router->get('/contatos', fn() => $controller->index());
$router->get('/contatos/create', fn() => $controller->create());
$router->post('/contatos', fn() => $controller->store());
$router->get('/contatos/{id}', fn($params) => $controller->show($params));
$router->get('/contatos/{id}/edit', fn($params) => $controller->edit($params));
$router->post('/contatos/{id}/update', fn($params) => $controller->update($params));
$router->post('/contatos/{id}/delete', fn($params) => $controller->destroy($params));

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
