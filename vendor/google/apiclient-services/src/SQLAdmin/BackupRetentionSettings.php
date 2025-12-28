<?php


namespace Google\Service\SQLAdmin;

class BackupRetentionSettings extends \Google\Model
{
  
  public const RETENTION_UNIT_RETENTION_UNIT_UNSPECIFIED = 'RETENTION_UNIT_UNSPECIFIED';
  
  public const RETENTION_UNIT_COUNT = 'COUNT';
  
  public $retainedBackups;
  
  public $retentionUnit;

  
  public function setRetainedBackups($retainedBackups)
  {
    $this->retainedBackups = $retainedBackups;
  }
  
  public function getRetainedBackups()
  {
    return $this->retainedBackups;
  }
  
  public function setRetentionUnit($retentionUnit)
  {
    $this->retentionUnit = $retentionUnit;
  }
  
  public function getRetentionUnit()
  {
    return $this->retentionUnit;
  }
}


class_alias(BackupRetentionSettings::class, 'Google_Service_SQLAdmin_BackupRetentionSettings');
