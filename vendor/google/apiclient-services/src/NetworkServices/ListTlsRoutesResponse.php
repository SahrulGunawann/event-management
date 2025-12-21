<?php


namespace Google\Service\NetworkServices;

class ListTlsRoutesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $tlsRoutesType = TlsRoute::class;
  protected $tlsRoutesDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTlsRoutes($tlsRoutes)
  {
    $this->tlsRoutes = $tlsRoutes;
  }
  
  public function getTlsRoutes()
  {
    return $this->tlsRoutes;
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


class_alias(ListTlsRoutesResponse::class, 'Google_Service_NetworkServices_ListTlsRoutesResponse');
