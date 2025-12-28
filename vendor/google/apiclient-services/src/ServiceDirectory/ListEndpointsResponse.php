<?php


namespace Google\Service\ServiceDirectory;

class ListEndpointsResponse extends \Google\Collection
{
  protected $collection_key = 'endpoints';
  protected $endpointsType = Endpoint::class;
  protected $endpointsDataType = 'array';
  
  public $nextPageToken;

  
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
}


class_alias(ListEndpointsResponse::class, 'Google_Service_ServiceDirectory_ListEndpointsResponse');
