<?php


namespace Google\Service\Backupdr;

class BackupPlanRevision extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_INACTIVE = 'INACTIVE';
  protected $backupPlanSnapshotType = BackupPlan::class;
  protected $backupPlanSnapshotDataType = '';
  
  public $createTime;
  
  public $name;
  
  public $revisionId;
  
  public $state;

  
  public function setBackupPlanSnapshot(BackupPlan $backupPlanSnapshot)
  {
    $this->backupPlanSnapshot = $backupPlanSnapshot;
  }
  
  public function getBackupPlanSnapshot()
  {
    return $this->backupPlanSnapshot;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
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


class_alias(BackupPlanRevision::class, 'Google_Service_Backupdr_BackupPlanRevision');
