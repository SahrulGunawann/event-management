<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1ListServicesResponse extends \Google\Collection
{
  protected $collection_key = 'services';
  
  public $nextPageToken;
  protected $servicesType = GoogleFirebaseAppcheckV1Service::class;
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


class_alias(GoogleFirebaseAppcheckV1ListServicesResponse::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1ListServicesResponse');
