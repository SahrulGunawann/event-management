<?php


namespace Google\Service\AccessContextManager;

class ListSupportedServicesResponse extends \Google\Collection
{
  protected $collection_key = 'supportedServices';
  
  public $nextPageToken;
  protected $supportedServicesType = SupportedService::class;
  protected $supportedServicesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSupportedServices($supportedServices)
  {
    $this->supportedServices = $supportedServices;
  }
  
  public function getSupportedServices()
  {
    return $this->supportedServices;
  }
}


class_alias(ListSupportedServicesResponse::class, 'Google_Service_AccessContextManager_ListSupportedServicesResponse');
