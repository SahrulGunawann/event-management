<?php


namespace Google\Service\SASPortalTesting;

class SasPortalDevice extends \Google\Collection
{
  
  public const STATE_DEVICE_STATE_UNSPECIFIED = 'DEVICE_STATE_UNSPECIFIED';
  
  public const STATE_RESERVED = 'RESERVED';
  
  public const STATE_REGISTERED = 'REGISTERED';
  
  public const STATE_DEREGISTERED = 'DEREGISTERED';
  protected $collection_key = 'grants';
  protected $activeConfigType = SasPortalDeviceConfig::class;
  protected $activeConfigDataType = '';
  protected $currentChannelsType = SasPortalChannelWithScore::class;
  protected $currentChannelsDataType = 'array';
  protected $deviceMetadataType = SasPortalDeviceMetadata::class;
  protected $deviceMetadataDataType = '';
  
  public $displayName;
  
  public $fccId;
  protected $grantRangeAllowlistsType = SasPortalFrequencyRange::class;
  protected $grantRangeAllowlistsDataType = 'array';
  protected $grantsType = SasPortalDeviceGrant::class;
  protected $grantsDataType = 'array';
  
  public $name;
  protected $preloadedConfigType = SasPortalDeviceConfig::class;
  protected $preloadedConfigDataType = '';
  
  public $serialNumber;
  
  public $state;

  
  public function setActiveConfig(SasPortalDeviceConfig $activeConfig)
  {
    $this->activeConfig = $activeConfig;
  }
  
  public function getActiveConfig()
  {
    return $this->activeConfig;
  }
  
  public function setCurrentChannels($currentChannels)
  {
    $this->currentChannels = $currentChannels;
  }
  
  public function getCurrentChannels()
  {
    return $this->currentChannels;
  }
  
  public function setDeviceMetadata(SasPortalDeviceMetadata $deviceMetadata)
  {
    $this->deviceMetadata = $deviceMetadata;
  }
  
  public function getDeviceMetadata()
  {
    return $this->deviceMetadata;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFccId($fccId)
  {
    $this->fccId = $fccId;
  }
  
  public function getFccId()
  {
    return $this->fccId;
  }
  
  public function setGrantRangeAllowlists($grantRangeAllowlists)
  {
    $this->grantRangeAllowlists = $grantRangeAllowlists;
  }
  
  public function getGrantRangeAllowlists()
  {
    return $this->grantRangeAllowlists;
  }
  
  public function setGrants($grants)
  {
    $this->grants = $grants;
  }
  
  public function getGrants()
  {
    return $this->grants;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPreloadedConfig(SasPortalDeviceConfig $preloadedConfig)
  {
    $this->preloadedConfig = $preloadedConfig;
  }
  
  public function getPreloadedConfig()
  {
    return $this->preloadedConfig;
  }
  
  public function setSerialNumber($serialNumber)
  {
    $this->serialNumber = $serialNumber;
  }
  
  public function getSerialNumber()
  {
    return $this->serialNumber;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(SasPortalDevice::class, 'Google_Service_SASPortalTesting_SasPortalDevice');
