<?php


namespace Google\Service\DatabaseMigrationService;

class SqlServerDatabaseBackup extends \Google\Model
{
  
  public $database;
  protected $encryptionOptionsType = SqlServerEncryptionOptions::class;
  protected $encryptionOptionsDataType = '';

  
  public function setDatabase($database)
  {
    $this->database = $database;
  }
  
  public function getDatabase()
  {
    return $this->database;
  }
  
  public function setEncryptionOptions(SqlServerEncryptionOptions $encryptionOptions)
  {
    $this->encryptionOptions = $encryptionOptions;
  }
  
  public function getEncryptionOptions()
  {
    return $this->encryptionOptions;
  }
}


class_alias(SqlServerDatabaseBackup::class, 'Google_Service_DatabaseMigrationService_SqlServerDatabaseBackup');
