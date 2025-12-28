<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1BatchUpdateServicesResponse extends \Google\Collection
{
  protected $collection_key = 'services';
  protected $servicesType = GoogleFirebaseAppcheckV1Service::class;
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


class_alias(GoogleFirebaseAppcheckV1BatchUpdateServicesResponse::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1BatchUpdateServicesResponse');
