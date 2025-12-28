<?php


namespace Google\Service\HangoutsChat;

class AccessSettings extends \Google\Model
{
  
  public const ACCESS_STATE_ACCESS_STATE_UNSPECIFIED = 'ACCESS_STATE_UNSPECIFIED';
  
  public const ACCESS_STATE_PRIVATE = 'PRIVATE';
  
  public const ACCESS_STATE_DISCOVERABLE = 'DISCOVERABLE';
  
  public $accessState;
  
  public $audience;

  
  public function setAccessState($accessState)
  {
    $this->accessState = $accessState;
  }
  
  public function getAccessState()
  {
    return $this->accessState;
  }
  
  public function setAudience($audience)
  {
    $this->audience = $audience;
  }
  
  public function getAudience()
  {
    return $this->audience;
  }
}


class_alias(AccessSettings::class, 'Google_Service_HangoutsChat_AccessSettings');
