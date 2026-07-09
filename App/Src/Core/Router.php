<?php

namespace App\Src\Core;

class Router
{
        public function processRequest(Request $request)
    {
        $url = $request->getRoute();
        $method = $_SERVER['REQUEST_METHOD'];

        $allRoutes = require __DIR__ . '/../config/routes.php';

        $routeInfo = null;

        foreach ($allRoutes as $info) {
            if (($info['method'] ?? '') !== $method) {
                continue;
            }

            $routePattern = $info['path'] ?? '';
            $params = $this->matchRoute($routePattern, $url);

            if ($params !== false) {
                $routeInfo = $info;

                foreach ($params as $key => $value) {
                    $_GET[$key] = $value;
                }
                break;
            }
        }

        if ($routeInfo === null) {
            $response = new Response();
            $response->setHeaders("HTTP/1.1 404 Not Found");
            return $response;
        }
        $freshData = array_merge($request->getData(), $_GET);

        $request = new Request($freshData, $url, $method);

        if (isset($routeInfo['middleware'])) {
            $middlewareClass = $routeInfo['middleware'];
            $middlewareResult = $middlewareClass::check($request);

            if ($middlewareResult instanceof Response) {
                return $middlewareResult;
            }
        }

        $controllerName = $routeInfo['controller'][0];
        $methodName = $routeInfo['controller'][1];

        $controller = new $controllerName();
        return $controller->$methodName($request);
    }



    private function matchRoute(string $routePattern, string $currentUrl)
    {
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[^/]+)', $routePattern);
        $pattern = '#^' . $pattern . '$#';

        if (preg_match($pattern, $currentUrl, $matches)) {
            return array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
        }
        return false;
    }
}
