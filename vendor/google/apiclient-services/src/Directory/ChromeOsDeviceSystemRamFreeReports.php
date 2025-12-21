<?php


namespace Google\Service\Directory;

class ChromeOsDeviceSystemRamFreeReports extends \Google\Collection
{
  protected $collection_key = 'systemRamFreeInfo';
  
  public $reportTime;
  
  public $systemRamFreeInfo;

  
  public function setReportTime($reportTime)
  {
    $this->reportTime = $reportTime;
  }
  
  public function getReportTime()
  {
    return $this->reportTime;
  }
  
  public function setSystemRamFreeInfo($systemRamFreeInfo)
  {
    $this->systemRamFreeInfo = $systemRamFreeInfo;
  }
  
  public function getSystemRamFreeInfo()
  {
    return $this->systemRamFreeInfo;
  }
}


class_alias(ChromeOsDeviceSystemRamFreeReports::class, 'Google_Service_Directory_ChromeOsDeviceSystemRamFreeReports');
