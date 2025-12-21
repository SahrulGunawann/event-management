<?php


namespace Google\Service\NetworkSecurity;

class ListServerTlsPoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $serverTlsPoliciesType = ServerTlsPolicy::class;
  protected $serverTlsPoliciesDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setServerTlsPolicies($serverTlsPolicies)
  {
    $this->serverTlsPolicies = $serverTlsPolicies;
  }
  
  public function getServerTlsPolicies()
  {
    return $this->serverTlsPolicies;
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


class_alias(ListServerTlsPoliciesResponse::class, 'Google_Service_NetworkSecurity_ListServerTlsPoliciesResponse');
