<?php


namespace Google\Service\AndroidManagement;

class KioskCustomization extends \Google\Model
{
  
  public const DEVICE_SETTINGS_DEVICE_SETTINGS_UNSPECIFIED = 'DEVICE_SETTINGS_UNSPECIFIED';
  
  public const DEVICE_SETTINGS_SETTINGS_ACCESS_ALLOWED = 'SETTINGS_ACCESS_ALLOWED';
  
  public const DEVICE_SETTINGS_SETTINGS_ACCESS_BLOCKED = 'SETTINGS_ACCESS_BLOCKED';
  
  public const POWER_BUTTON_ACTIONS_POWER_BUTTON_ACTIONS_UNSPECIFIED = 'POWER_BUTTON_ACTIONS_UNSPECIFIED';
  
  public const POWER_BUTTON_ACTIONS_POWER_BUTTON_AVAILABLE = 'POWER_BUTTON_AVAILABLE';
  
  public const POWER_BUTTON_ACTIONS_POWER_BUTTON_BLOCKED = 'POWER_BUTTON_BLOCKED';
  
  public const STATUS_BAR_STATUS_BAR_UNSPECIFIED = 'STATUS_BAR_UNSPECIFIED';
  
  public const STATUS_BAR_NOTIFICATIONS_AND_SYSTEM_INFO_ENABLED = 'NOTIFICATIONS_AND_SYSTEM_INFO_ENABLED';
  
  public const STATUS_BAR_NOTIFICATIONS_AND_SYSTEM_INFO_DISABLED = 'NOTIFICATIONS_AND_SYSTEM_INFO_DISABLED';
  
  public const STATUS_BAR_SYSTEM_INFO_ONLY = 'SYSTEM_INFO_ONLY';
  
  public const SYSTEM_ERROR_WARNINGS_SYSTEM_ERROR_WARNINGS_UNSPECIFIED = 'SYSTEM_ERROR_WARNINGS_UNSPECIFIED';
  
  public const SYSTEM_ERROR_WARNINGS_ERROR_AND_WARNINGS_ENABLED = 'ERROR_AND_WARNINGS_ENABLED';
  
  public const SYSTEM_ERROR_WARNINGS_ERROR_AND_WARNINGS_MUTED = 'ERROR_AND_WARNINGS_MUTED';
  
  public const SYSTEM_NAVIGATION_SYSTEM_NAVIGATION_UNSPECIFIED = 'SYSTEM_NAVIGATION_UNSPECIFIED';
  
  public const SYSTEM_NAVIGATION_NAVIGATION_ENABLED = 'NAVIGATION_ENABLED';
  
  public const SYSTEM_NAVIGATION_NAVIGATION_DISABLED = 'NAVIGATION_DISABLED';
  
  public const SYSTEM_NAVIGATION_HOME_BUTTON_ONLY = 'HOME_BUTTON_ONLY';
  
  public $deviceSettings;
  
  public $powerButtonActions;
  
  public $statusBar;
  
  public $systemErrorWarnings;
  
  public $systemNavigation;

  
  public function setDeviceSettings($deviceSettings)
  {
    $this->deviceSettings = $deviceSettings;
  }
  
  public function getDeviceSettings()
  {
    return $this->deviceSettings;
  }
  
  public function setPowerButtonActions($powerButtonActions)
  {
    $this->powerButtonActions = $powerButtonActions;
  }
  
  public function getPowerButtonActions()
  {
    return $this->powerButtonActions;
  }
  
  public function setStatusBar($statusBar)
  {
    $this->statusBar = $statusBar;
  }
  
  public function getStatusBar()
  {
    return $this->statusBar;
  }
  
  public function setSystemErrorWarnings($systemErrorWarnings)
  {
    $this->systemErrorWarnings = $systemErrorWarnings;
  }
  
  public function getSystemErrorWarnings()
  {
    return $this->systemErrorWarnings;
  }
  
  public function setSystemNavigation($systemNavigation)
  {
    $this->systemNavigation = $systemNavigation;
  }
  
  public function getSystemNavigation()
  {
    return $this->systemNavigation;
  }
}


class_alias(KioskCustomization::class, 'Google_Service_AndroidManagement_KioskCustomization');
