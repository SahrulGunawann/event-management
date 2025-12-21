<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1TelemetryNotificationFilter extends \Google\Model
{
  
  public $deviceId;
  
  public $deviceOrgUnitId;
  protected $telemetryEventNotificationFilterType = GoogleChromeManagementV1TelemetryEventNotificationFilter::class;
  protected $telemetryEventNotificationFilterDataType = '';
  
  public $userEmail;
  
  public $userOrgUnitId;

  
  public function setDeviceId($deviceId)
  {
    $this->deviceId = $deviceId;
  }
  
  public function getDeviceId()
  {
    return $this->deviceId;
  }
  
  public function setDeviceOrgUnitId($deviceOrgUnitId)
  {
    $this->deviceOrgUnitId = $deviceOrgUnitId;
  }
  
  public function getDeviceOrgUnitId()
  {
    return $this->deviceOrgUnitId;
  }
  
  public function setTelemetryEventNotificationFilter(GoogleChromeManagementV1TelemetryEventNotificationFilter $telemetryEventNotificationFilter)
  {
    $this->telemetryEventNotificationFilter = $telemetryEventNotificationFilter;
  }
  
  public function getTelemetryEventNotificationFilter()
  {
    return $this->telemetryEventNotificationFilter;
  }
  
  public function setUserEmail($userEmail)
  {
    $this->userEmail = $userEmail;
  }
  
  public function getUserEmail()
  {
    return $this->userEmail;
  }
  
  public function setUserOrgUnitId($userOrgUnitId)
  {
    $this->userOrgUnitId = $userOrgUnitId;
  }
  
  public function getUserOrgUnitId()
  {
    return $this->userOrgUnitId;
  }
}


class_alias(GoogleChromeManagementV1TelemetryNotificationFilter::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1TelemetryNotificationFilter');
