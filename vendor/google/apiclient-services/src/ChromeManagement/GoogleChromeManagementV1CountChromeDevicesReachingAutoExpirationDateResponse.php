<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1CountChromeDevicesReachingAutoExpirationDateResponse extends \Google\Collection
{
  protected $collection_key = 'deviceAueCountReports';
  protected $deviceAueCountReportsType = GoogleChromeManagementV1DeviceAueCountReport::class;
  protected $deviceAueCountReportsDataType = 'array';

  
  public function setDeviceAueCountReports($deviceAueCountReports)
  {
    $this->deviceAueCountReports = $deviceAueCountReports;
  }
  
  public function getDeviceAueCountReports()
  {
    return $this->deviceAueCountReports;
  }
}


class_alias(GoogleChromeManagementV1CountChromeDevicesReachingAutoExpirationDateResponse::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1CountChromeDevicesReachingAutoExpirationDateResponse');
