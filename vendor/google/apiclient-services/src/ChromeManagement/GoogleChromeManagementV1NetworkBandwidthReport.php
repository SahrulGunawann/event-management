<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1NetworkBandwidthReport extends \Google\Model
{
  
  public $downloadSpeedKbps;
  
  public $reportTime;

  
  public function setDownloadSpeedKbps($downloadSpeedKbps)
  {
    $this->downloadSpeedKbps = $downloadSpeedKbps;
  }
  
  public function getDownloadSpeedKbps()
  {
    return $this->downloadSpeedKbps;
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


class_alias(GoogleChromeManagementV1NetworkBandwidthReport::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1NetworkBandwidthReport');
