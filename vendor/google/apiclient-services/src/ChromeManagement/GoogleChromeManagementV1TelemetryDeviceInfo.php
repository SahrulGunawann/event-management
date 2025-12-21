<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1TelemetryDeviceInfo extends \Google\Model
{
  
  public $deviceId;
  
  public $orgUnitId;

  
  public function setDeviceId($deviceId)
  {
    $this->deviceId = $deviceId;
  }
  
  public function getDeviceId()
  {
    return $this->deviceId;
  }
  
  public function setOrgUnitId($orgUnitId)
  {
    $this->orgUnitId = $orgUnitId;
  }
  
  public function getOrgUnitId()
  {
    return $this->orgUnitId;
  }
}


class_alias(GoogleChromeManagementV1TelemetryDeviceInfo::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1TelemetryDeviceInfo');
