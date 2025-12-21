<?php


namespace Google\Service\NetworkServices;

class ListTcpRoutesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $tcpRoutesType = TcpRoute::class;
  protected $tcpRoutesDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTcpRoutes($tcpRoutes)
  {
    $this->tcpRoutes = $tcpRoutes;
  }
  
  public function getTcpRoutes()
  {
    return $this->tcpRoutes;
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


class_alias(ListTcpRoutesResponse::class, 'Google_Service_NetworkServices_ListTcpRoutesResponse');
