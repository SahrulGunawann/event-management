<?php


namespace Google\Service\AndroidPublisher;

class DeviceTierConfig extends \Google\Collection
{
  protected $collection_key = 'userCountrySets';
  protected $deviceGroupsType = DeviceGroup::class;
  protected $deviceGroupsDataType = 'array';
  
  public $deviceTierConfigId;
  protected $deviceTierSetType = DeviceTierSet::class;
  protected $deviceTierSetDataType = '';
  protected $userCountrySetsType = UserCountrySet::class;
  protected $userCountrySetsDataType = 'array';

  
  public function setDeviceGroups($deviceGroups)
  {
    $this->deviceGroups = $deviceGroups;
  }
  
  public function getDeviceGroups()
  {
    return $this->deviceGroups;
  }
  
  public function setDeviceTierConfigId($deviceTierConfigId)
  {
    $this->deviceTierConfigId = $deviceTierConfigId;
  }
  
  public function getDeviceTierConfigId()
  {
    return $this->deviceTierConfigId;
  }
  
  public function setDeviceTierSet(DeviceTierSet $deviceTierSet)
  {
    $this->deviceTierSet = $deviceTierSet;
  }
  
  public function getDeviceTierSet()
  {
    return $this->deviceTierSet;
  }
  
  public function setUserCountrySets($userCountrySets)
  {
    $this->userCountrySets = $userCountrySets;
  }
  
  public function getUserCountrySets()
  {
    return $this->userCountrySets;
  }
}


class_alias(DeviceTierConfig::class, 'Google_Service_AndroidPublisher_DeviceTierConfig');
