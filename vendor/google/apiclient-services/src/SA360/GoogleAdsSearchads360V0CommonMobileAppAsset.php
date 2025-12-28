<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonMobileAppAsset extends \Google\Model
{
  
  public const APP_STORE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const APP_STORE_UNKNOWN = 'UNKNOWN';
  
  public const APP_STORE_APPLE_APP_STORE = 'APPLE_APP_STORE';
  
  public const APP_STORE_GOOGLE_APP_STORE = 'GOOGLE_APP_STORE';
  
  public $appId;
  
  public $appStore;

  
  public function setAppId($appId)
  {
    $this->appId = $appId;
  }
  
  public function getAppId()
  {
    return $this->appId;
  }
  
  public function setAppStore($appStore)
  {
    $this->appStore = $appStore;
  }
  
  public function getAppStore()
  {
    return $this->appStore;
  }
}


class_alias(GoogleAdsSearchads360V0CommonMobileAppAsset::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonMobileAppAsset');
