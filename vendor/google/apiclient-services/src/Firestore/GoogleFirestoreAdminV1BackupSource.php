<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1BackupSource extends \Google\Model
{
  
  public $backup;

  
  public function setBackup($backup)
  {
    $this->backup = $backup;
  }
  
  public function getBackup()
  {
    return $this->backup;
  }
}


class_alias(GoogleFirestoreAdminV1BackupSource::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1BackupSource');
