<?php


namespace Google\Service\DataprocMetastore;

class GoogleCloudMetastoreV2ListServicesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $servicesType = GoogleCloudMetastoreV2Service::class;
  protected $servicesDataType = 'array';
  
  public $unreachable;

  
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
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(GoogleCloudMetastoreV2ListServicesResponse::class, 'Google_Service_DataprocMetastore_GoogleCloudMetastoreV2ListServicesResponse');
