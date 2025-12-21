<?php


namespace Google\Service\DisplayVideo;

class OnScreenPositionTargetingOptionDetails extends \Google\Model
{
  
  public const ON_SCREEN_POSITION_ON_SCREEN_POSITION_UNSPECIFIED = 'ON_SCREEN_POSITION_UNSPECIFIED';
  
  public const ON_SCREEN_POSITION_ON_SCREEN_POSITION_UNKNOWN = 'ON_SCREEN_POSITION_UNKNOWN';
  
  public const ON_SCREEN_POSITION_ON_SCREEN_POSITION_ABOVE_THE_FOLD = 'ON_SCREEN_POSITION_ABOVE_THE_FOLD';
  
  public const ON_SCREEN_POSITION_ON_SCREEN_POSITION_BELOW_THE_FOLD = 'ON_SCREEN_POSITION_BELOW_THE_FOLD';
  
  public $onScreenPosition;

  
  public function setOnScreenPosition($onScreenPosition)
  {
    $this->onScreenPosition = $onScreenPosition;
  }
  
  public function getOnScreenPosition()
  {
    return $this->onScreenPosition;
  }
}


class_alias(OnScreenPositionTargetingOptionDetails::class, 'Google_Service_DisplayVideo_OnScreenPositionTargetingOptionDetails');
