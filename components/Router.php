<?php
/**
 * Created by PhpStorm.
 * User: User
 * Date: 10.02.2017
 * Time: 15:45
 */

class Router
{
    private $routes;

    public function __construct()
    {
//        Подключаем и присваиваем свойтву класса файл с массивом правил для роутинга

        $routesPath = ROOT.'/config/routes.php';
        $this->routes = include($routesPath);
    }

//            Получаем строку запроса

    private function getURI()
    {
        // Only the path takes part in routing; a query string must not change the matched route.
        return trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
    }

    public function run()
    {
        $uri = $this->getURI();

//        Если имеются совпадения то определяем какой контроллер и экшн обрабатывают запрос

        foreach($this->routes as $uri_pattern => $path){

            // Anchored: the empty home pattern used to match every URI.
            if(preg_match("~^$uri_pattern$~", $uri)){

//              Извлекаем внутренние параметры из маршрута

                $internalRoute = preg_replace("~^$uri_pattern$~", $path, $uri);

//                Определяем какой экшн и контроллер должен быть вызван

                $segments = explode('/', $internalRoute);

                $controllerName = ucfirst(array_shift($segments)). 'Controller';
                $actionName = 'action' .ucfirst(array_shift($segments));
                $params = $segments; //массив данных включающий в себя дополнительные параметры получаемые из адресной строки

//                Ищем и подключаем файл требуемого контроллера

                $controllerFile = ROOT . '/controllers/' . $controllerName . '.php';
                if(file_exists($controllerFile)) {
                    include_once($controllerFile); //Если файл существуем то подключаем его однократно
                }

//                Создаем экземпляр класса-контроллера и вызываем соответствующий метод

                    $controllerObj = new $controllerName;
                    $method = call_user_func_array(array($controllerObj, $actionName), $params);

//                Осуществляем проверку. Если метод класса уже вызван уже используется, то тогда мы выходим из цикла

                if($method != null){
                    return;
                }

            }
        }

        http_response_code(404);
        echo 'Page not found';
    }

}