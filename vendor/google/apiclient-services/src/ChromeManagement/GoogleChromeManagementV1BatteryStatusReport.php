<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1BatteryStatusReport extends \Google\Collection
{
  
  public const BATTERY_HEALTH_BATTERY_HEALTH_UNSPECIFIED = 'BATTERY_HEALTH_UNSPECIFIED';
  
  public const BATTERY_HEALTH_BATTERY_HEALTH_NORMAL = 'BATTERY_HEALTH_NORMAL';
  
  public const BATTERY_HEALTH_BATTERY_REPLACE_SOON = 'BATTERY_REPLACE_SOON';
  
  public const BATTERY_HEALTH_BATTERY_REPLACE_NOW = 'BATTERY_REPLACE_NOW';
  protected $collection_key = 'sample';
  
  public $batteryHealth;
  
  public $cycleCount;
  
  public $fullChargeCapacity;
  
  public $reportTime;
  protected $sampleType = GoogleChromeManagementV1BatterySampleReport::class;
  protected $sampleDataType = 'array';
  
  public $serialNumber;

  
  public function setBatteryHealth($batteryHealth)
  {
    $this->batteryHealth = $batteryHealth;
  }
  
  public function getBatteryHealth()
  {
    return $this->batteryHealth;
  }
  
  public function setCycleCount($cycleCount)
  {
    $this->cycleCount = $cycleCount;
  }
  
  public function getCycleCount()
  {
    return $this->cycleCount;
  }
  
  public function setFullChargeCapacity($fullChargeCapacity)
  {
    $this->fullChargeCapacity = $fullChargeCapacity;
  }
  
  public function getFullChargeCapacity()
  {
    return $this->fullChargeCapacity;
  }
  
  public function setReportTime($reportTime)
  {
    $this->reportTime = $reportTime;
  }
  
  public function getReportTime()
  {
    return $this->reportTime;
  }
  
  public function setSample($sample)
  {
    $this->sample = $sample;
  }
  
  public function getSample()
  {
    return $this->sample;
  }
  
  public function setSerialNumber($serialNumber)
  {
    $this->serialNumber = $serialNumber;
  }
  
  public function getSerialNumber()
  {
    return $this->serialNumber;
  }
}


class_alias(GoogleChromeManagementV1BatteryStatusReport::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1BatteryStatusReport');
