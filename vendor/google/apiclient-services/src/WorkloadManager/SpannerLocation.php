<?php


namespace Google\Service\WorkloadManager;

class SpannerLocation extends \Google\Collection
{
  protected $collection_key = 'dbName';
  
  public $backupName;
  
  public $dbName;

  
  public function setBackupName($backupName)
  {
    $this->backupName = $backupName;
  }
  
  public function getBackupName()
  {
    return $this->backupName;
  }
  
  public function setDbName($dbName)
  {
    $this->dbName = $dbName;
  }
  
  public function getDbName()
  {
    return $this->dbName;
  }
}


class_alias(SpannerLocation::class, 'Google_Service_WorkloadManager_SpannerLocation');
