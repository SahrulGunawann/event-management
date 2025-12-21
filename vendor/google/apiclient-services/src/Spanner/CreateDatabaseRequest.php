<?php


namespace Google\Service\Spanner;

class CreateDatabaseRequest extends \Google\Collection
{
  
  public const DATABASE_DIALECT_DATABASE_DIALECT_UNSPECIFIED = 'DATABASE_DIALECT_UNSPECIFIED';
  
  public const DATABASE_DIALECT_GOOGLE_STANDARD_SQL = 'GOOGLE_STANDARD_SQL';
  
  public const DATABASE_DIALECT_POSTGRESQL = 'POSTGRESQL';
  protected $collection_key = 'extraStatements';
  
  public $createStatement;
  
  public $databaseDialect;
  protected $encryptionConfigType = EncryptionConfig::class;
  protected $encryptionConfigDataType = '';
  
  public $extraStatements;
  
  public $protoDescriptors;

  
  public function setCreateStatement($createStatement)
  {
    $this->createStatement = $createStatement;
  }
  
  public function getCreateStatement()
  {
    return $this->createStatement;
  }
  
  public function setDatabaseDialect($databaseDialect)
  {
    $this->databaseDialect = $databaseDialect;
  }
  
  public function getDatabaseDialect()
  {
    return $this->databaseDialect;
  }
  
  public function setEncryptionConfig(EncryptionConfig $encryptionConfig)
  {
    $this->encryptionConfig = $encryptionConfig;
  }
  
  public function getEncryptionConfig()
  {
    return $this->encryptionConfig;
  }
  
  public function setExtraStatements($extraStatements)
  {
    $this->extraStatements = $extraStatements;
  }
  
  public function getExtraStatements()
  {
    return $this->extraStatements;
  }
  
  public function setProtoDescriptors($protoDescriptors)
  {
    $this->protoDescriptors = $protoDescriptors;
  }
  
  public function getProtoDescriptors()
  {
    return $this->protoDescriptors;
  }
}


class_alias(CreateDatabaseRequest::class, 'Google_Service_Spanner_CreateDatabaseRequest');
