<?php


namespace Google\Service\GKEOnPrem;

class VmwarePlatformConfig extends \Google\Collection
{
  protected $collection_key = 'bundles';
  protected $bundlesType = VmwareBundleConfig::class;
  protected $bundlesDataType = 'array';
  
  public $platformVersion;
  
  public $requiredPlatformVersion;
  protected $statusType = ResourceStatus::class;
  protected $statusDataType = '';

  
  public function setBundles($bundles)
  {
    $this->bundles = $bundles;
  }
  
  public function getBundles()
  {
    return $this->bundles;
  }
  
  public function setPlatformVersion($platformVersion)
  {
    $this->platformVersion = $platformVersion;
  }
  
  public function getPlatformVersion()
  {
    return $this->platformVersion;
  }
  
  public function setRequiredPlatformVersion($requiredPlatformVersion)
  {
    $this->requiredPlatformVersion = $requiredPlatformVersion;
  }
  
  public function getRequiredPlatformVersion()
  {
    return $this->requiredPlatformVersion;
  }
  
  public function setStatus(ResourceStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(VmwarePlatformConfig::class, 'Google_Service_GKEOnPrem_VmwarePlatformConfig');
