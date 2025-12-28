<?php


namespace Google\Service\AndroidManagement;

class DeviceSettings extends \Google\Model
{
  
  public const ENCRYPTION_STATUS_ENCRYPTION_STATUS_UNSPECIFIED = 'ENCRYPTION_STATUS_UNSPECIFIED';
  
  public const ENCRYPTION_STATUS_UNSUPPORTED = 'UNSUPPORTED';
  
  public const ENCRYPTION_STATUS_INACTIVE = 'INACTIVE';
  
  public const ENCRYPTION_STATUS_ACTIVATING = 'ACTIVATING';
  
  public const ENCRYPTION_STATUS_ACTIVE = 'ACTIVE';
  
  public const ENCRYPTION_STATUS_ACTIVE_DEFAULT_KEY = 'ACTIVE_DEFAULT_KEY';
  
  public const ENCRYPTION_STATUS_ACTIVE_PER_USER = 'ACTIVE_PER_USER';
  
  public $adbEnabled;
  
  public $developmentSettingsEnabled;
  
  public $encryptionStatus;
  
  public $isDeviceSecure;
  
  public $isEncrypted;
  
  public $unknownSourcesEnabled;
  
  public $verifyAppsEnabled;

  
  public function setAdbEnabled($adbEnabled)
  {
    $this->adbEnabled = $adbEnabled;
  }
  
  public function getAdbEnabled()
  {
    return $this->adbEnabled;
  }
  
  public function setDevelopmentSettingsEnabled($developmentSettingsEnabled)
  {
    $this->developmentSettingsEnabled = $developmentSettingsEnabled;
  }
  
  public function getDevelopmentSettingsEnabled()
  {
    return $this->developmentSettingsEnabled;
  }
  
  public function setEncryptionStatus($encryptionStatus)
  {
    $this->encryptionStatus = $encryptionStatus;
  }
  
  public function getEncryptionStatus()
  {
    return $this->encryptionStatus;
  }
  
  public function setIsDeviceSecure($isDeviceSecure)
  {
    $this->isDeviceSecure = $isDeviceSecure;
  }
  
  public function getIsDeviceSecure()
  {
    return $this->isDeviceSecure;
  }
  
  public function setIsEncrypted($isEncrypted)
  {
    $this->isEncrypted = $isEncrypted;
  }
  
  public function getIsEncrypted()
  {
    return $this->isEncrypted;
  }
  
  public function setUnknownSourcesEnabled($unknownSourcesEnabled)
  {
    $this->unknownSourcesEnabled = $unknownSourcesEnabled;
  }
  
  public function getUnknownSourcesEnabled()
  {
    return $this->unknownSourcesEnabled;
  }
  
  public function setVerifyAppsEnabled($verifyAppsEnabled)
  {
    $this->verifyAppsEnabled = $verifyAppsEnabled;
  }
  
  public function getVerifyAppsEnabled()
  {
    return $this->verifyAppsEnabled;
  }
}


class_alias(DeviceSettings::class, 'Google_Service_AndroidManagement_DeviceSettings');
