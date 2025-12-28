<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1CloneDatabaseRequest extends \Google\Model
{
  
  public $databaseId;
  protected $encryptionConfigType = GoogleFirestoreAdminV1EncryptionConfig::class;
  protected $encryptionConfigDataType = '';
  protected $pitrSnapshotType = GoogleFirestoreAdminV1PitrSnapshot::class;
  protected $pitrSnapshotDataType = '';
  
  public $tags;

  
  public function setDatabaseId($databaseId)
  {
    $this->databaseId = $databaseId;
  }
  
  public function getDatabaseId()
  {
    return $this->databaseId;
  }
  
  public function setEncryptionConfig(GoogleFirestoreAdminV1EncryptionConfig $encryptionConfig)
  {
    $this->encryptionConfig = $encryptionConfig;
  }
  
  public function getEncryptionConfig()
  {
    return $this->encryptionConfig;
  }
  
  public function setPitrSnapshot(GoogleFirestoreAdminV1PitrSnapshot $pitrSnapshot)
  {
    $this->pitrSnapshot = $pitrSnapshot;
  }
  
  public function getPitrSnapshot()
  {
    return $this->pitrSnapshot;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
}


class_alias(GoogleFirestoreAdminV1CloneDatabaseRequest::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1CloneDatabaseRequest');
