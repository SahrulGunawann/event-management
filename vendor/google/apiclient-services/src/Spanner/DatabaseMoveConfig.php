<?php


namespace Google\Service\Spanner;

class DatabaseMoveConfig extends \Google\Model
{
  
  public $databaseId;
  protected $encryptionConfigType = InstanceEncryptionConfig::class;
  protected $encryptionConfigDataType = '';

  
  public function setDatabaseId($databaseId)
  {
    $this->databaseId = $databaseId;
  }
  
  public function getDatabaseId()
  {
    return $this->databaseId;
  }
  
  public function setEncryptionConfig(InstanceEncryptionConfig $encryptionConfig)
  {
    $this->encryptionConfig = $encryptionConfig;
  }
  
  public function getEncryptionConfig()
  {
    return $this->encryptionConfig;
  }
}


class_alias(DatabaseMoveConfig::class, 'Google_Service_Spanner_DatabaseMoveConfig');
