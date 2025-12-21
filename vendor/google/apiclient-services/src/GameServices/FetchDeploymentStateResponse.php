<?php


namespace Google\Service\GameServices;

class FetchDeploymentStateResponse extends \Google\Collection
{
  protected $collection_key = 'unavailable';
  protected $clusterStateType = DeployedClusterState::class;
  protected $clusterStateDataType = 'array';
  
  public $unavailable;

  
  public function setClusterState($clusterState)
  {
    $this->clusterState = $clusterState;
  }
  
  public function getClusterState()
  {
    return $this->clusterState;
  }
  
  public function setUnavailable($unavailable)
  {
    $this->unavailable = $unavailable;
  }
  
  public function getUnavailable()
  {
    return $this->unavailable;
  }
}


class_alias(FetchDeploymentStateResponse::class, 'Google_Service_GameServices_FetchDeploymentStateResponse');
