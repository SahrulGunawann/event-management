<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1Backup extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_READY = 'READY';
  
  public const STATE_NOT_AVAILABLE = 'NOT_AVAILABLE';
  
  public $database;
  
  public $databaseUid;
  
  public $expireTime;
  
  public $name;
  
  public $snapshotTime;
  
  public $state;
  protected $statsType = GoogleFirestoreAdminV1Stats::class;
  protected $statsDataType = '';

  
  public function setDatabase($database)
  {
    $this->database = $database;
  }
  
  public function getDatabase()
  {
    return $this->database;
  }
  
  public function setDatabaseUid($databaseUid)
  {
    $this->databaseUid = $databaseUid;
  }
  
  public function getDatabaseUid()
  {
    return $this->databaseUid;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSnapshotTime($snapshotTime)
  {
    $this->snapshotTime = $snapshotTime;
  }
  
  public function getSnapshotTime()
  {
    return $this->snapshotTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStats(GoogleFirestoreAdminV1Stats $stats)
  {
    $this->stats = $stats;
  }
  
  public function getStats()
  {
    return $this->stats;
  }
}


class_alias(GoogleFirestoreAdminV1Backup::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1Backup');
