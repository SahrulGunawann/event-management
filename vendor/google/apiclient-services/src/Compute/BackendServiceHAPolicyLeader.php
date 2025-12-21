<?php


namespace Google\Service\Compute;

class BackendServiceHAPolicyLeader extends \Google\Model
{
  
  public $backendGroup;
  protected $networkEndpointType = BackendServiceHAPolicyLeaderNetworkEndpoint::class;
  protected $networkEndpointDataType = '';

  
  public function setBackendGroup($backendGroup)
  {
    $this->backendGroup = $backendGroup;
  }
  
  public function getBackendGroup()
  {
    return $this->backendGroup;
  }
  
  public function setNetworkEndpoint(BackendServiceHAPolicyLeaderNetworkEndpoint $networkEndpoint)
  {
    $this->networkEndpoint = $networkEndpoint;
  }
  
  public function getNetworkEndpoint()
  {
    return $this->networkEndpoint;
  }
}


class_alias(BackendServiceHAPolicyLeader::class, 'Google_Service_Compute_BackendServiceHAPolicyLeader');
