<?php


namespace Google\Service\GameServices;

class PreviewRealmUpdateResponse extends \Google\Model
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


class_alias(PreviewRealmUpdateResponse::class, 'Google_Service_GameServices_PreviewRealmUpdateResponse');
