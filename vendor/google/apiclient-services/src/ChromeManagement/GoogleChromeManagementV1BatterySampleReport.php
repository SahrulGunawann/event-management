<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1BatterySampleReport extends \Google\Model
{
  
  public $chargeRate;
  
  public $current;
  
  public $dischargeRate;
  
  public $remainingCapacity;
  
  public $reportTime;
  
  public $status;
  
  public $temperature;
  
  public $voltage;

  
  public function setChargeRate($chargeRate)
  {
    $this->chargeRate = $chargeRate;
  }
  
  public function getChargeRate()
  {
    return $this->chargeRate;
  }
  
  public function setCurrent($current)
  {
    $this->current = $current;
  }
  
  public function getCurrent()
  {
    return $this->current;
  }
  
  public function setDischargeRate($dischargeRate)
  {
    $this->dischargeRate = $dischargeRate;
  }
  
  public function getDischargeRate()
  {
    return $this->dischargeRate;
  }
  
  public function setRemainingCapacity($remainingCapacity)
  {
    $this->remainingCapacity = $remainingCapacity;
  }
  
  public function getRemainingCapacity()
  {
    return $this->remainingCapacity;
  }
  
  public function setReportTime($reportTime)
  {
    $this->reportTime = $reportTime;
  }
  
  public function getReportTime()
  {
    return $this->reportTime;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTemperature($temperature)
  {
    $this->temperature = $temperature;
  }
  
  public function getTemperature()
  {
    return $this->temperature;
  }
  
  public function setVoltage($voltage)
  {
    $this->voltage = $voltage;
  }
  
  public function getVoltage()
  {
    return $this->voltage;
  }
}


class_alias(GoogleChromeManagementV1BatterySampleReport::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1BatterySampleReport');
