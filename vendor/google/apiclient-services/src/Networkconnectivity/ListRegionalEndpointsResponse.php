<?php


namespace Google\Service\Networkconnectivity;

class ListRegionalEndpointsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $regionalEndpointsType = RegionalEndpoint::class;
  protected $regionalEndpointsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRegionalEndpoints($regionalEndpoints)
  {
    $this->regionalEndpoints = $regionalEndpoints;
  }
  
  public function getRegionalEndpoints()
  {
    return $this->regionalEndpoints;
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


class_alias(ListRegionalEndpointsResponse::class, 'Google_Service_Networkconnectivity_ListRegionalEndpointsResponse');
