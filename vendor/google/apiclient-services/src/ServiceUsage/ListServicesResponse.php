<?php


namespace Google\Service\ServiceUsage;

class ListServicesResponse extends \Google\Collection
{
  protected $collection_key = 'services';
  
  public $nextPageToken;
  protected $servicesType = GoogleApiServiceusageV1Service::class;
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


class_alias(ListServicesResponse::class, 'Google_Service_ServiceUsage_ListServicesResponse');
