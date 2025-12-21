<?php


namespace Google\Service\DisplayVideo;

class ContentDurationTargetingOptionDetails extends \Google\Model
{
  
  public const CONTENT_DURATION_CONTENT_DURATION_UNSPECIFIED = 'CONTENT_DURATION_UNSPECIFIED';
  
  public const CONTENT_DURATION_CONTENT_DURATION_UNKNOWN = 'CONTENT_DURATION_UNKNOWN';
  
  public const CONTENT_DURATION_CONTENT_DURATION_0_TO_1_MIN = 'CONTENT_DURATION_0_TO_1_MIN';
  
  public const CONTENT_DURATION_CONTENT_DURATION_1_TO_5_MIN = 'CONTENT_DURATION_1_TO_5_MIN';
  
  public const CONTENT_DURATION_CONTENT_DURATION_5_TO_15_MIN = 'CONTENT_DURATION_5_TO_15_MIN';
  
  public const CONTENT_DURATION_CONTENT_DURATION_15_TO_30_MIN = 'CONTENT_DURATION_15_TO_30_MIN';
  
  public const CONTENT_DURATION_CONTENT_DURATION_30_TO_60_MIN = 'CONTENT_DURATION_30_TO_60_MIN';
  
  public const CONTENT_DURATION_CONTENT_DURATION_OVER_60_MIN = 'CONTENT_DURATION_OVER_60_MIN';
  
  public $contentDuration;

  
  public function setContentDuration($contentDuration)
  {
    $this->contentDuration = $contentDuration;
  }
  
  public function getContentDuration()
  {
    return $this->contentDuration;
  }
}


class_alias(ContentDurationTargetingOptionDetails::class, 'Google_Service_DisplayVideo_ContentDurationTargetingOptionDetails');
