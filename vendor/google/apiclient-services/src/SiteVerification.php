<?php


namespace Google\Service;

use Google\Client;


class SiteVerification extends \Google\Service
{
  
  const SITEVERIFICATION =
      "https://www.googleapis.com/auth/siteverification";
  
  const SITEVERIFICATION_VERIFY_ONLY =
      "https://www.googleapis.com/auth/siteverification.verify_only";

  public $webResource;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://www.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://www.UNIVERSE_DOMAIN/';
    $this->servicePath = 'siteVerification/v1/';
    $this->batchPath = 'batch/siteVerification/v1';
    $this->version = 'v1';
    $this->serviceName = 'siteVerification';

    $this->webResource = new SiteVerification\Resource\WebResource(
        $this,
        $this->serviceName,
        'webResource',
        [
          'methods' => [
            'delete' => [
              'path' => 'webResource/{id}',
              'httpMethod' => 'DELETE',
              'parameters' => [
                'id' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'get' => [
              'path' => 'webResource/{id}',
              'httpMethod' => 'GET',
              'parameters' => [
                'id' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'getToken' => [
              'path' => 'token',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'insert' => [
              'path' => 'webResource',
              'httpMethod' => 'POST',
              'parameters' => [
                'verificationMethod' => [
                  'location' => 'query',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'list' => [
              'path' => 'webResource',
              'httpMethod' => 'GET',
              'parameters' => [],
            ],'patch' => [
              'path' => 'webResource/{id}',
              'httpMethod' => 'PATCH',
              'parameters' => [
                'id' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'update' => [
              'path' => 'webResource/{id}',
              'httpMethod' => 'PUT',
              'parameters' => [
                'id' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],
          ]
        ]
    );
  }
}


class_alias(SiteVerification::class, 'Google_Service_SiteVerification');
