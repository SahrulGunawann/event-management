<?php


namespace Google\Service\BackupforGKE;

class VolumeBackup extends \Google\Model
{
  
  public const FORMAT_VOLUME_BACKUP_FORMAT_UNSPECIFIED = 'VOLUME_BACKUP_FORMAT_UNSPECIFIED';
  
  public const FORMAT_GCE_PERSISTENT_DISK = 'GCE_PERSISTENT_DISK';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_SNAPSHOTTING = 'SNAPSHOTTING';
  
  public const STATE_UPLOADING = 'UPLOADING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_CLEANED_UP = 'CLEANED_UP';
  
  public $completeTime;
  
  public $createTime;
  
  public $diskSizeBytes;
  
  public $etag;
  
  public $format;
  
  public $name;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  protected $sourcePvcType = NamespacedName::class;
  protected $sourcePvcDataType = '';
  
  public $state;
  
  public $stateMessage;
  
  public $storageBytes;
  
  public $uid;
  
  public $updateTime;
  
  public $volumeBackupHandle;

  
  public function setCompleteTime($completeTime)
  {
    $this->completeTime = $completeTime;
  }
  
  public function getCompleteTime()
  {
    return $this->completeTime;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDiskSizeBytes($diskSizeBytes)
  {
    $this->diskSizeBytes = $diskSizeBytes;
  }
  
  public function getDiskSizeBytes()
  {
    return $this->diskSizeBytes;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setFormat($format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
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
  
  public function setSourcePvc(NamespacedName $sourcePvc)
  {
    $this->sourcePvc = $sourcePvc;
  }
  
  public function getSourcePvc()
  {
    return $this->sourcePvc;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateMessage($stateMessage)
  {
    $this->stateMessage = $stateMessage;
  }
  
  public function getStateMessage()
  {
    return $this->stateMessage;
  }
  
  public function setStorageBytes($storageBytes)
  {
    $this->storageBytes = $storageBytes;
  }
  
  public function getStorageBytes()
  {
    return $this->storageBytes;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVolumeBackupHandle($volumeBackupHandle)
  {
    $this->volumeBackupHandle = $volumeBackupHandle;
  }
  
  public function getVolumeBackupHandle()
  {
    return $this->volumeBackupHandle;
  }
}


class_alias(VolumeBackup::class, 'Google_Service_BackupforGKE_VolumeBackup');
