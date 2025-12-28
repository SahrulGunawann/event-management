<?php


namespace Google\Service\VersionHistory;

class Platform extends \Google\Model
{
  public const PLATFORM_TYPE_PLATFORM_TYPE_UNSPECIFIED = 'PLATFORM_TYPE_UNSPECIFIED';
  
  public const PLATFORM_TYPE_WIN = 'WIN';
  
  public const PLATFORM_TYPE_WIN64 = 'WIN64';
  
  public const PLATFORM_TYPE_MAC = 'MAC';
  
  public const PLATFORM_TYPE_LINUX = 'LINUX';
  
  public const PLATFORM_TYPE_ANDROID = 'ANDROID';
  
  public const PLATFORM_TYPE_WEBVIEW = 'WEBVIEW';
  
  public const PLATFORM_TYPE_IOS = 'IOS';
  public const PLATFORM_TYPE_ALL = 'ALL';
  
  public const PLATFORM_TYPE_MAC_ARM64 = 'MAC_ARM64';
  
  public const PLATFORM_TYPE_LACROS = 'LACROS';
  
  public const PLATFORM_TYPE_LACROS_ARM32 = 'LACROS_ARM32';
  
  public const PLATFORM_TYPE_CHROMEOS = 'CHROMEOS';
  
  public const PLATFORM_TYPE_LACROS_ARM64 = 'LACROS_ARM64';
  
  public const PLATFORM_TYPE_FUCHSIA = 'FUCHSIA';
  
  public const PLATFORM_TYPE_WIN_ARM64 = 'WIN_ARM64';
  
  public $name;
  
  public $platformType;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPlatformType($platformType)
  {
    $this->platformType = $platformType;
  }
  
  public function getPlatformType()
  {
    return $this->platformType;
  }
}


class_alias(Platform::class, 'Google_Service_VersionHistory_Platform');
