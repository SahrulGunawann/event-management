<?php


namespace Google\Service\Directory;

class ChromeOsDeviceCpuStatusReports extends \Google\Collection
{
  protected $collection_key = 'cpuUtilizationPercentageInfo';
  protected $cpuTemperatureInfoType = ChromeOsDeviceCpuStatusReportsCpuTemperatureInfo::class;
  protected $cpuTemperatureInfoDataType = 'array';
  
  public $cpuUtilizationPercentageInfo;
  
  public $reportTime;

  
  public function setCpuTemperatureInfo($cpuTemperatureInfo)
  {
    $this->cpuTemperatureInfo = $cpuTemperatureInfo;
  }
  
  public function getCpuTemperatureInfo()
  {
    return $this->cpuTemperatureInfo;
  }
  
  public function setCpuUtilizationPercentageInfo($cpuUtilizationPercentageInfo)
  {
    $this->cpuUtilizationPercentageInfo = $cpuUtilizationPercentageInfo;
  }
  
  public function getCpuUtilizationPercentageInfo()
  {
    return $this->cpuUtilizationPercentageInfo;
  }
  
  public function setReportTime($reportTime)
  {
    $this->reportTime = $reportTime;
  }
  
  public function getReportTime()
  {
    return $this->reportTime;
  }
}


class_alias(ChromeOsDeviceCpuStatusReports::class, 'Google_Service_Directory_ChromeOsDeviceCpuStatusReports');
