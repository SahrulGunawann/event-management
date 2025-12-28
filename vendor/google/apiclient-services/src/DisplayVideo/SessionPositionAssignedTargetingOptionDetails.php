<?php


namespace Google\Service\DisplayVideo;

class SessionPositionAssignedTargetingOptionDetails extends \Google\Model
{
  
  public const SESSION_POSITION_SESSION_POSITION_UNSPECIFIED = 'SESSION_POSITION_UNSPECIFIED';
  
  public const SESSION_POSITION_SESSION_POSITION_FIRST_IMPRESSION = 'SESSION_POSITION_FIRST_IMPRESSION';
  
  public $sessionPosition;

  
  public function setSessionPosition($sessionPosition)
  {
    $this->sessionPosition = $sessionPosition;
  }
  
  public function getSessionPosition()
  {
    return $this->sessionPosition;
  }
}


class_alias(SessionPositionAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_SessionPositionAssignedTargetingOptionDetails');
