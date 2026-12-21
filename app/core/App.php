<?php

class App {

    protected $controller = 'HomeController';
    protected $method = 'index';
    protected $params = [];

    public function __construct()
    {

        $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
        if (preg_match('#/(uploads|assets)(/|$)#i', $requestPath)) {
            http_response_code(404);
            exit('File tidak ditemukan');
        }

        $url = $this->parseURL();

        /* =========================
           CONTROLLER
        ========================= */

        if(isset($url[0]))
        {

            if(in_array(strtolower($url[0]), ['uploads', 'assets'], true))
            {
                http_response_code(404);
                exit('File tidak ditemukan');
            }

            $controllerName =
            ucfirst($url[0]) . 'Controller';

            if(file_exists(
                __DIR__ .
                '/../controllers/' .
                $controllerName .
                '.php'
            ))
            {

                $this->controller =
                $controllerName;

                unset($url[0]);

            }

        }

        require_once __DIR__ .
        '/../controllers/' .
        $this->controller .
        '.php';

        $this->controller =
        new $this->controller;

        /* =========================
           METHOD
        ========================= */

        if(isset($url[1]))
        {

            if(method_exists(
                $this->controller,
                $url[1]
            ))
            {

                $this->method =
                $url[1];

                unset($url[1]);

            }

        }

        /* =========================
           PARAMETER
        ========================= */

        $this->params =
        $url ? array_values($url) : [];

        call_user_func_array(

            [$this->controller,
            $this->method],

            $this->params

        );

    }

    public function parseURL()
    {
        if (isset($_GET['url'])) {
            $cleanUrl = trim($_GET['url'], '/');
            if ($cleanUrl === '') {
                return [];
            }

            return explode(
                '/',
                filter_var($cleanUrl, FILTER_SANITIZE_URL)
            );
        }

        return [];
    }

}