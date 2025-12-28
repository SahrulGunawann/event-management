<?php


namespace Google\Service\Baremetalsolution;

class ProvisioningQuota extends \Google\Model
{
  
  public const ASSET_TYPE_ASSET_TYPE_UNSPECIFIED = 'ASSET_TYPE_UNSPECIFIED';
  
  public const ASSET_TYPE_ASSET_TYPE_SERVER = 'ASSET_TYPE_SERVER';
  
  public const ASSET_TYPE_ASSET_TYPE_STORAGE = 'ASSET_TYPE_STORAGE';
  
  public const ASSET_TYPE_ASSET_TYPE_NETWORK = 'ASSET_TYPE_NETWORK';
  
  public $assetType;
  
  public $availableCount;
  
  public $gcpService;
  protected $instanceQuotaType = InstanceQuota::class;
  protected $instanceQuotaDataType = '';
  
  public $location;
  
  public $name;
  
  public $networkBandwidth;
  
  public $serverCount;
  
  public $storageGib;

  
  public function setAssetType($assetType)
  {
    $this->assetType = $assetType;
  }
  
  public function getAssetType()
  {
    return $this->assetType;
  }
  
  public function setAvailableCount($availableCount)
  {
    $this->availableCount = $availableCount;
  }
  
  public function getAvailableCount()
  {
    return $this->availableCount;
  }
  
  public function setGcpService($gcpService)
  {
    $this->gcpService = $gcpService;
  }
  
  public function getGcpService()
  {
    return $this->gcpService;
  }
  
  public function setInstanceQuota(InstanceQuota $instanceQuota)
  {
    $this->instanceQuota = $instanceQuota;
  }
  
  public function getInstanceQuota()
  {
    return $this->instanceQuota;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetworkBandwidth($networkBandwidth)
  {
    $this->networkBandwidth = $networkBandwidth;
  }
  
  public function getNetworkBandwidth()
  {
    return $this->networkBandwidth;
  }
  
  public function setServerCount($serverCount)
  {
    $this->serverCount = $serverCount;
  }
  
  public function getServerCount()
  {
    return $this->serverCount;
  }
  
  public function setStorageGib($storageGib)
  {
    $this->storageGib = $storageGib;
  }
  
  public function getStorageGib()
  {
    return $this->storageGib;
  }
}


class_alias(ProvisioningQuota::class, 'Google_Service_Baremetalsolution_ProvisioningQuota');
