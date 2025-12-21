<?php


namespace Google\Service\CloudAsset;

class GoogleIdentityAccesscontextmanagerV1OsConstraint extends \Google\Model
{
  
  public const OS_TYPE_OS_UNSPECIFIED = 'OS_UNSPECIFIED';
  
  public const OS_TYPE_DESKTOP_MAC = 'DESKTOP_MAC';
  
  public const OS_TYPE_DESKTOP_WINDOWS = 'DESKTOP_WINDOWS';
  
  public const OS_TYPE_DESKTOP_LINUX = 'DESKTOP_LINUX';
  
  public const OS_TYPE_DESKTOP_CHROME_OS = 'DESKTOP_CHROME_OS';
  
  public const OS_TYPE_ANDROID = 'ANDROID';
  
  public const OS_TYPE_IOS = 'IOS';
  
  public $minimumVersion;
  
  public $osType;
  
  public $requireVerifiedChromeOs;

  
  public function setMinimumVersion($minimumVersion)
  {
    $this->minimumVersion = $minimumVersion;
  }
  
  public function getMinimumVersion()
  {
    return $this->minimumVersion;
  }
  
  public function setOsType($osType)
  {
    $this->osType = $osType;
  }
  
  public function getOsType()
  {
    return $this->osType;
  }
  
  public function setRequireVerifiedChromeOs($requireVerifiedChromeOs)
  {
    $this->requireVerifiedChromeOs = $requireVerifiedChromeOs;
  }
  
  public function getRequireVerifiedChromeOs()
  {
    return $this->requireVerifiedChromeOs;
  }
}


class_alias(GoogleIdentityAccesscontextmanagerV1OsConstraint::class, 'Google_Service_CloudAsset_GoogleIdentityAccesscontextmanagerV1OsConstraint');
