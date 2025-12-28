<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1AppReport extends \Google\Collection
{
  protected $collection_key = 'usageData';
  
  public $reportTime;
  protected $usageDataType = GoogleChromeManagementV1AppUsageData::class;
  protected $usageDataDataType = 'array';

  
  public function setReportTime($reportTime)
  {
    $this->reportTime = $reportTime;
  }
  
  public function getReportTime()
  {
    return $this->reportTime;
  }
  
  public function setUsageData($usageData)
  {
    $this->usageData = $usageData;
  }
  
  public function getUsageData()
  {
    return $this->usageData;
  }
}


class_alias(GoogleChromeManagementV1AppReport::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1AppReport');
