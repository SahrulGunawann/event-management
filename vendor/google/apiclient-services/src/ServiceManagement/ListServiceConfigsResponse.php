<?php


namespace Google\Service\ServiceManagement;

class ListServiceConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'serviceConfigs';
  
  public $nextPageToken;
  protected $serviceConfigsType = Service::class;
  protected $serviceConfigsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setServiceConfigs($serviceConfigs)
  {
    $this->serviceConfigs = $serviceConfigs;
  }
  
  public function getServiceConfigs()
  {
    return $this->serviceConfigs;
  }
}


class_alias(ListServiceConfigsResponse::class, 'Google_Service_ServiceManagement_ListServiceConfigsResponse');
