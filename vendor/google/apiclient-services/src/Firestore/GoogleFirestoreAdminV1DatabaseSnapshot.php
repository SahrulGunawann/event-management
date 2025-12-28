<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1DatabaseSnapshot extends \Google\Model
{
  
  public $database;
  
  public $snapshotTime;

  
  public function setDatabase($database)
  {
    $this->database = $database;
  }
  
  public function getDatabase()
  {
    return $this->database;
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


class_alias(GoogleFirestoreAdminV1DatabaseSnapshot::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1DatabaseSnapshot');
