<?php


namespace Google\Service\Dataflow;

class SdkVersion extends \Google\Collection
{
  
  public const SDK_SUPPORT_STATUS_UNKNOWN = 'UNKNOWN';
  
  public const SDK_SUPPORT_STATUS_SUPPORTED = 'SUPPORTED';
  
  public const SDK_SUPPORT_STATUS_STALE = 'STALE';
  
  public const SDK_SUPPORT_STATUS_DEPRECATED = 'DEPRECATED';
  
  public const SDK_SUPPORT_STATUS_UNSUPPORTED = 'UNSUPPORTED';
  protected $collection_key = 'bugs';
  protected $bugsType = SdkBug::class;
  protected $bugsDataType = 'array';
  
  public $sdkSupportStatus;
  
  public $version;
  
  public $versionDisplayName;

  
  public function setBugs($bugs)
  {
    $this->bugs = $bugs;
  }
  
  public function getBugs()
  {
    return $this->bugs;
  }
  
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


class_alias(SdkVersion::class, 'Google_Service_Dataflow_SdkVersion');
