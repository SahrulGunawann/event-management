<?php


namespace Google\Service\Dfareporting;

class ThirdPartyTrackingUrl extends \Google\Model
{
  
  public const THIRD_PARTY_URL_TYPE_IMPRESSION = 'IMPRESSION';
  
  public const THIRD_PARTY_URL_TYPE_CLICK_TRACKING = 'CLICK_TRACKING';
  
  public const THIRD_PARTY_URL_TYPE_VIDEO_START = 'VIDEO_START';
  
  public const THIRD_PARTY_URL_TYPE_VIDEO_FIRST_QUARTILE = 'VIDEO_FIRST_QUARTILE';
  
  public const THIRD_PARTY_URL_TYPE_VIDEO_MIDPOINT = 'VIDEO_MIDPOINT';
  
  public const THIRD_PARTY_URL_TYPE_VIDEO_THIRD_QUARTILE = 'VIDEO_THIRD_QUARTILE';
  
  public const THIRD_PARTY_URL_TYPE_VIDEO_COMPLETE = 'VIDEO_COMPLETE';
  
  public const THIRD_PARTY_URL_TYPE_VIDEO_MUTE = 'VIDEO_MUTE';
  
  public const THIRD_PARTY_URL_TYPE_VIDEO_PAUSE = 'VIDEO_PAUSE';
  
  public const THIRD_PARTY_URL_TYPE_VIDEO_REWIND = 'VIDEO_REWIND';
  
  public const THIRD_PARTY_URL_TYPE_VIDEO_FULLSCREEN = 'VIDEO_FULLSCREEN';
  
  public const THIRD_PARTY_URL_TYPE_VIDEO_STOP = 'VIDEO_STOP';
  
  public const THIRD_PARTY_URL_TYPE_VIDEO_CUSTOM = 'VIDEO_CUSTOM';
  
  public const THIRD_PARTY_URL_TYPE_SURVEY = 'SURVEY';
  
  public const THIRD_PARTY_URL_TYPE_RICH_MEDIA_IMPRESSION = 'RICH_MEDIA_IMPRESSION';
  
  public const THIRD_PARTY_URL_TYPE_RICH_MEDIA_RM_IMPRESSION = 'RICH_MEDIA_RM_IMPRESSION';
  
  public const THIRD_PARTY_URL_TYPE_RICH_MEDIA_BACKUP_IMPRESSION = 'RICH_MEDIA_BACKUP_IMPRESSION';
  
  public const THIRD_PARTY_URL_TYPE_VIDEO_SKIP = 'VIDEO_SKIP';
  
  public const THIRD_PARTY_URL_TYPE_VIDEO_PROGRESS = 'VIDEO_PROGRESS';
  
  public $thirdPartyUrlType;
  
  public $url;

  
  public function setThirdPartyUrlType($thirdPartyUrlType)
  {
    $this->thirdPartyUrlType = $thirdPartyUrlType;
  }
  
  public function getThirdPartyUrlType()
  {
    return $this->thirdPartyUrlType;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(ThirdPartyTrackingUrl::class, 'Google_Service_Dfareporting_ThirdPartyTrackingUrl');
