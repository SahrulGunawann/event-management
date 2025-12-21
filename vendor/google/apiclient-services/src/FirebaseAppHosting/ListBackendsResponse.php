<?php


namespace Google\Service\FirebaseAppHosting;

class ListBackendsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $backendsType = Backend::class;
  protected $backendsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setBackends($backends)
  {
    $this->backends = $backends;
  }
  
  public function getBackends()
  {
    return $this->backends;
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


class_alias(ListBackendsResponse::class, 'Google_Service_FirebaseAppHosting_ListBackendsResponse');
