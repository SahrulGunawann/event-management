<?php


namespace Google\Service\DisplayVideo;

class ContentInstreamPositionTargetingOptionDetails extends \Google\Model
{
  
  public const CONTENT_INSTREAM_POSITION_CONTENT_INSTREAM_POSITION_UNSPECIFIED = 'CONTENT_INSTREAM_POSITION_UNSPECIFIED';
  
  public const CONTENT_INSTREAM_POSITION_CONTENT_INSTREAM_POSITION_PRE_ROLL = 'CONTENT_INSTREAM_POSITION_PRE_ROLL';
  
  public const CONTENT_INSTREAM_POSITION_CONTENT_INSTREAM_POSITION_MID_ROLL = 'CONTENT_INSTREAM_POSITION_MID_ROLL';
  
  public const CONTENT_INSTREAM_POSITION_CONTENT_INSTREAM_POSITION_POST_ROLL = 'CONTENT_INSTREAM_POSITION_POST_ROLL';
  
  public const CONTENT_INSTREAM_POSITION_CONTENT_INSTREAM_POSITION_UNKNOWN = 'CONTENT_INSTREAM_POSITION_UNKNOWN';
  
  public $contentInstreamPosition;

  
  public function setContentInstreamPosition($contentInstreamPosition)
  {
    $this->contentInstreamPosition = $contentInstreamPosition;
  }
  
  public function getContentInstreamPosition()
  {
    return $this->contentInstreamPosition;
  }
}


class_alias(ContentInstreamPositionTargetingOptionDetails::class, 'Google_Service_DisplayVideo_ContentInstreamPositionTargetingOptionDetails');
