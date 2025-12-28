<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1TelemetryOsCrashEvent extends \Google\Model
{
  
  public const CRASH_TYPE_CRASH_TYPE_UNSPECIFIED = 'CRASH_TYPE_UNSPECIFIED';
  
  public const CRASH_TYPE_CRASH_TYPE_KERNEL = 'CRASH_TYPE_KERNEL';
  
  public const CRASH_TYPE_CRASH_TYPE_EMBEDDED_CONTROLLER = 'CRASH_TYPE_EMBEDDED_CONTROLLER';
  
  public const SESSION_TYPE_SESSION_TYPE_UNSPECIFIED = 'SESSION_TYPE_UNSPECIFIED';
  
  public const SESSION_TYPE_SESSION_TYPE_SIGNED_IN_USER = 'SESSION_TYPE_SIGNED_IN_USER';
  
  public const SESSION_TYPE_SESSION_TYPE_KIOSK = 'SESSION_TYPE_KIOSK';
  
  public const SESSION_TYPE_SESSION_TYPE_MANAGED_GUEST = 'SESSION_TYPE_MANAGED_GUEST';
  
  public const SESSION_TYPE_SESSION_TYPE_ACTIVE_DIRECTORY = 'SESSION_TYPE_ACTIVE_DIRECTORY';
  
  public $crashId;
  
  public $crashType;
  
  public $sessionType;

  
  public function setCrashId($crashId)
  {
    $this->crashId = $crashId;
  }
  
  public function getCrashId()
  {
    return $this->crashId;
  }
  
  public function setCrashType($crashType)
  {
    $this->crashType = $crashType;
  }
  
  public function getCrashType()
  {
    return $this->crashType;
  }
  
  public function setSessionType($sessionType)
  {
    $this->sessionType = $sessionType;
  }
  
  public function getSessionType()
  {
    return $this->sessionType;
  }
}


class_alias(GoogleChromeManagementV1TelemetryOsCrashEvent::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1TelemetryOsCrashEvent');
