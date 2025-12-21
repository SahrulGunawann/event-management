<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1TelemetryUserInfo extends \Google\Model
{
  
  public $email;
  
  public $orgUnitId;

  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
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


class_alias(GoogleChromeManagementV1TelemetryUserInfo::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1TelemetryUserInfo');
