<?php


namespace Google\Service\DisplayVideo;

class AppAssignedTargetingOptionDetails extends \Google\Model
{
  
  public const APP_PLATFORM_APP_PLATFORM_UNSPECIFIED = 'APP_PLATFORM_UNSPECIFIED';
  
  public const APP_PLATFORM_APP_PLATFORM_IOS = 'APP_PLATFORM_IOS';
  
  public const APP_PLATFORM_APP_PLATFORM_ANDROID = 'APP_PLATFORM_ANDROID';
  
  public const APP_PLATFORM_APP_PLATFORM_ROKU = 'APP_PLATFORM_ROKU';
  
  public const APP_PLATFORM_APP_PLATFORM_AMAZON_FIRETV = 'APP_PLATFORM_AMAZON_FIRETV';
  
  public const APP_PLATFORM_APP_PLATFORM_PLAYSTATION = 'APP_PLATFORM_PLAYSTATION';
  
  public const APP_PLATFORM_APP_PLATFORM_APPLE_TV = 'APP_PLATFORM_APPLE_TV';
  
  public const APP_PLATFORM_APP_PLATFORM_XBOX = 'APP_PLATFORM_XBOX';
  
  public const APP_PLATFORM_APP_PLATFORM_SAMSUNG_TV = 'APP_PLATFORM_SAMSUNG_TV';
  
  public const APP_PLATFORM_APP_PLATFORM_ANDROID_TV = 'APP_PLATFORM_ANDROID_TV';
  
  public const APP_PLATFORM_APP_PLATFORM_GENERIC_CTV = 'APP_PLATFORM_GENERIC_CTV';
  
  public const APP_PLATFORM_APP_PLATFORM_LG_TV = 'APP_PLATFORM_LG_TV';
  
  public const APP_PLATFORM_APP_PLATFORM_VIZIO_TV = 'APP_PLATFORM_VIZIO_TV';
  
  public const APP_PLATFORM_APP_PLATFORM_VIDAA = 'APP_PLATFORM_VIDAA';
  
  public $appId;
  
  public $appPlatform;
  
  public $displayName;
  
  public $negative;

  
  public function setAppId($appId)
  {
    $this->appId = $appId;
  }
  
  public function getAppId()
  {
    return $this->appId;
  }
  
  public function setAppPlatform($appPlatform)
  {
    $this->appPlatform = $appPlatform;
  }
  
  public function getAppPlatform()
  {
    return $this->appPlatform;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setNegative($negative)
  {
    $this->negative = $negative;
  }
  
  public function getNegative()
  {
    return $this->negative;
  }
}


class_alias(AppAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_AppAssignedTargetingOptionDetails');
