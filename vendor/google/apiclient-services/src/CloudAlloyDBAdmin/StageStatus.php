<?php


namespace Google\Service\CloudAlloyDBAdmin;

class StageStatus extends \Google\Model
{
  
  public const STAGE_STAGE_UNSPECIFIED = 'STAGE_UNSPECIFIED';
  
  public const STAGE_ALLOYDB_PRECHECK = 'ALLOYDB_PRECHECK';
  
  public const STAGE_PG_UPGRADE_CHECK = 'PG_UPGRADE_CHECK';
  
  public const STAGE_PREPARE_FOR_UPGRADE = 'PREPARE_FOR_UPGRADE';
  
  public const STAGE_PRIMARY_INSTANCE_UPGRADE = 'PRIMARY_INSTANCE_UPGRADE';
  
  public const STAGE_READ_POOL_INSTANCES_UPGRADE = 'READ_POOL_INSTANCES_UPGRADE';
  
  public const STAGE_ROLLBACK = 'ROLLBACK';
  
  public const STAGE_CLEANUP = 'CLEANUP';
  
  public const STATE_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATE_NOT_STARTED = 'NOT_STARTED';
  
  public const STATE_IN_PROGRESS = 'IN_PROGRESS';
  
  public const STATE_SUCCESS = 'SUCCESS';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_PARTIAL_SUCCESS = 'PARTIAL_SUCCESS';
  
  public const STATE_CANCEL_IN_PROGRESS = 'CANCEL_IN_PROGRESS';
  
  public const STATE_CANCELLED = 'CANCELLED';
  protected $readPoolInstancesUpgradeType = ReadPoolInstancesUpgradeStageStatus::class;
  protected $readPoolInstancesUpgradeDataType = '';
  
  public $stage;
  
  public $state;

  
  public function setReadPoolInstancesUpgrade(ReadPoolInstancesUpgradeStageStatus $readPoolInstancesUpgrade)
  {
    $this->readPoolInstancesUpgrade = $readPoolInstancesUpgrade;
  }
  
  public function getReadPoolInstancesUpgrade()
  {
    return $this->readPoolInstancesUpgrade;
  }
  
  public function setStage($stage)
  {
    $this->stage = $stage;
  }
  
  public function getStage()
  {
    return $this->stage;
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


class_alias(StageStatus::class, 'Google_Service_CloudAlloyDBAdmin_StageStatus');
