<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1SdkVersion extends \Google\Model
{
  
  public const SDK_SUPPORT_STATUS_UNKNOWN = 'UNKNOWN';
  
  public const SDK_SUPPORT_STATUS_SUPPORTED = 'SUPPORTED';
  
  public const SDK_SUPPORT_STATUS_STALE = 'STALE';
  
  public const SDK_SUPPORT_STATUS_DEPRECATED = 'DEPRECATED';
  
  public const SDK_SUPPORT_STATUS_UNSUPPORTED = 'UNSUPPORTED';
  
  public $sdkSupportStatus;
  
  public $version;
  
  public $versionDisplayName;

  
  public function setSdkSupportStatus($sdkSupportStatus)
  {
    $this->sdkSupportStatus = $sdkSupportStatus;
  }
  
  public function getSdkSupportStatus()
  {
    return $this->sdkSupportStatus;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
  
  public function setVersionDisplayName($versionDisplayName)
  {
    $this->versionDisplayName = $versionDisplayName;
  }
  
  public function getVersionDisplayName()
  {
    return $this->versionDisplayName;
  }
}


class_alias(GoogleCloudDatapipelinesV1SdkVersion::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1SdkVersion');
