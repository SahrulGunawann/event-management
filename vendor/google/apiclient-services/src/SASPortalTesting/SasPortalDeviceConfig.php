<?php


namespace Google\Service\SASPortalTesting;

class SasPortalDeviceConfig extends \Google\Collection
{
  
  public const CATEGORY_DEVICE_CATEGORY_UNSPECIFIED = 'DEVICE_CATEGORY_UNSPECIFIED';
  
  public const CATEGORY_DEVICE_CATEGORY_A = 'DEVICE_CATEGORY_A';
  
  public const CATEGORY_DEVICE_CATEGORY_B = 'DEVICE_CATEGORY_B';
  public const STATE_DEVICE_CONFIG_STATE_UNSPECIFIED = 'DEVICE_CONFIG_STATE_UNSPECIFIED';
  public const STATE_DRAFT = 'DRAFT';
  public const STATE_FINAL = 'FINAL';
  protected $collection_key = 'measurementCapabilities';
  protected $airInterfaceType = SasPortalDeviceAirInterface::class;
  protected $airInterfaceDataType = '';
  
  public $callSign;
  
  public $category;
  protected $installationParamsType = SasPortalInstallationParams::class;
  protected $installationParamsDataType = '';
  
  public $isSigned;
  
  public $measurementCapabilities;
  protected $modelType = SasPortalDeviceModel::class;
  protected $modelDataType = '';
  
  public $state;
  
  public $updateTime;
  
  public $userId;

  
  public function setAirInterface(SasPortalDeviceAirInterface $airInterface)
  {
    $this->airInterface = $airInterface;
  }
  
  public function getAirInterface()
  {
    return $this->airInterface;
  }
  
  public function setCallSign($callSign)
  {
    $this->callSign = $callSign;
  }
  
  public function getCallSign()
  {
    return $this->callSign;
  }
  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setInstallationParams(SasPortalInstallationParams $installationParams)
  {
    $this->installationParams = $installationParams;
  }
  
  public function getInstallationParams()
  {
    return $this->installationParams;
  }
  
  public function setIsSigned($isSigned)
  {
    $this->isSigned = $isSigned;
  }
  
  public function getIsSigned()
  {
    return $this->isSigned;
  }
  
  public function setMeasurementCapabilities($measurementCapabilities)
  {
    $this->measurementCapabilities = $measurementCapabilities;
  }
  
  public function getMeasurementCapabilities()
  {
    return $this->measurementCapabilities;
  }
  
  public function setModel(SasPortalDeviceModel $model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUserId($userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
}


class_alias(SasPortalDeviceConfig::class, 'Google_Service_SASPortalTesting_SasPortalDeviceConfig');
