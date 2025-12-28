<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1betaBatchUpdateServicesResponse extends \Google\Collection
{
  protected $collection_key = 'services';
  protected $servicesType = GoogleFirebaseAppcheckV1betaService::class;
  protected $servicesDataType = 'array';

  
  public function setServices($services)
  {
    $this->services = $services;
  }
  
  public function getServices()
  {
    return $this->services;
  }
}


class_alias(GoogleFirebaseAppcheckV1betaBatchUpdateServicesResponse::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1betaBatchUpdateServicesResponse');
