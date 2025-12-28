<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1PeripheralsReport extends \Google\Collection
{
  protected $collection_key = 'usbPeripheralReport';
  
  public $reportTime;
  protected $usbPeripheralReportType = GoogleChromeManagementV1UsbPeripheralReport::class;
  protected $usbPeripheralReportDataType = 'array';

  
  public function setReportTime($reportTime)
  {
    $this->reportTime = $reportTime;
  }
  
  public function getReportTime()
  {
    return $this->reportTime;
  }
  
  public function setUsbPeripheralReport($usbPeripheralReport)
  {
    $this->usbPeripheralReport = $usbPeripheralReport;
  }
  
  public function getUsbPeripheralReport()
  {
    return $this->usbPeripheralReport;
  }
}


class_alias(GoogleChromeManagementV1PeripheralsReport::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1PeripheralsReport');
