<?php


namespace Google\Service\FirebaseDataConnect;

class PostgreSql extends \Google\Model
{
  
  public const SCHEMA_MIGRATION_SQL_SCHEMA_MIGRATION_UNSPECIFIED = 'SQL_SCHEMA_MIGRATION_UNSPECIFIED';
  
  public const SCHEMA_MIGRATION_MIGRATE_COMPATIBLE = 'MIGRATE_COMPATIBLE';
  
  public const SCHEMA_VALIDATION_SQL_SCHEMA_VALIDATION_UNSPECIFIED = 'SQL_SCHEMA_VALIDATION_UNSPECIFIED';
  
  public const SCHEMA_VALIDATION_NONE = 'NONE';
  
  public const SCHEMA_VALIDATION_STRICT = 'STRICT';
  
  public const SCHEMA_VALIDATION_COMPATIBLE = 'COMPATIBLE';
  protected $cloudSqlType = CloudSqlInstance::class;
  protected $cloudSqlDataType = '';
  
  public $database;
  
  public $ephemeral;
  
  public $schemaMigration;
  
  public $schemaValidation;
  
  public $unlinked;

  
  public function setCloudSql(CloudSqlInstance $cloudSql)
  {
    $this->cloudSql = $cloudSql;
  }
  
  public function getCloudSql()
  {
    return $this->cloudSql;
  }
  
  public function setDatabase($database)
  {
    $this->database = $database;
  }
  
  public function getDatabase()
  {
    return $this->database;
  }
  
  public function setEphemeral($ephemeral)
  {
    $this->ephemeral = $ephemeral;
  }
  
  public function getEphemeral()
  {
    return $this->ephemeral;
  }
  
  public function setSchemaMigration($schemaMigration)
  {
    $this->schemaMigration = $schemaMigration;
  }
  
  public function getSchemaMigration()
  {
    return $this->schemaMigration;
  }
  
  public function setSchemaValidation($schemaValidation)
  {
    $this->schemaValidation = $schemaValidation;
  }
  
  public function getSchemaValidation()
  {
    return $this->schemaValidation;
  }
  
  public function setUnlinked($unlinked)
  {
    $this->unlinked = $unlinked;
  }
  
  public function getUnlinked()
  {
    return $this->unlinked;
  }
}


class_alias(PostgreSql::class, 'Google_Service_FirebaseDataConnect_PostgreSql');
