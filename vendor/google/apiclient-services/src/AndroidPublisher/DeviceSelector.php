<?php


namespace Google\Service\AndroidPublisher;

class DeviceSelector extends \Google\Collection
{
  protected $collection_key = 'systemOnChips';
  protected $deviceRamType = DeviceRam::class;
  protected $deviceRamDataType = '';
  protected $excludedDeviceIdsType = DeviceId::class;
  protected $excludedDeviceIdsDataType = 'array';
  protected $forbiddenSystemFeaturesType = SystemFeature::class;
  protected $forbiddenSystemFeaturesDataType = 'array';
  protected $includedDeviceIdsType = DeviceId::class;
  protected $includedDeviceIdsDataType = 'array';
  protected $requiredSystemFeaturesType = SystemFeature::class;
  protected $requiredSystemFeaturesDataType = 'array';
  protected $systemOnChipsType = SystemOnChip::class;
  protected $systemOnChipsDataType = 'array';

  
  public function setDeviceRam(DeviceRam $deviceRam)
  {
    $this->deviceRam = $deviceRam;
  }
  
  public function getDeviceRam()
  {
    return $this->deviceRam;
  }
  
  public function setExcludedDeviceIds($excludedDeviceIds)
  {
    $this->excludedDeviceIds = $excludedDeviceIds;
  }
  
  public function getExcludedDeviceIds()
  {
    return $this->excludedDeviceIds;
  }
  
  public function setForbiddenSystemFeatures($forbiddenSystemFeatures)
  {
    $this->forbiddenSystemFeatures = $forbiddenSystemFeatures;
  }
  
  public function getForbiddenSystemFeatures()
  {
    return $this->forbiddenSystemFeatures;
  }
  
  public function setIncludedDeviceIds($includedDeviceIds)
  {
    $this->includedDeviceIds = $includedDeviceIds;
  }
  
  public function getIncludedDeviceIds()
  {
    return $this->includedDeviceIds;
  }
  
  public function setRequiredSystemFeatures($requiredSystemFeatures)
  {
    $this->requiredSystemFeatures = $requiredSystemFeatures;
  }
  
  public function getRequiredSystemFeatures()
  {
    return $this->requiredSystemFeatures;
  }
  
  public function setSystemOnChips($systemOnChips)
  {
    $this->systemOnChips = $systemOnChips;
  }
  
  public function getSystemOnChips()
  {
    return $this->systemOnChips;
  }
}


class_alias(DeviceSelector::class, 'Google_Service_AndroidPublisher_DeviceSelector');
