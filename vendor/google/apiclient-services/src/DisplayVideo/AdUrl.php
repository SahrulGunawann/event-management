<?php


namespace Google\Service\DisplayVideo;

class AdUrl extends \Google\Model
{
  
  public const TYPE_AD_URL_TYPE_UNSPECIFIED = 'AD_URL_TYPE_UNSPECIFIED';
  
  public const TYPE_AD_URL_TYPE_BEACON_IMPRESSION = 'AD_URL_TYPE_BEACON_IMPRESSION';
  
  public const TYPE_AD_URL_TYPE_BEACON_EXPANDABLE_DCM_IMPRESSION = 'AD_URL_TYPE_BEACON_EXPANDABLE_DCM_IMPRESSION';
  
  public const TYPE_AD_URL_TYPE_BEACON_CLICK = 'AD_URL_TYPE_BEACON_CLICK';
  
  public const TYPE_AD_URL_TYPE_BEACON_SKIP = 'AD_URL_TYPE_BEACON_SKIP';
  
  public $type;
  
  public $url;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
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


class_alias(AdUrl::class, 'Google_Service_DisplayVideo_AdUrl');
