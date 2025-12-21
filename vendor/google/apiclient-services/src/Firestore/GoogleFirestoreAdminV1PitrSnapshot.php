<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1PitrSnapshot extends \Google\Model
{
  
  public $database;
  
  public $databaseUid;
  
  public $snapshotTime;

  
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
  
  public function setSnapshotTime($snapshotTime)
  {
    $this->snapshotTime = $snapshotTime;
  }
  
  public function getSnapshotTime()
  {
    return $this->snapshotTime;
  }
}


class_alias(GoogleFirestoreAdminV1PitrSnapshot::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1PitrSnapshot');
