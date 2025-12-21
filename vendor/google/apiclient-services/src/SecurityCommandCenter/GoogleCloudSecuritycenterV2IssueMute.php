<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2IssueMute extends \Google\Model
{
  
  public const MUTE_STATE_MUTE_STATE_UNSPECIFIED = 'MUTE_STATE_UNSPECIFIED';
  
  public const MUTE_STATE_NOT_MUTED = 'NOT_MUTED';
  
  public const MUTE_STATE_MUTED = 'MUTED';
  
  public $muteInitiator;
  
  public $muteReason;
  
  public $muteState;
  
  public $muteUpdateTime;

  
  public function setMuteInitiator($muteInitiator)
  {
    $this->muteInitiator = $muteInitiator;
  }
  
  public function getMuteInitiator()
  {
    return $this->muteInitiator;
  }
  
  public function setMuteReason($muteReason)
  {
    $this->muteReason = $muteReason;
  }
  
  public function getMuteReason()
  {
    return $this->muteReason;
  }
  
  public function setMuteState($muteState)
  {
    $this->muteState = $muteState;
  }
  
  public function getMuteState()
  {
    return $this->muteState;
  }
  
  public function setMuteUpdateTime($muteUpdateTime)
  {
    $this->muteUpdateTime = $muteUpdateTime;
  }
  
  public function getMuteUpdateTime()
  {
    return $this->muteUpdateTime;
  }
}


class_alias(GoogleCloudSecuritycenterV2IssueMute::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2IssueMute');
