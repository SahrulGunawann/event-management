<?php


namespace Google\Service\NetAppFiles;

class Backup extends \Google\Model
{
  
  public const BACKUP_TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const BACKUP_TYPE_MANUAL = 'MANUAL';
  
  public const BACKUP_TYPE_SCHEDULED = 'SCHEDULED';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_UPLOADING = 'UPLOADING';
  
  public const STATE_READY = 'READY';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_ERROR = 'ERROR';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public $backupRegion;
  
  public $backupType;
  
  public $chainStorageBytes;
  
  public $createTime;
  
  public $description;
  
  public $enforcedRetentionEndTime;
  
  public $labels;
  
  public $name;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $sourceSnapshot;
  
  public $sourceVolume;
  
  public $state;
  
  public $volumeRegion;
  
  public $volumeUsageBytes;

  
  public function setBackupRegion($backupRegion)
  {
    $this->backupRegion = $backupRegion;
  }
  
  public function getBackupRegion()
  {
    return $this->backupRegion;
  }
  
  public function setBackupType($backupType)
  {
    $this->backupType = $backupType;
  }
  
  public function getBackupType()
  {
    return $this->backupType;
  }
  
  public function setChainStorageBytes($chainStorageBytes)
  {
    $this->chainStorageBytes = $chainStorageBytes;
  }
  
  public function getChainStorageBytes()
  {
    return $this->chainStorageBytes;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEnforcedRetentionEndTime($enforcedRetentionEndTime)
  {
    $this->enforcedRetentionEndTime = $enforcedRetentionEndTime;
  }
  
  public function getEnforcedRetentionEndTime()
  {
    return $this->enforcedRetentionEndTime;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setSourceSnapshot($sourceSnapshot)
  {
    $this->sourceSnapshot = $sourceSnapshot;
  }
  
  public function getSourceSnapshot()
  {
    return $this->sourceSnapshot;
  }
  
  public function setSourceVolume($sourceVolume)
  {
    $this->sourceVolume = $sourceVolume;
  }
  
  public function getSourceVolume()
  {
    return $this->sourceVolume;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setVolumeRegion($volumeRegion)
  {
    $this->volumeRegion = $volumeRegion;
  }
  
  public function getVolumeRegion()
  {
    return $this->volumeRegion;
  }
  
  public function setVolumeUsageBytes($volumeUsageBytes)
  {
    $this->volumeUsageBytes = $volumeUsageBytes;
  }
  
  public function getVolumeUsageBytes()
  {
    return $this->volumeUsageBytes;
  }
}


class_alias(Backup::class, 'Google_Service_NetAppFiles_Backup');
