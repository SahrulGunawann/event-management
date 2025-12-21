<?php


namespace Google\Service\DisplayVideo;

class MobileApp extends \Google\Model
{
  
  public const PLATFORM_PLATFORM_UNSPECIFIED = 'PLATFORM_UNSPECIFIED';
  
  public const PLATFORM_IOS = 'IOS';
  
  public const PLATFORM_ANDROID = 'ANDROID';
  
  public $appId;
  
  public $displayName;
  
  public $platform;
  
  public $publisher;

  
  public function setAppId($appId)
  {
    $this->appId = $appId;
  }
  
  public function getAppId()
  {
    return $this->appId;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setPlatform($platform)
  {
    $this->platform = $platform;
  }
  
  public function getPlatform()
  {
    return $this->platform;
  }
  
  public function setPublisher($publisher)
  {
    $this->publisher = $publisher;
  }
  
  public function getPublisher()
  {
    return $this->publisher;
  }
}


class_alias(MobileApp::class, 'Google_Service_DisplayVideo_MobileApp');
