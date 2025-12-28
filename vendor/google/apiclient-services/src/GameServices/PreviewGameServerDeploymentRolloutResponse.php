<?php


namespace Google\Service\GameServices;

class PreviewGameServerDeploymentRolloutResponse extends \Google\Collection
{
  protected $collection_key = 'unavailable';
  
  public $etag;
  protected $targetStateType = TargetState::class;
  protected $targetStateDataType = '';
  
  public $unavailable;

  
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
  
  public function setUnavailable($unavailable)
  {
    $this->unavailable = $unavailable;
  }
  
  public function getUnavailable()
  {
    return $this->unavailable;
  }
}


class_alias(PreviewGameServerDeploymentRolloutResponse::class, 'Google_Service_GameServices_PreviewGameServerDeploymentRolloutResponse');
