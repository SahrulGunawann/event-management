<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1betaListServicesResponse extends \Google\Collection
{
  protected $collection_key = 'services';
  
  public $nextPageToken;
  protected $servicesType = GoogleFirebaseAppcheckV1betaService::class;
  protected $servicesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setServices($services)
  {
    $this->services = $services;
  }
  
  public function getServices()
  {
    return $this->services;
  }
}


class_alias(GoogleFirebaseAppcheckV1betaListServicesResponse::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1betaListServicesResponse');
