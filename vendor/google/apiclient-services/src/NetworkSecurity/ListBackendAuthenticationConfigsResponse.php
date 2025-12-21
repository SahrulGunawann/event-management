<?php


namespace Google\Service\NetworkSecurity;

class ListBackendAuthenticationConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $backendAuthenticationConfigsType = BackendAuthenticationConfig::class;
  protected $backendAuthenticationConfigsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setBackendAuthenticationConfigs($backendAuthenticationConfigs)
  {
    $this->backendAuthenticationConfigs = $backendAuthenticationConfigs;
  }
  
  public function getBackendAuthenticationConfigs()
  {
    return $this->backendAuthenticationConfigs;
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


class_alias(ListBackendAuthenticationConfigsResponse::class, 'Google_Service_NetworkSecurity_ListBackendAuthenticationConfigsResponse');
