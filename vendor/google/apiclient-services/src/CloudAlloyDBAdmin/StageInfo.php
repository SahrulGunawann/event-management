<?php


namespace Google\Service\CloudAlloyDBAdmin;

class StageInfo extends \Google\Model
{
  
  public const STAGE_STAGE_UNSPECIFIED = 'STAGE_UNSPECIFIED';
  
  public const STAGE_ALLOYDB_PRECHECK = 'ALLOYDB_PRECHECK';
  
  public const STAGE_PG_UPGRADE_CHECK = 'PG_UPGRADE_CHECK';
  
  public const STAGE_PREPARE_FOR_UPGRADE = 'PREPARE_FOR_UPGRADE';
  
  public const STAGE_PRIMARY_INSTANCE_UPGRADE = 'PRIMARY_INSTANCE_UPGRADE';
  
  public const STAGE_READ_POOL_INSTANCES_UPGRADE = 'READ_POOL_INSTANCES_UPGRADE';
  
  public const STAGE_ROLLBACK = 'ROLLBACK';
  
  public const STAGE_CLEANUP = 'CLEANUP';
  
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATUS_NOT_STARTED = 'NOT_STARTED';
  
  public const STATUS_IN_PROGRESS = 'IN_PROGRESS';
  
  public const STATUS_SUCCESS = 'SUCCESS';
  
  public const STATUS_FAILED = 'FAILED';
  
  public const STATUS_PARTIAL_SUCCESS = 'PARTIAL_SUCCESS';
  
  public const STATUS_CANCEL_IN_PROGRESS = 'CANCEL_IN_PROGRESS';
  
  public const STATUS_CANCELLED = 'CANCELLED';
  
  public $logsUrl;
  
  public $stage;
  
  public $status;

  
  public function setLogsUrl($logsUrl)
  {
    $this->logsUrl = $logsUrl;
  }
  
  public function getLogsUrl()
  {
    return $this->logsUrl;
  }
  
  public function setStage($stage)
  {
    $this->stage = $stage;
  }
  
  public function getStage()
  {
    return $this->stage;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(StageInfo::class, 'Google_Service_CloudAlloyDBAdmin_StageInfo');
