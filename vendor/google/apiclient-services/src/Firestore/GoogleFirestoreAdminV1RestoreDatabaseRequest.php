<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1RestoreDatabaseRequest extends \Google\Model
{
  
  public $backup;
  
  public $databaseId;
  protected $encryptionConfigType = GoogleFirestoreAdminV1EncryptionConfig::class;
  protected $encryptionConfigDataType = '';
  
  public $tags;

  
  public function setBackup($backup)
  {
    $this->backup = $backup;
  }
  
  public function getBackup()
  {
    return $this->backup;
  }
  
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
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
}


class_alias(GoogleFirestoreAdminV1RestoreDatabaseRequest::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1RestoreDatabaseRequest');
