<?php


namespace Google\Service\DatabaseMigrationService;

class MigrationJobObject extends \Google\Model
{
  
  public const PHASE_PHASE_UNSPECIFIED = 'PHASE_UNSPECIFIED';
  
  public const PHASE_FULL_DUMP = 'FULL_DUMP';
  
  public const PHASE_CDC = 'CDC';
  
  public const PHASE_READY_FOR_PROMOTE = 'READY_FOR_PROMOTE';
  
  public const PHASE_PROMOTE_IN_PROGRESS = 'PROMOTE_IN_PROGRESS';
  
  public const PHASE_PROMOTED = 'PROMOTED';
  
  public const PHASE_DIFF_BACKUP = 'DIFF_BACKUP';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_NOT_STARTED = 'NOT_STARTED';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_STOPPING = 'STOPPING';
  
  public const STATE_STOPPED = 'STOPPED';
  
  public const STATE_RESTARTING = 'RESTARTING';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_REMOVING = 'REMOVING';
  
  public const STATE_NOT_SELECTED = 'NOT_SELECTED';
  
  public const STATE_COMPLETED = 'COMPLETED';
  
  public $createTime;
  protected $errorType = Status::class;
  protected $errorDataType = '';
  protected $heterogeneousMetadataType = HeterogeneousMetadata::class;
  protected $heterogeneousMetadataDataType = '';
  
  public $name;
  
  public $phase;
  protected $sourceObjectType = SourceObjectIdentifier::class;
  protected $sourceObjectDataType = '';
  
  public $state;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setHeterogeneousMetadata(HeterogeneousMetadata $heterogeneousMetadata)
  {
    $this->heterogeneousMetadata = $heterogeneousMetadata;
  }
  
  public function getHeterogeneousMetadata()
  {
    return $this->heterogeneousMetadata;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPhase($phase)
  {
    $this->phase = $phase;
  }
  
  public function getPhase()
  {
    return $this->phase;
  }
  
  public function setSourceObject(SourceObjectIdentifier $sourceObject)
  {
    $this->sourceObject = $sourceObject;
  }
  
  public function getSourceObject()
  {
    return $this->sourceObject;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(MigrationJobObject::class, 'Google_Service_DatabaseMigrationService_MigrationJobObject');
