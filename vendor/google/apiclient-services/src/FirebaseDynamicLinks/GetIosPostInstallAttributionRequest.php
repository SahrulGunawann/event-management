<?php


namespace Google\Service\FirebaseDynamicLinks;

class GetIosPostInstallAttributionRequest extends \Google\Model
{
  
  public const RETRIEVAL_METHOD_UNKNOWN_PAYLOAD_RETRIEVAL_METHOD = 'UNKNOWN_PAYLOAD_RETRIEVAL_METHOD';
  
  public const RETRIEVAL_METHOD_IMPLICIT_WEAK_MATCH = 'IMPLICIT_WEAK_MATCH';
  
  public const RETRIEVAL_METHOD_EXPLICIT_WEAK_MATCH = 'EXPLICIT_WEAK_MATCH';
  
  public const RETRIEVAL_METHOD_EXPLICIT_STRONG_AFTER_WEAK_MATCH = 'EXPLICIT_STRONG_AFTER_WEAK_MATCH';
  
  public const VISUAL_STYLE_UNKNOWN_VISUAL_STYLE = 'UNKNOWN_VISUAL_STYLE';
  
  public const VISUAL_STYLE_DEFAULT_STYLE = 'DEFAULT_STYLE';
  
  public const VISUAL_STYLE_CUSTOM_STYLE = 'CUSTOM_STYLE';
  
  public $appInstallationTime;
  
  public $bundleId;
  protected $deviceType = DeviceInfo::class;
  protected $deviceDataType = '';
  
  public $iosVersion;
  
  public $retrievalMethod;
  
  public $sdkVersion;
  
  public $uniqueMatchLinkToCheck;
  
  public $visualStyle;

  
  public function setAppInstallationTime($appInstallationTime)
  {
    $this->appInstallationTime = $appInstallationTime;
  }
  
  public function getAppInstallationTime()
  {
    return $this->appInstallationTime;
  }
  
  public function setBundleId($bundleId)
  {
    $this->bundleId = $bundleId;
  }
  
  public function getBundleId()
  {
    return $this->bundleId;
  }
  
  public function setDevice(DeviceInfo $device)
  {
    $this->device = $device;
  }
  
  public function getDevice()
  {
    return $this->device;
  }
  
  public function setIosVersion($iosVersion)
  {
    $this->iosVersion = $iosVersion;
  }
  
  public function getIosVersion()
  {
    return $this->iosVersion;
  }
  
  public function setRetrievalMethod($retrievalMethod)
  {
    $this->retrievalMethod = $retrievalMethod;
  }
  
  public function getRetrievalMethod()
  {
    return $this->retrievalMethod;
  }
  
  public function setSdkVersion($sdkVersion)
  {
    $this->sdkVersion = $sdkVersion;
  }
  
  public function getSdkVersion()
  {
    return $this->sdkVersion;
  }
  
  public function setUniqueMatchLinkToCheck($uniqueMatchLinkToCheck)
  {
    $this->uniqueMatchLinkToCheck = $uniqueMatchLinkToCheck;
  }
  
  public function getUniqueMatchLinkToCheck()
  {
    return $this->uniqueMatchLinkToCheck;
  }
  
  public function setVisualStyle($visualStyle)
  {
    $this->visualStyle = $visualStyle;
  }
  
  public function getVisualStyle()
  {
    return $this->visualStyle;
  }
}


class_alias(GetIosPostInstallAttributionRequest::class, 'Google_Service_FirebaseDynamicLinks_GetIosPostInstallAttributionRequest');
