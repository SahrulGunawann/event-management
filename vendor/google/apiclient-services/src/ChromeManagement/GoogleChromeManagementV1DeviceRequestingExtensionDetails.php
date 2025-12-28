<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1DeviceRequestingExtensionDetails extends \Google\Model
{
  
  public $deviceName;
  
  public $justification;

  
  public function setDeviceName($deviceName)
  {
    $this->deviceName = $deviceName;
  }
  
  public function getDeviceName()
  {
    return $this->deviceName;
  }
  
  public function setJustification($justification)
  {
    $this->justification = $justification;
  }
  
  public function getJustification()
  {
    return $this->justification;
  }
}


class_alias(GoogleChromeManagementV1DeviceRequestingExtensionDetails::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1DeviceRequestingExtensionDetails');
