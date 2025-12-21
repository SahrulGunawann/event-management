<?php


namespace Google\Service;

use Google\Client;


class AddressValidation extends \Google\Service
{
  
  const CLOUD_PLATFORM =
      "https://www.googleapis.com/auth/cloud-platform";
  
  const MAPS_PLATFORM_ADDRESSVALIDATION =
      "https://www.googleapis.com/auth/maps-platform.addressvalidation";

  public $v1;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://addressvalidation.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://addressvalidation.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'addressvalidation';

    $this->v1 = new AddressValidation\Resource\V1(
        $this,
        $this->serviceName,
        'v1',
        [
          'methods' => [
            'provideValidationFeedback' => [
              'path' => 'v1:provideValidationFeedback',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'validateAddress' => [
              'path' => 'v1:validateAddress',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],
          ]
        ]
    );
  }
}


class_alias(AddressValidation::class, 'Google_Service_AddressValidation');
