<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1TelemetryUsbPeripheralsEvent extends \Google\Collection
{
  protected $collection_key = 'usbPeripheralReport';
  protected $usbPeripheralReportType = GoogleChromeManagementV1UsbPeripheralReport::class;
  protected $usbPeripheralReportDataType = 'array';

  
  public function setUsbPeripheralReport($usbPeripheralReport)
  {
    $this->usbPeripheralReport = $usbPeripheralReport;
  }
  
  public function getUsbPeripheralReport()
  {
    return $this->usbPeripheralReport;
  }
}


class_alias(GoogleChromeManagementV1TelemetryUsbPeripheralsEvent::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1TelemetryUsbPeripheralsEvent');
