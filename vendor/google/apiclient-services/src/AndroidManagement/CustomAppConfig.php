<?php


namespace Google\Service\AndroidManagement;

class CustomAppConfig extends \Google\Model
{
  
  public const USER_UNINSTALL_SETTINGS_USER_UNINSTALL_SETTINGS_UNSPECIFIED = 'USER_UNINSTALL_SETTINGS_UNSPECIFIED';
  
  public const USER_UNINSTALL_SETTINGS_DISALLOW_UNINSTALL_BY_USER = 'DISALLOW_UNINSTALL_BY_USER';
  
  public const USER_UNINSTALL_SETTINGS_ALLOW_UNINSTALL_BY_USER = 'ALLOW_UNINSTALL_BY_USER';
  
  public $userUninstallSettings;

  
  public function setUserUninstallSettings($userUninstallSettings)
  {
    $this->userUninstallSettings = $userUninstallSettings;
  }
  
  public function getUserUninstallSettings()
  {
    return $this->userUninstallSettings;
  }
}


class_alias(CustomAppConfig::class, 'Google_Service_AndroidManagement_CustomAppConfig');
