<?php


namespace Google\Service\DisplayVideo;

class ContentOutstreamPositionAssignedTargetingOptionDetails extends \Google\Model
{
  
  public const AD_TYPE_AD_TYPE_UNSPECIFIED = 'AD_TYPE_UNSPECIFIED';
  
  public const AD_TYPE_AD_TYPE_DISPLAY = 'AD_TYPE_DISPLAY';
  
  public const AD_TYPE_AD_TYPE_VIDEO = 'AD_TYPE_VIDEO';
  
  public const AD_TYPE_AD_TYPE_AUDIO = 'AD_TYPE_AUDIO';
  
  public const CONTENT_OUTSTREAM_POSITION_CONTENT_OUTSTREAM_POSITION_UNSPECIFIED = 'CONTENT_OUTSTREAM_POSITION_UNSPECIFIED';
  
  public const CONTENT_OUTSTREAM_POSITION_CONTENT_OUTSTREAM_POSITION_UNKNOWN = 'CONTENT_OUTSTREAM_POSITION_UNKNOWN';
  
  public const CONTENT_OUTSTREAM_POSITION_CONTENT_OUTSTREAM_POSITION_IN_ARTICLE = 'CONTENT_OUTSTREAM_POSITION_IN_ARTICLE';
  
  public const CONTENT_OUTSTREAM_POSITION_CONTENT_OUTSTREAM_POSITION_IN_BANNER = 'CONTENT_OUTSTREAM_POSITION_IN_BANNER';
  
  public const CONTENT_OUTSTREAM_POSITION_CONTENT_OUTSTREAM_POSITION_IN_FEED = 'CONTENT_OUTSTREAM_POSITION_IN_FEED';
  
  public const CONTENT_OUTSTREAM_POSITION_CONTENT_OUTSTREAM_POSITION_INTERSTITIAL = 'CONTENT_OUTSTREAM_POSITION_INTERSTITIAL';
  
  public $adType;
  
  public $contentOutstreamPosition;

  
  public function setAdType($adType)
  {
    $this->adType = $adType;
  }
  
  public function getAdType()
  {
    return $this->adType;
  }
  
  public function setContentOutstreamPosition($contentOutstreamPosition)
  {
    $this->contentOutstreamPosition = $contentOutstreamPosition;
  }
  
  public function getContentOutstreamPosition()
  {
    return $this->contentOutstreamPosition;
  }
}


class_alias(ContentOutstreamPositionAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_ContentOutstreamPositionAssignedTargetingOptionDetails');
