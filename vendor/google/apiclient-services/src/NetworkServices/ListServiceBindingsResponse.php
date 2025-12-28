<?php


namespace Google\Service\NetworkServices;

class ListServiceBindingsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $serviceBindingsType = ServiceBinding::class;
  protected $serviceBindingsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setServiceBindings($serviceBindings)
  {
    $this->serviceBindings = $serviceBindings;
  }
  
  public function getServiceBindings()
  {
    return $this->serviceBindings;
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


class_alias(ListServiceBindingsResponse::class, 'Google_Service_NetworkServices_ListServiceBindingsResponse');
