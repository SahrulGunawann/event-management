<?php


namespace Google\Service\CloudRedis;

class RDBConfig extends \Google\Model
{
  
  public const RDB_SNAPSHOT_PERIOD_SNAPSHOT_PERIOD_UNSPECIFIED = 'SNAPSHOT_PERIOD_UNSPECIFIED';
  
  public const RDB_SNAPSHOT_PERIOD_ONE_HOUR = 'ONE_HOUR';
  
  public const RDB_SNAPSHOT_PERIOD_SIX_HOURS = 'SIX_HOURS';
  
  public const RDB_SNAPSHOT_PERIOD_TWELVE_HOURS = 'TWELVE_HOURS';
  
  public const RDB_SNAPSHOT_PERIOD_TWENTY_FOUR_HOURS = 'TWENTY_FOUR_HOURS';
  
  public $rdbSnapshotPeriod;
  
  public $rdbSnapshotStartTime;

  
  public function setRdbSnapshotPeriod($rdbSnapshotPeriod)
  {
    $this->rdbSnapshotPeriod = $rdbSnapshotPeriod;
  }
  
  public function getRdbSnapshotPeriod()
  {
    return $this->rdbSnapshotPeriod;
  }
  
  public function setRdbSnapshotStartTime($rdbSnapshotStartTime)
  {
    $this->rdbSnapshotStartTime = $rdbSnapshotStartTime;
  }
  
  public function getRdbSnapshotStartTime()
  {
    return $this->rdbSnapshotStartTime;
  }
}


class_alias(RDBConfig::class, 'Google_Service_CloudRedis_RDBConfig');
