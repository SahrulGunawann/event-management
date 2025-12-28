<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1SourceInfo extends \Google\Model
{
  protected $backupType = GoogleFirestoreAdminV1BackupSource::class;
  protected $backupDataType = '';
  
  public $operation;

  
  public function setBackup(GoogleFirestoreAdminV1BackupSource $backup)
  {
    $this->backup = $backup;
  }
  
  public function getBackup()
  {
    return $this->backup;
  }
  
  public function setOperation($operation)
  {
    $this->operation = $operation;
  }
  
  public function getOperation()
  {
    return $this->operation;
  }
}


class_alias(GoogleFirestoreAdminV1SourceInfo::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1SourceInfo');
