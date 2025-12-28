<?php


namespace Google\Service\IDS;

class ListEndpointsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $endpointsType = Endpoint::class;
  protected $endpointsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setEndpoints($endpoints)
  {
    $this->endpoints = $endpoints;
  }
  
  public function getEndpoints()
  {
    return $this->endpoints;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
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


class_alias(ListEndpointsResponse::class, 'Google_Service_IDS_ListEndpointsResponse');
