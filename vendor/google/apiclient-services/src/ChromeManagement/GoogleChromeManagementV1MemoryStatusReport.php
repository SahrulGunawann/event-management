<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1MemoryStatusReport extends \Google\Model
{
  
  public $pageFaults;
  
  public $reportTime;
  
  public $sampleFrequency;
  
  public $systemRamFreeBytes;

  
  public function setPageFaults($pageFaults)
  {
    $this->pageFaults = $pageFaults;
  }
  
  public function getPageFaults()
  {
    return $this->pageFaults;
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
  
  public function setSystemRamFreeBytes($systemRamFreeBytes)
  {
    $this->systemRamFreeBytes = $systemRamFreeBytes;
  }
  
  public function getSystemRamFreeBytes()
  {
    return $this->systemRamFreeBytes;
  }
}


class_alias(GoogleChromeManagementV1MemoryStatusReport::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1MemoryStatusReport');
