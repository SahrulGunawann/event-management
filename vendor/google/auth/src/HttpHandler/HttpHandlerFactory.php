<?php

namespace Google\Auth\HttpHandler;

use Google\Auth\ApplicationDefaultCredentials;
use GuzzleHttp\BodySummarizer;
use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use Psr\Log\LoggerInterface;

class HttpHandlerFactory
{
    
    public static function build(
        ?ClientInterface $client = null,
        null|false|LoggerInterface $logger = null,
    ) {
        if (is_null($client)) {
            $stack = null;
            if (class_exists(BodySummarizer::class)) {
                
                $bodySummarizer = new BodySummarizer(240);
                $stack = HandlerStack::create();
                $stack->remove('http_errors');
                $stack->unshift(Middleware::httpErrors($bodySummarizer), 'http_errors');
            }
            $client = new Client(['handler' => $stack]);
        }

        $logger = ($logger === false)
            ? null
            : $logger ?? ApplicationDefaultCredentials::getDefaultLogger();

        $version = null;
        if (defined('GuzzleHttp\ClientInterface::MAJOR_VERSION')) {
            $version = ClientInterface::MAJOR_VERSION;
        } elseif (defined('GuzzleHttp\ClientInterface::VERSION')) {
            $version = (int) substr(ClientInterface::VERSION, 0, 1);
        }

        switch ($version) {
            case 6:
                return new Guzzle6HttpHandler($client, $logger);
            case 7:
                return new Guzzle7HttpHandler($client, $logger);
            default:
                throw new \Exception('Version not supported');
        }
    }
}
