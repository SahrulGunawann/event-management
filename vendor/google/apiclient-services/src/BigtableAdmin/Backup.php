<?php


namespace Google\Service\BigtableAdmin;

class Backup extends \Google\Model
{
  
  public const BACKUP_TYPE_BACKUP_TYPE_UNSPECIFIED = 'BACKUP_TYPE_UNSPECIFIED';
  
  public const BACKUP_TYPE_STANDARD = 'STANDARD';
  
  public const BACKUP_TYPE_HOT = 'HOT';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_READY = 'READY';
  
  public $backupType;
  protected $encryptionInfoType = EncryptionInfo::class;
  protected $encryptionInfoDataType = '';
  
  public $endTime;
  
  public $expireTime;
  
  public $hotToStandardTime;
  
  public $name;
  
  public $sizeBytes;
  
  public $sourceBackup;
  
  public $sourceTable;
  
  public $startTime;
  
  public $state;

  
  public function setBackupType($backupType)
  {
    $this->backupType = $backupType;
  }
  
  public function getBackupType()
  {
    return $this->backupType;
  }
  
  public function setEncryptionInfo(EncryptionInfo $encryptionInfo)
  {
    $this->encryptionInfo = $encryptionInfo;
  }
  
  public function getEncryptionInfo()
  {
    return $this->encryptionInfo;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setHotToStandardTime($hotToStandardTime)
  {
    $this->hotToStandardTime = $hotToStandardTime;
  }
  
  public function getHotToStandardTime()
  {
    return $this->hotToStandardTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSizeBytes($sizeBytes)
  {
    $this->sizeBytes = $sizeBytes;
  }
  
  public function getSizeBytes()
  {
    return $this->sizeBytes;
  }
  
  public function setSourceBackup($sourceBackup)
  {
    $this->sourceBackup = $sourceBackup;
  }
  
  public function getSourceBackup()
  {
    return $this->sourceBackup;
  }
  
  public function setSourceTable($sourceTable)
  {
    $this->sourceTable = $sourceTable;
  }
  
  public function getSourceTable()
  {
    return $this->sourceTable;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(Backup::class, 'Google_Service_BigtableAdmin_Backup');
