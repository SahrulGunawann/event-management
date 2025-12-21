<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1KioskAppStatusReport extends \Google\Model
{
  
  public $appId;
  
  public $appVersion;
  
  public $reportTime;

  
  public function setAppId($appId)
  {
    $this->appId = $appId;
  }
  
  public function getAppId()
  {
    return $this->appId;
  }
  
  public function setAppVersion($appVersion)
  {
    $this->appVersion = $appVersion;
  }
  
  public function getAppVersion()
  {
    return $this->appVersion;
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


class_alias(GoogleChromeManagementV1KioskAppStatusReport::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1KioskAppStatusReport');
