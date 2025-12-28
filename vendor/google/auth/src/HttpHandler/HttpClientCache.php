<?php


namespace Google\Auth\HttpHandler;

use GuzzleHttp\ClientInterface;


class HttpClientCache
{
    
    private static $httpClient;

    
    public static function setHttpClient(?ClientInterface $client = null)
    {
        self::$httpClient = $client;
    }

    
    public static function getHttpClient()
    {
        return self::$httpClient;
    }
}
