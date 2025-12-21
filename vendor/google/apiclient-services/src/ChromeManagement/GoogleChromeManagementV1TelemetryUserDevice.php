<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1TelemetryUserDevice extends \Google\Collection
{
  protected $collection_key = 'peripheralsReport';
  protected $appReportType = GoogleChromeManagementV1AppReport::class;
  protected $appReportDataType = 'array';
  protected $audioStatusReportType = GoogleChromeManagementV1AudioStatusReport::class;
  protected $audioStatusReportDataType = 'array';
  protected $deviceActivityReportType = GoogleChromeManagementV1DeviceActivityReport::class;
  protected $deviceActivityReportDataType = 'array';
  
  public $deviceId;
  protected $networkBandwidthReportType = GoogleChromeManagementV1NetworkBandwidthReport::class;
  protected $networkBandwidthReportDataType = 'array';
  protected $peripheralsReportType = GoogleChromeManagementV1PeripheralsReport::class;
  protected $peripheralsReportDataType = 'array';

  
  public function setAppReport($appReport)
  {
    $this->appReport = $appReport;
  }
  
  public function getAppReport()
  {
    return $this->appReport;
  }
  
  public function setAudioStatusReport($audioStatusReport)
  {
    $this->audioStatusReport = $audioStatusReport;
  }
  
  public function getAudioStatusReport()
  {
    return $this->audioStatusReport;
  }
  
  public function setDeviceActivityReport($deviceActivityReport)
  {
    $this->deviceActivityReport = $deviceActivityReport;
  }
  
  public function getDeviceActivityReport()
  {
    return $this->deviceActivityReport;
  }
  
  public function setDeviceId($deviceId)
  {
    $this->deviceId = $deviceId;
  }
  
  public function getDeviceId()
  {
    return $this->deviceId;
  }
  
  public function setNetworkBandwidthReport($networkBandwidthReport)
  {
    $this->networkBandwidthReport = $networkBandwidthReport;
  }
  
  public function getNetworkBandwidthReport()
  {
    return $this->networkBandwidthReport;
  }
  
  public function setPeripheralsReport($peripheralsReport)
  {
    $this->peripheralsReport = $peripheralsReport;
  }
  
  public function getPeripheralsReport()
  {
    return $this->peripheralsReport;
  }
}


class_alias(GoogleChromeManagementV1TelemetryUserDevice::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1TelemetryUserDevice');
