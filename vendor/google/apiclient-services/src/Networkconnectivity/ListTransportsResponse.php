<?php


namespace Google\Service\Networkconnectivity;

class ListTransportsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $transportsType = Transport::class;
  protected $transportsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTransports($transports)
  {
    $this->transports = $transports;
  }
  
  public function getTransports()
  {
    return $this->transports;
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


class_alias(ListTransportsResponse::class, 'Google_Service_Networkconnectivity_ListTransportsResponse');
