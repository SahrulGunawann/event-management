<?php


namespace Google\Service\Testing;

class PerAndroidVersionInfo extends \Google\Model
{
  
  public const DEVICE_CAPACITY_DEVICE_CAPACITY_UNSPECIFIED = 'DEVICE_CAPACITY_UNSPECIFIED';
  
  public const DEVICE_CAPACITY_DEVICE_CAPACITY_HIGH = 'DEVICE_CAPACITY_HIGH';
  
  public const DEVICE_CAPACITY_DEVICE_CAPACITY_MEDIUM = 'DEVICE_CAPACITY_MEDIUM';
  
  public const DEVICE_CAPACITY_DEVICE_CAPACITY_LOW = 'DEVICE_CAPACITY_LOW';
  
  public const DEVICE_CAPACITY_DEVICE_CAPACITY_NONE = 'DEVICE_CAPACITY_NONE';
  
  public $deviceCapacity;
  protected $directAccessVersionInfoType = DirectAccessVersionInfo::class;
  protected $directAccessVersionInfoDataType = '';
  
  public $interactiveDeviceAvailabilityEstimate;
  
  public $versionId;

  
  public function setDeviceCapacity($deviceCapacity)
  {
    $this->deviceCapacity = $deviceCapacity;
  }
  
  public function getDeviceCapacity()
  {
    return $this->deviceCapacity;
  }
  
  public function setDirectAccessVersionInfo(DirectAccessVersionInfo $directAccessVersionInfo)
  {
    $this->directAccessVersionInfo = $directAccessVersionInfo;
  }
  
  public function getDirectAccessVersionInfo()
  {
    return $this->directAccessVersionInfo;
  }
  
  public function setInteractiveDeviceAvailabilityEstimate($interactiveDeviceAvailabilityEstimate)
  {
    $this->interactiveDeviceAvailabilityEstimate = $interactiveDeviceAvailabilityEstimate;
  }
  
  public function getInteractiveDeviceAvailabilityEstimate()
  {
    return $this->interactiveDeviceAvailabilityEstimate;
  }
  
  public function setVersionId($versionId)
  {
    $this->versionId = $versionId;
  }
  
  public function getVersionId()
  {
    return $this->versionId;
  }
}


class_alias(PerAndroidVersionInfo::class, 'Google_Service_Testing_PerAndroidVersionInfo');
