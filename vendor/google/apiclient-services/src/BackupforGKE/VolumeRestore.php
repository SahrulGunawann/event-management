<?php


namespace Google\Service\BackupforGKE;

class VolumeRestore extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_RESTORING = 'RESTORING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_DELETING = 'DELETING';
  
  public const VOLUME_TYPE_VOLUME_TYPE_UNSPECIFIED = 'VOLUME_TYPE_UNSPECIFIED';
  
  public const VOLUME_TYPE_GCE_PERSISTENT_DISK = 'GCE_PERSISTENT_DISK';
  
  public $completeTime;
  
  public $createTime;
  
  public $etag;
  
  public $name;
  
  public $state;
  
  public $stateMessage;
  protected $targetPvcType = NamespacedName::class;
  protected $targetPvcDataType = '';
  
  public $uid;
  
  public $updateTime;
  
  public $volumeBackup;
  
  public $volumeHandle;
  
  public $volumeType;

  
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
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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
  
  public function setTargetPvc(NamespacedName $targetPvc)
  {
    $this->targetPvc = $targetPvc;
  }
  
  public function getTargetPvc()
  {
    return $this->targetPvc;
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
  
  public function setVolumeBackup($volumeBackup)
  {
    $this->volumeBackup = $volumeBackup;
  }
  
  public function getVolumeBackup()
  {
    return $this->volumeBackup;
  }
  
  public function setVolumeHandle($volumeHandle)
  {
    $this->volumeHandle = $volumeHandle;
  }
  
  public function getVolumeHandle()
  {
    return $this->volumeHandle;
  }
  
  public function setVolumeType($volumeType)
  {
    $this->volumeType = $volumeType;
  }
  
  public function getVolumeType()
  {
    return $this->volumeType;
  }
}


class_alias(VolumeRestore::class, 'Google_Service_BackupforGKE_VolumeRestore');
