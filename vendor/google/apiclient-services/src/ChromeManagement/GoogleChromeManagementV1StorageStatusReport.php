<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1StorageStatusReport extends \Google\Collection
{
  protected $collection_key = 'disk';
  protected $diskType = GoogleChromeManagementV1DiskInfo::class;
  protected $diskDataType = 'array';
  
  public $reportTime;

  
  public function setDisk($disk)
  {
    $this->disk = $disk;
  }
  
  public function getDisk()
  {
    return $this->disk;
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


class_alias(GoogleChromeManagementV1StorageStatusReport::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1StorageStatusReport');
