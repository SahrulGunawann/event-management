<?php


namespace Google\Service\CloudRedis;

class PersistenceConfig extends \Google\Model
{
  
  public const PERSISTENCE_MODE_PERSISTENCE_MODE_UNSPECIFIED = 'PERSISTENCE_MODE_UNSPECIFIED';
  
  public const PERSISTENCE_MODE_DISABLED = 'DISABLED';
  
  public const PERSISTENCE_MODE_RDB = 'RDB';
  
  public const RDB_SNAPSHOT_PERIOD_SNAPSHOT_PERIOD_UNSPECIFIED = 'SNAPSHOT_PERIOD_UNSPECIFIED';
  
  public const RDB_SNAPSHOT_PERIOD_ONE_HOUR = 'ONE_HOUR';
  
  public const RDB_SNAPSHOT_PERIOD_SIX_HOURS = 'SIX_HOURS';
  
  public const RDB_SNAPSHOT_PERIOD_TWELVE_HOURS = 'TWELVE_HOURS';
  
  public const RDB_SNAPSHOT_PERIOD_TWENTY_FOUR_HOURS = 'TWENTY_FOUR_HOURS';
  
  public $persistenceMode;
  
  public $rdbNextSnapshotTime;
  
  public $rdbSnapshotPeriod;
  
  public $rdbSnapshotStartTime;

  
  public function setPersistenceMode($persistenceMode)
  {
    $this->persistenceMode = $persistenceMode;
  }
  
  public function getPersistenceMode()
  {
    return $this->persistenceMode;
  }
  
  public function setRdbNextSnapshotTime($rdbNextSnapshotTime)
  {
    $this->rdbNextSnapshotTime = $rdbNextSnapshotTime;
  }
  
  public function getRdbNextSnapshotTime()
  {
    return $this->rdbNextSnapshotTime;
  }
  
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


class_alias(PersistenceConfig::class, 'Google_Service_CloudRedis_PersistenceConfig');
