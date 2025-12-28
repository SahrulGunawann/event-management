<?php


namespace Google\Service\DisplayVideo;

class ContentInstreamPositionAssignedTargetingOptionDetails extends \Google\Model
{
  
  public const AD_TYPE_AD_TYPE_UNSPECIFIED = 'AD_TYPE_UNSPECIFIED';
  
  public const AD_TYPE_AD_TYPE_DISPLAY = 'AD_TYPE_DISPLAY';
  
  public const AD_TYPE_AD_TYPE_VIDEO = 'AD_TYPE_VIDEO';
  
  public const AD_TYPE_AD_TYPE_AUDIO = 'AD_TYPE_AUDIO';
  
  public const CONTENT_INSTREAM_POSITION_CONTENT_INSTREAM_POSITION_UNSPECIFIED = 'CONTENT_INSTREAM_POSITION_UNSPECIFIED';
  
  public const CONTENT_INSTREAM_POSITION_CONTENT_INSTREAM_POSITION_PRE_ROLL = 'CONTENT_INSTREAM_POSITION_PRE_ROLL';
  
  public const CONTENT_INSTREAM_POSITION_CONTENT_INSTREAM_POSITION_MID_ROLL = 'CONTENT_INSTREAM_POSITION_MID_ROLL';
  
  public const CONTENT_INSTREAM_POSITION_CONTENT_INSTREAM_POSITION_POST_ROLL = 'CONTENT_INSTREAM_POSITION_POST_ROLL';
  
  public const CONTENT_INSTREAM_POSITION_CONTENT_INSTREAM_POSITION_UNKNOWN = 'CONTENT_INSTREAM_POSITION_UNKNOWN';
  
  public $adType;
  
  public $contentInstreamPosition;

  
  public function setAdType($adType)
  {
    $this->adType = $adType;
  }
  
  public function getAdType()
  {
    return $this->adType;
  }
  
  public function setContentInstreamPosition($contentInstreamPosition)
  {
    $this->contentInstreamPosition = $contentInstreamPosition;
  }
  
  public function getContentInstreamPosition()
  {
    return $this->contentInstreamPosition;
  }
}


class_alias(ContentInstreamPositionAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_ContentInstreamPositionAssignedTargetingOptionDetails');
