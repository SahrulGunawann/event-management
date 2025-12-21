<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1ListBackupSchedulesResponse extends \Google\Collection
{
  protected $collection_key = 'backupSchedules';
  protected $backupSchedulesType = GoogleFirestoreAdminV1BackupSchedule::class;
  protected $backupSchedulesDataType = 'array';

  
  public function setBackupSchedules($backupSchedules)
  {
    $this->backupSchedules = $backupSchedules;
  }
  
  public function getBackupSchedules()
  {
    return $this->backupSchedules;
  }
}


class_alias(GoogleFirestoreAdminV1ListBackupSchedulesResponse::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1ListBackupSchedulesResponse');
