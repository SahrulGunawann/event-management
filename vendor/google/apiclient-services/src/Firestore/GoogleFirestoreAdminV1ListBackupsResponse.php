<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1ListBackupsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $backupsType = GoogleFirestoreAdminV1Backup::class;
  protected $backupsDataType = 'array';
  
  public $unreachable;

  
  public function setBackups($backups)
  {
    $this->backups = $backups;
  }
  
  public function getBackups()
  {
    return $this->backups;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(GoogleFirestoreAdminV1ListBackupsResponse::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1ListBackupsResponse');
