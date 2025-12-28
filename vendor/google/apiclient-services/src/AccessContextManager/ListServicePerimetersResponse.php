<?php


namespace Google\Service\AccessContextManager;

class ListServicePerimetersResponse extends \Google\Collection
{
  protected $collection_key = 'servicePerimeters';
  
  public $nextPageToken;
  protected $servicePerimetersType = ServicePerimeter::class;
  protected $servicePerimetersDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setServicePerimeters($servicePerimeters)
  {
    $this->servicePerimeters = $servicePerimeters;
  }
  
  public function getServicePerimeters()
  {
    return $this->servicePerimeters;
  }
}


class_alias(ListServicePerimetersResponse::class, 'Google_Service_AccessContextManager_ListServicePerimetersResponse');
