<?php
namespace App\Http;

Class Request
{
    /**
     * @var array Opções de Curl padrão.
     */

    protected $defaultOptions = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTPHEADER => ["Accept: application/json"],
    ];

    /**
     * Faz uma requisição Http GET
     */

    public function get(string $url): array
    {
        $curl = curl_init();

        // Configura as opções padrão e URL
        curl_setopt_array($curl, $this->defaultOptions);
        curl_setopt($curl, CURLOPT_URL, $url);

        //Define o método como GET (embora seja padrão, é melhor explicitar)
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, 'GET');

        $response_json = curl_exec($curl);
        $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        // Retorna a resposta codificada e o código HTTP
        return [
            'body' => json_decode($response_json, true),
            'status' => $http_code
        ];
    }

    // public function post(string $url, array $data): array { ... }
    // Você implementaria o POST aqui.


}