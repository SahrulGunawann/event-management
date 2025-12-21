<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunOpV2ListServicesResponse extends \Google\Collection
{
  protected $collection_key = 'services';
  
  public $nextPageToken;
  protected $servicesType = GoogleCloudRunOpV2Service::class;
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


class_alias(GoogleCloudRunOpV2ListServicesResponse::class, 'Google_Service_CloudRun_GoogleCloudRunOpV2ListServicesResponse');
