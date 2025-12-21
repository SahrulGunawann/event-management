<?php


namespace Google\Service\AndroidManagement;

class HardwareInfo extends \Google\Collection
{
  protected $collection_key = 'skinThrottlingTemperatures';
  
  public $batteryShutdownTemperatures;
  
  public $batteryThrottlingTemperatures;
  
  public $brand;
  
  public $cpuShutdownTemperatures;
  
  public $cpuThrottlingTemperatures;
  
  public $deviceBasebandVersion;
  
  public $enterpriseSpecificId;
  protected $euiccChipInfoType = EuiccChipInfo::class;
  protected $euiccChipInfoDataType = 'array';
  
  public $gpuShutdownTemperatures;
  
  public $gpuThrottlingTemperatures;
  
  public $hardware;
  
  public $manufacturer;
  
  public $model;
  
  public $serialNumber;
  
  public $skinShutdownTemperatures;
  
  public $skinThrottlingTemperatures;

  
  public function setBatteryShutdownTemperatures($batteryShutdownTemperatures)
  {
    $this->batteryShutdownTemperatures = $batteryShutdownTemperatures;
  }
  
  public function getBatteryShutdownTemperatures()
  {
    return $this->batteryShutdownTemperatures;
  }
  
  public function setBatteryThrottlingTemperatures($batteryThrottlingTemperatures)
  {
    $this->batteryThrottlingTemperatures = $batteryThrottlingTemperatures;
  }
  
  public function getBatteryThrottlingTemperatures()
  {
    return $this->batteryThrottlingTemperatures;
  }
  
  public function setBrand($brand)
  {
    $this->brand = $brand;
  }
  
  public function getBrand()
  {
    return $this->brand;
  }
  
  public function setCpuShutdownTemperatures($cpuShutdownTemperatures)
  {
    $this->cpuShutdownTemperatures = $cpuShutdownTemperatures;
  }
  
  public function getCpuShutdownTemperatures()
  {
    return $this->cpuShutdownTemperatures;
  }
  
  public function setCpuThrottlingTemperatures($cpuThrottlingTemperatures)
  {
    $this->cpuThrottlingTemperatures = $cpuThrottlingTemperatures;
  }
  
  public function getCpuThrottlingTemperatures()
  {
    return $this->cpuThrottlingTemperatures;
  }
  
  public function setDeviceBasebandVersion($deviceBasebandVersion)
  {
    $this->deviceBasebandVersion = $deviceBasebandVersion;
  }
  
  public function getDeviceBasebandVersion()
  {
    return $this->deviceBasebandVersion;
  }
  
  public function setEnterpriseSpecificId($enterpriseSpecificId)
  {
    $this->enterpriseSpecificId = $enterpriseSpecificId;
  }
  
  public function getEnterpriseSpecificId()
  {
    return $this->enterpriseSpecificId;
  }
  
  public function setEuiccChipInfo($euiccChipInfo)
  {
    $this->euiccChipInfo = $euiccChipInfo;
  }
  
  public function getEuiccChipInfo()
  {
    return $this->euiccChipInfo;
  }
  
  public function setGpuShutdownTemperatures($gpuShutdownTemperatures)
  {
    $this->gpuShutdownTemperatures = $gpuShutdownTemperatures;
  }
  
  public function getGpuShutdownTemperatures()
  {
    return $this->gpuShutdownTemperatures;
  }
  
  public function setGpuThrottlingTemperatures($gpuThrottlingTemperatures)
  {
    $this->gpuThrottlingTemperatures = $gpuThrottlingTemperatures;
  }
  
  public function getGpuThrottlingTemperatures()
  {
    return $this->gpuThrottlingTemperatures;
  }
  
  public function setHardware($hardware)
  {
    $this->hardware = $hardware;
  }
  
  public function getHardware()
  {
    return $this->hardware;
  }
  
  public function setManufacturer($manufacturer)
  {
    $this->manufacturer = $manufacturer;
  }
  
  public function getManufacturer()
  {
    return $this->manufacturer;
  }
  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
  
  public function setSerialNumber($serialNumber)
  {
    $this->serialNumber = $serialNumber;
  }
  
  public function getSerialNumber()
  {
    return $this->serialNumber;
  }
  
  public function setSkinShutdownTemperatures($skinShutdownTemperatures)
  {
    $this->skinShutdownTemperatures = $skinShutdownTemperatures;
  }
  
  public function getSkinShutdownTemperatures()
  {
    return $this->skinShutdownTemperatures;
  }
  
  public function setSkinThrottlingTemperatures($skinThrottlingTemperatures)
  {
    $this->skinThrottlingTemperatures = $skinThrottlingTemperatures;
  }
  
  public function getSkinThrottlingTemperatures()
  {
    return $this->skinThrottlingTemperatures;
  }
}


class_alias(HardwareInfo::class, 'Google_Service_AndroidManagement_HardwareInfo');
