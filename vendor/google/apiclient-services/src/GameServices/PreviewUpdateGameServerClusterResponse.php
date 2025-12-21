<?php


namespace Google\Service\GameServices;

class PreviewUpdateGameServerClusterResponse extends \Google\Model
{
  
  public $etag;
  protected $targetStateType = TargetState::class;
  protected $targetStateDataType = '';

  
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


class_alias(PreviewUpdateGameServerClusterResponse::class, 'Google_Service_GameServices_PreviewUpdateGameServerClusterResponse');
