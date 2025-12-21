<?php


namespace Google\Service\Testing;

class PerIosVersionInfo extends \Google\Model
{
  
  public const DEVICE_CAPACITY_DEVICE_CAPACITY_UNSPECIFIED = 'DEVICE_CAPACITY_UNSPECIFIED';
  
  public const DEVICE_CAPACITY_DEVICE_CAPACITY_HIGH = 'DEVICE_CAPACITY_HIGH';
  
  public const DEVICE_CAPACITY_DEVICE_CAPACITY_MEDIUM = 'DEVICE_CAPACITY_MEDIUM';
  
  public const DEVICE_CAPACITY_DEVICE_CAPACITY_LOW = 'DEVICE_CAPACITY_LOW';
  
  public const DEVICE_CAPACITY_DEVICE_CAPACITY_NONE = 'DEVICE_CAPACITY_NONE';
  
  public $deviceCapacity;
  
  public $versionId;

  
  public function setDeviceCapacity($deviceCapacity)
  {
    $this->deviceCapacity = $deviceCapacity;
  }
  
  public function getDeviceCapacity()
  {
    return $this->deviceCapacity;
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


class_alias(PerIosVersionInfo::class, 'Google_Service_Testing_PerIosVersionInfo');
