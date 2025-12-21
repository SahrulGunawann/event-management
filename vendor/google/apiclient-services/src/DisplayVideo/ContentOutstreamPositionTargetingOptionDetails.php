<?php


namespace Google\Service\DisplayVideo;

class ContentOutstreamPositionTargetingOptionDetails extends \Google\Model
{
  
  public const CONTENT_OUTSTREAM_POSITION_CONTENT_OUTSTREAM_POSITION_UNSPECIFIED = 'CONTENT_OUTSTREAM_POSITION_UNSPECIFIED';
  
  public const CONTENT_OUTSTREAM_POSITION_CONTENT_OUTSTREAM_POSITION_UNKNOWN = 'CONTENT_OUTSTREAM_POSITION_UNKNOWN';
  
  public const CONTENT_OUTSTREAM_POSITION_CONTENT_OUTSTREAM_POSITION_IN_ARTICLE = 'CONTENT_OUTSTREAM_POSITION_IN_ARTICLE';
  
  public const CONTENT_OUTSTREAM_POSITION_CONTENT_OUTSTREAM_POSITION_IN_BANNER = 'CONTENT_OUTSTREAM_POSITION_IN_BANNER';
  
  public const CONTENT_OUTSTREAM_POSITION_CONTENT_OUTSTREAM_POSITION_IN_FEED = 'CONTENT_OUTSTREAM_POSITION_IN_FEED';
  
  public const CONTENT_OUTSTREAM_POSITION_CONTENT_OUTSTREAM_POSITION_INTERSTITIAL = 'CONTENT_OUTSTREAM_POSITION_INTERSTITIAL';
  
  public $contentOutstreamPosition;

  
  public function setContentOutstreamPosition($contentOutstreamPosition)
  {
    $this->contentOutstreamPosition = $contentOutstreamPosition;
  }
  
  public function getContentOutstreamPosition()
  {
    return $this->contentOutstreamPosition;
  }
}


class_alias(ContentOutstreamPositionTargetingOptionDetails::class, 'Google_Service_DisplayVideo_ContentOutstreamPositionTargetingOptionDetails');
