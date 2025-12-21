<?php


namespace Google\Service\DatabaseMigrationService;

class SourceObjectIdentifier extends \Google\Model
{
  
  public const TYPE_MIGRATION_JOB_OBJECT_TYPE_UNSPECIFIED = 'MIGRATION_JOB_OBJECT_TYPE_UNSPECIFIED';
  
  public const TYPE_DATABASE = 'DATABASE';
  
  public const TYPE_SCHEMA = 'SCHEMA';
  
  public const TYPE_TABLE = 'TABLE';
  
  public $database;
  
  public $schema;
  
  public $table;
  
  public $type;

  
  public function setDatabase($database)
  {
    $this->database = $database;
  }
  
  public function getDatabase()
  {
    return $this->database;
  }
  
  public function setSchema($schema)
  {
    $this->schema = $schema;
  }
  
  public function getSchema()
  {
    return $this->schema;
  }
  
  public function setTable($table)
  {
    $this->table = $table;
  }
  
  public function getTable()
  {
    return $this->table;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(SourceObjectIdentifier::class, 'Google_Service_DatabaseMigrationService_SourceObjectIdentifier');
