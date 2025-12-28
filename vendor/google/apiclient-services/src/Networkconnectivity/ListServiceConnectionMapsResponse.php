<?php


namespace Google\Service\Networkconnectivity;

class ListServiceConnectionMapsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $serviceConnectionMapsType = ServiceConnectionMap::class;
  protected $serviceConnectionMapsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setServiceConnectionMaps($serviceConnectionMaps)
  {
    $this->serviceConnectionMaps = $serviceConnectionMaps;
  }
  
  public function getServiceConnectionMaps()
  {
    return $this->serviceConnectionMaps;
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


class_alias(ListServiceConnectionMapsResponse::class, 'Google_Service_Networkconnectivity_ListServiceConnectionMapsResponse');
