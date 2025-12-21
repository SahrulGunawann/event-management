<?php


namespace Google\Service\AndroidManagement;

class SoftwareInfo extends \Google\Model
{
  
  public $androidBuildNumber;
  
  public $androidBuildTime;
  
  public $androidDevicePolicyVersionCode;
  
  public $androidDevicePolicyVersionName;
  
  public $androidVersion;
  
  public $bootloaderVersion;
  
  public $deviceBuildSignature;
  
  public $deviceKernelVersion;
  
  public $primaryLanguageCode;
  
  public $securityPatchLevel;
  protected $systemUpdateInfoType = SystemUpdateInfo::class;
  protected $systemUpdateInfoDataType = '';

  
  public function setAndroidBuildNumber($androidBuildNumber)
  {
    $this->androidBuildNumber = $androidBuildNumber;
  }
  
  public function getAndroidBuildNumber()
  {
    return $this->androidBuildNumber;
  }
  
  public function setAndroidBuildTime($androidBuildTime)
  {
    $this->androidBuildTime = $androidBuildTime;
  }
  
  public function getAndroidBuildTime()
  {
    return $this->androidBuildTime;
  }
  
  public function setAndroidDevicePolicyVersionCode($androidDevicePolicyVersionCode)
  {
    $this->androidDevicePolicyVersionCode = $androidDevicePolicyVersionCode;
  }
  
  public function getAndroidDevicePolicyVersionCode()
  {
    return $this->androidDevicePolicyVersionCode;
  }
  
  public function setAndroidDevicePolicyVersionName($androidDevicePolicyVersionName)
  {
    $this->androidDevicePolicyVersionName = $androidDevicePolicyVersionName;
  }
  
  public function getAndroidDevicePolicyVersionName()
  {
    return $this->androidDevicePolicyVersionName;
  }
  
  public function setAndroidVersion($androidVersion)
  {
    $this->androidVersion = $androidVersion;
  }
  
  public function getAndroidVersion()
  {
    return $this->androidVersion;
  }
  
  public function setBootloaderVersion($bootloaderVersion)
  {
    $this->bootloaderVersion = $bootloaderVersion;
  }
  
  public function getBootloaderVersion()
  {
    return $this->bootloaderVersion;
  }
  
  public function setDeviceBuildSignature($deviceBuildSignature)
  {
    $this->deviceBuildSignature = $deviceBuildSignature;
  }
  
  public function getDeviceBuildSignature()
  {
    return $this->deviceBuildSignature;
  }
  
  public function setDeviceKernelVersion($deviceKernelVersion)
  {
    $this->deviceKernelVersion = $deviceKernelVersion;
  }
  
  public function getDeviceKernelVersion()
  {
    return $this->deviceKernelVersion;
  }
  
  public function setPrimaryLanguageCode($primaryLanguageCode)
  {
    $this->primaryLanguageCode = $primaryLanguageCode;
  }
  
  public function getPrimaryLanguageCode()
  {
    return $this->primaryLanguageCode;
  }
  
  public function setSecurityPatchLevel($securityPatchLevel)
  {
    $this->securityPatchLevel = $securityPatchLevel;
  }
  
  public function getSecurityPatchLevel()
  {
    return $this->securityPatchLevel;
  }
  
  public function setSystemUpdateInfo(SystemUpdateInfo $systemUpdateInfo)
  {
    $this->systemUpdateInfo = $systemUpdateInfo;
  }
  
  public function getSystemUpdateInfo()
  {
    return $this->systemUpdateInfo;
  }
}


class_alias(SoftwareInfo::class, 'Google_Service_AndroidManagement_SoftwareInfo');
