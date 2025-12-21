<?php


namespace Google\Service\MigrationCenterAPI;

class ComputeEnginePreferences extends \Google\Model
{
  
  public const LICENSE_TYPE_LICENSE_TYPE_UNSPECIFIED = 'LICENSE_TYPE_UNSPECIFIED';
  
  public const LICENSE_TYPE_LICENSE_TYPE_DEFAULT = 'LICENSE_TYPE_DEFAULT';
  
  public const LICENSE_TYPE_LICENSE_TYPE_BRING_YOUR_OWN_LICENSE = 'LICENSE_TYPE_BRING_YOUR_OWN_LICENSE';
  
  public const PERSISTENT_DISK_TYPE_PERSISTENT_DISK_TYPE_UNSPECIFIED = 'PERSISTENT_DISK_TYPE_UNSPECIFIED';
  
  public const PERSISTENT_DISK_TYPE_PERSISTENT_DISK_TYPE_STANDARD = 'PERSISTENT_DISK_TYPE_STANDARD';
  
  public const PERSISTENT_DISK_TYPE_PERSISTENT_DISK_TYPE_BALANCED = 'PERSISTENT_DISK_TYPE_BALANCED';
  
  public const PERSISTENT_DISK_TYPE_PERSISTENT_DISK_TYPE_SSD = 'PERSISTENT_DISK_TYPE_SSD';
  
  public $licenseType;
  protected $machinePreferencesType = MachinePreferences::class;
  protected $machinePreferencesDataType = '';
  
  public $persistentDiskType;

  
  public function setLicenseType($licenseType)
  {
    $this->licenseType = $licenseType;
  }
  
  public function getLicenseType()
  {
    return $this->licenseType;
  }
  
  public function setMachinePreferences(MachinePreferences $machinePreferences)
  {
    $this->machinePreferences = $machinePreferences;
  }
  
  public function getMachinePreferences()
  {
    return $this->machinePreferences;
  }
  
  public function setPersistentDiskType($persistentDiskType)
  {
    $this->persistentDiskType = $persistentDiskType;
  }
  
  public function getPersistentDiskType()
  {
    return $this->persistentDiskType;
  }
}


class_alias(ComputeEnginePreferences::class, 'Google_Service_MigrationCenterAPI_ComputeEnginePreferences');
