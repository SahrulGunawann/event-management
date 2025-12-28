<?php


namespace Google\Service\DisplayVideo;

class OnScreenPositionAssignedTargetingOptionDetails extends \Google\Model
{
  
  public const AD_TYPE_AD_TYPE_UNSPECIFIED = 'AD_TYPE_UNSPECIFIED';
  
  public const AD_TYPE_AD_TYPE_DISPLAY = 'AD_TYPE_DISPLAY';
  
  public const AD_TYPE_AD_TYPE_VIDEO = 'AD_TYPE_VIDEO';
  
  public const AD_TYPE_AD_TYPE_AUDIO = 'AD_TYPE_AUDIO';
  
  public const ON_SCREEN_POSITION_ON_SCREEN_POSITION_UNSPECIFIED = 'ON_SCREEN_POSITION_UNSPECIFIED';
  
  public const ON_SCREEN_POSITION_ON_SCREEN_POSITION_UNKNOWN = 'ON_SCREEN_POSITION_UNKNOWN';
  
  public const ON_SCREEN_POSITION_ON_SCREEN_POSITION_ABOVE_THE_FOLD = 'ON_SCREEN_POSITION_ABOVE_THE_FOLD';
  
  public const ON_SCREEN_POSITION_ON_SCREEN_POSITION_BELOW_THE_FOLD = 'ON_SCREEN_POSITION_BELOW_THE_FOLD';
  
  public $adType;
  
  public $onScreenPosition;
  
  public $targetingOptionId;

  
  public function setAdType($adType)
  {
    $this->adType = $adType;
  }
  
  public function getAdType()
  {
    return $this->adType;
  }
  
  public function setOnScreenPosition($onScreenPosition)
  {
    $this->onScreenPosition = $onScreenPosition;
  }
  
  public function getOnScreenPosition()
  {
    return $this->onScreenPosition;
  }
  
  public function setTargetingOptionId($targetingOptionId)
  {
    $this->targetingOptionId = $targetingOptionId;
  }
  
  public function getTargetingOptionId()
  {
    return $this->targetingOptionId;
  }
}


class_alias(OnScreenPositionAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_OnScreenPositionAssignedTargetingOptionDetails');
