<?php


namespace Google\Service\SecurityCommandCenter;

class SetMuteRequest extends \Google\Model
{
  
  public const MUTE_MUTE_UNSPECIFIED = 'MUTE_UNSPECIFIED';
  
  public const MUTE_MUTED = 'MUTED';
  
  public const MUTE_UNMUTED = 'UNMUTED';
  
  public const MUTE_UNDEFINED = 'UNDEFINED';
  
  public $mute;

  
  public function setMute($mute)
  {
    $this->mute = $mute;
  }
  
  public function getMute()
  {
    return $this->mute;
  }
}


class_alias(SetMuteRequest::class, 'Google_Service_SecurityCommandCenter_SetMuteRequest');
