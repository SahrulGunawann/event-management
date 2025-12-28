<?php


namespace Google\Service\DisplayVideo;

class NativeContentPositionAssignedTargetingOptionDetails extends \Google\Model
{
  
  public const CONTENT_POSITION_NATIVE_CONTENT_POSITION_UNSPECIFIED = 'NATIVE_CONTENT_POSITION_UNSPECIFIED';
  
  public const CONTENT_POSITION_NATIVE_CONTENT_POSITION_UNKNOWN = 'NATIVE_CONTENT_POSITION_UNKNOWN';
  
  public const CONTENT_POSITION_NATIVE_CONTENT_POSITION_IN_ARTICLE = 'NATIVE_CONTENT_POSITION_IN_ARTICLE';
  
  public const CONTENT_POSITION_NATIVE_CONTENT_POSITION_IN_FEED = 'NATIVE_CONTENT_POSITION_IN_FEED';
  
  public const CONTENT_POSITION_NATIVE_CONTENT_POSITION_PERIPHERAL = 'NATIVE_CONTENT_POSITION_PERIPHERAL';
  
  public const CONTENT_POSITION_NATIVE_CONTENT_POSITION_RECOMMENDATION = 'NATIVE_CONTENT_POSITION_RECOMMENDATION';
  
  public $contentPosition;

  
  public function setContentPosition($contentPosition)
  {
    $this->contentPosition = $contentPosition;
  }
  
  public function getContentPosition()
  {
    return $this->contentPosition;
  }
}


class_alias(NativeContentPositionAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_NativeContentPositionAssignedTargetingOptionDetails');
