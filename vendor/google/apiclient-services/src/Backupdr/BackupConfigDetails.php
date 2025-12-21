<?php


namespace Google\Service\Backupdr;

class BackupConfigDetails extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_INACTIVE = 'INACTIVE';
  
  public const STATE_ERROR = 'ERROR';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_CLOUD_SQL_INSTANCE_BACKUP_CONFIG = 'CLOUD_SQL_INSTANCE_BACKUP_CONFIG';
  
  public const TYPE_COMPUTE_ENGINE_RESOURCE_POLICY = 'COMPUTE_ENGINE_RESOURCE_POLICY';
  
  public const TYPE_BACKUPDR_BACKUP_PLAN = 'BACKUPDR_BACKUP_PLAN';
  
  public const TYPE_BACKUPDR_TEMPLATE = 'BACKUPDR_TEMPLATE';
  protected $collection_key = 'backupLocations';
  
  public $applicableResource;
  
  public $backupConfigSource;
  
  public $backupConfigSourceDisplayName;
  protected $backupDrPlanConfigType = BackupDrPlanConfig::class;
  protected $backupDrPlanConfigDataType = '';
  protected $backupDrTemplateConfigType = BackupDrTemplateConfig::class;
  protected $backupDrTemplateConfigDataType = '';
  protected $backupLocationsType = BackupLocation::class;
  protected $backupLocationsDataType = 'array';
  
  public $backupVault;
  
  public $latestSuccessfulBackupTime;
  protected $pitrSettingsType = PitrSettings::class;
  protected $pitrSettingsDataType = '';
  
  public $state;
  
  public $type;

  
  public function setApplicableResource($applicableResource)
  {
    $this->applicableResource = $applicableResource;
  }
  
  public function getApplicableResource()
  {
    return $this->applicableResource;
  }
  
  public function setBackupConfigSource($backupConfigSource)
  {
    $this->backupConfigSource = $backupConfigSource;
  }
  
  public function getBackupConfigSource()
  {
    return $this->backupConfigSource;
  }
  
  public function setBackupConfigSourceDisplayName($backupConfigSourceDisplayName)
  {
    $this->backupConfigSourceDisplayName = $backupConfigSourceDisplayName;
  }
  
  public function getBackupConfigSourceDisplayName()
  {
    return $this->backupConfigSourceDisplayName;
  }
  
  public function setBackupDrPlanConfig(BackupDrPlanConfig $backupDrPlanConfig)
  {
    $this->backupDrPlanConfig = $backupDrPlanConfig;
  }
  
  public function getBackupDrPlanConfig()
  {
    return $this->backupDrPlanConfig;
  }
  
  public function setBackupDrTemplateConfig(BackupDrTemplateConfig $backupDrTemplateConfig)
  {
    $this->backupDrTemplateConfig = $backupDrTemplateConfig;
  }
  
  public function getBackupDrTemplateConfig()
  {
    return $this->backupDrTemplateConfig;
  }
  
  public function setBackupLocations($backupLocations)
  {
    $this->backupLocations = $backupLocations;
  }
  
  public function getBackupLocations()
  {
    return $this->backupLocations;
  }
  
  public function setBackupVault($backupVault)
  {
    $this->backupVault = $backupVault;
  }
  
  public function getBackupVault()
  {
    return $this->backupVault;
  }
  
  public function setLatestSuccessfulBackupTime($latestSuccessfulBackupTime)
  {
    $this->latestSuccessfulBackupTime = $latestSuccessfulBackupTime;
  }
  
  public function getLatestSuccessfulBackupTime()
  {
    return $this->latestSuccessfulBackupTime;
  }
  
  public function setPitrSettings(PitrSettings $pitrSettings)
  {
    $this->pitrSettings = $pitrSettings;
  }
  
  public function getPitrSettings()
  {
    return $this->pitrSettings;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(BackupConfigDetails::class, 'Google_Service_Backupdr_BackupConfigDetails');
