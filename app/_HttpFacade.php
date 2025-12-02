<?php

namespace App;

use App\Http\Request;

class HttpFacade
{
    /**
     * @var Request A instância do subsistema que o Facade irá usar.
     */
    protected static $instance;

    /**
     * Garante que o subsistema seja instanciado (somente uma vez).
     */
    protected static function getRequestInstance(): Request
    {
        if (self::$instance === null) {
            self::$instance = new Request();
        }
        return self::$instance;
    }

    /**
     * O método Facade: o ponto de acesso simples para a funcionalidade GET.
     * Ele apenas repassa a chamada para o método get() do subsistema Request.
     */
    public static function get(string $url): array
    {
        return self::getRequestInstance()->get($url);
    }

    /**
     * O método Facade: o ponto de acesso simples para a funcionalidade POST.
     */
    public static function post(string $url, array $data): array
    {
         // Para você implementar:
         // return self::getRequestInstance()->post($url, $data);
         return ['error' => 'Método POST ainda não implementado.'];
    }
}