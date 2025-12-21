<?php


namespace Google\Service;

use Google\Client;


class Playcustomapp extends \Google\Service
{
  
  const ANDROIDPUBLISHER =
      "https://www.googleapis.com/auth/androidpublisher";

  public $accounts_customApps;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://playcustomapp.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://playcustomapp.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'playcustomapp';

    $this->accounts_customApps = new Playcustomapp\Resource\AccountsCustomApps(
        $this,
        $this->serviceName,
        'customApps',
        [
          'methods' => [
            'create' => [
              'path' => 'playcustomapp/v1/accounts/{account}/customApps',
              'httpMethod' => 'POST',
              'parameters' => [
                'account' => [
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


class_alias(Playcustomapp::class, 'Google_Service_Playcustomapp');
