<?php


namespace Google\Service\DisplayVideo;

class ContentStreamTypeTargetingOptionDetails extends \Google\Model
{
  
  public const CONTENT_STREAM_TYPE_CONTENT_STREAM_TYPE_UNSPECIFIED = 'CONTENT_STREAM_TYPE_UNSPECIFIED';
  
  public const CONTENT_STREAM_TYPE_CONTENT_LIVE_STREAM = 'CONTENT_LIVE_STREAM';
  
  public const CONTENT_STREAM_TYPE_CONTENT_ON_DEMAND = 'CONTENT_ON_DEMAND';
  
  public $contentStreamType;

  
  public function setContentStreamType($contentStreamType)
  {
    $this->contentStreamType = $contentStreamType;
  }
  
  public function getContentStreamType()
  {
    return $this->contentStreamType;
  }
}


class_alias(ContentStreamTypeTargetingOptionDetails::class, 'Google_Service_DisplayVideo_ContentStreamTypeTargetingOptionDetails');
