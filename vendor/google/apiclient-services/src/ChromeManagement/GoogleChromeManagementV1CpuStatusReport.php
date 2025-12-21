<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1CpuStatusReport extends \Google\Collection
{
  protected $collection_key = 'cpuTemperatureInfo';
  protected $cpuTemperatureInfoType = GoogleChromeManagementV1CpuTemperatureInfo::class;
  protected $cpuTemperatureInfoDataType = 'array';
  
  public $cpuUtilizationPct;
  
  public $reportTime;
  
  public $sampleFrequency;

  
  public function setCpuTemperatureInfo($cpuTemperatureInfo)
  {
    $this->cpuTemperatureInfo = $cpuTemperatureInfo;
  }
  
  public function getCpuTemperatureInfo()
  {
    return $this->cpuTemperatureInfo;
  }
  
  public function setCpuUtilizationPct($cpuUtilizationPct)
  {
    $this->cpuUtilizationPct = $cpuUtilizationPct;
  }
  
  public function getCpuUtilizationPct()
  {
    return $this->cpuUtilizationPct;
  }
  
  public function setReportTime($reportTime)
  {
    $this->reportTime = $reportTime;
  }
  
  public function getReportTime()
  {
    return $this->reportTime;
  }
  
  public function setSampleFrequency($sampleFrequency)
  {
    $this->sampleFrequency = $sampleFrequency;
  }
  
  public function getSampleFrequency()
  {
    return $this->sampleFrequency;
  }
}


class_alias(GoogleChromeManagementV1CpuStatusReport::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1CpuStatusReport');
