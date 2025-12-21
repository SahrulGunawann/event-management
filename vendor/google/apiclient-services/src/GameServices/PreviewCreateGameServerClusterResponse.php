<?php


namespace Google\Service\GameServices;

class PreviewCreateGameServerClusterResponse extends \Google\Model
{
  protected $clusterStateType = KubernetesClusterState::class;
  protected $clusterStateDataType = '';
  
  public $etag;
  protected $targetStateType = TargetState::class;
  protected $targetStateDataType = '';

  
  public function setClusterState(KubernetesClusterState $clusterState)
  {
    $this->clusterState = $clusterState;
  }
  
  public function getClusterState()
  {
    return $this->clusterState;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setTargetState(TargetState $targetState)
  {
    $this->targetState = $targetState;
  }
  
  public function getTargetState()
  {
    return $this->targetState;
  }
}


class_alias(PreviewCreateGameServerClusterResponse::class, 'Google_Service_GameServices_PreviewCreateGameServerClusterResponse');
