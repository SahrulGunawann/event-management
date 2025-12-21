<?php


namespace Google\Service\SQLAdmin;

class InstancesRestoreBackupRequest extends \Google\Collection
{
  protected $collection_key = 'restoreInstanceClearOverridesFieldNames';
  
  public $backup;
  
  public $backupdrBackup;
  protected $restoreBackupContextType = RestoreBackupContext::class;
  protected $restoreBackupContextDataType = '';
  
  public $restoreInstanceClearOverridesFieldNames;
  protected $restoreInstanceSettingsType = DatabaseInstance::class;
  protected $restoreInstanceSettingsDataType = '';

  
  public function setBackup($backup)
  {
    $this->backup = $backup;
  }
  
  public function getBackup()
  {
    return $this->backup;
  }
  
  public function setBackupdrBackup($backupdrBackup)
  {
    $this->backupdrBackup = $backupdrBackup;
  }
  
  public function getBackupdrBackup()
  {
    return $this->backupdrBackup;
  }
  
  public function setRestoreBackupContext(RestoreBackupContext $restoreBackupContext)
  {
    $this->restoreBackupContext = $restoreBackupContext;
  }
  
  public function getRestoreBackupContext()
  {
    return $this->restoreBackupContext;
  }
  
  public function setRestoreInstanceClearOverridesFieldNames($restoreInstanceClearOverridesFieldNames)
  {
    $this->restoreInstanceClearOverridesFieldNames = $restoreInstanceClearOverridesFieldNames;
  }
  
  public function getRestoreInstanceClearOverridesFieldNames()
  {
    return $this->restoreInstanceClearOverridesFieldNames;
  }
  
  public function setRestoreInstanceSettings(DatabaseInstance $restoreInstanceSettings)
  {
    $this->restoreInstanceSettings = $restoreInstanceSettings;
  }
  
  public function getRestoreInstanceSettings()
  {
    return $this->restoreInstanceSettings;
  }
}


class_alias(InstancesRestoreBackupRequest::class, 'Google_Service_SQLAdmin_InstancesRestoreBackupRequest');
