<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonFinalAppUrl extends \Google\Model
{
  
  public const OS_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const OS_TYPE_UNKNOWN = 'UNKNOWN';
  
  public const OS_TYPE_IOS = 'IOS';
  
  public const OS_TYPE_ANDROID = 'ANDROID';
  
  public $osType;
  
  public $url;

  
  public function setOsType($osType)
  {
    $this->osType = $osType;
  }
  
  public function getOsType()
  {
    return $this->osType;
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


class_alias(GoogleAdsSearchads360V0CommonFinalAppUrl::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonFinalAppUrl');
