<?php


namespace Google\Service\NetworkServices;

class ListHttpRoutesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $httpRoutesType = HttpRoute::class;
  protected $httpRoutesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setHttpRoutes($httpRoutes)
  {
    $this->httpRoutes = $httpRoutes;
  }
  
  public function getHttpRoutes()
  {
    return $this->httpRoutes;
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


class_alias(ListHttpRoutesResponse::class, 'Google_Service_NetworkServices_ListHttpRoutesResponse');
