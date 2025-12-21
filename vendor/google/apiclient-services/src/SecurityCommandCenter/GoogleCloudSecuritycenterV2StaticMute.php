<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2StaticMute extends \Google\Model
{
  
  public const STATE_MUTE_UNSPECIFIED = 'MUTE_UNSPECIFIED';
  
  public const STATE_MUTED = 'MUTED';
  
  public const STATE_UNMUTED = 'UNMUTED';
  
  public const STATE_UNDEFINED = 'UNDEFINED';
  
  public $applyTime;
  
  public $state;

  
  public function setApplyTime($applyTime)
  {
    $this->applyTime = $applyTime;
  }
  
  public function getApplyTime()
  {
    return $this->applyTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleCloudSecuritycenterV2StaticMute::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2StaticMute');
