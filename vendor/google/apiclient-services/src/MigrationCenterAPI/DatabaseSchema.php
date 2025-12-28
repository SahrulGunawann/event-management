<?php


namespace Google\Service\MigrationCenterAPI;

class DatabaseSchema extends \Google\Collection
{
  protected $collection_key = 'objects';
  protected $mysqlType = MySqlSchemaDetails::class;
  protected $mysqlDataType = '';
  protected $objectsType = DatabaseObjects::class;
  protected $objectsDataType = 'array';
  protected $postgresqlType = PostgreSqlSchemaDetails::class;
  protected $postgresqlDataType = '';
  
  public $schemaName;
  protected $sqlServerType = SqlServerSchemaDetails::class;
  protected $sqlServerDataType = '';
  
  public $tablesSizeBytes;

  
  public function setMysql(MySqlSchemaDetails $mysql)
  {
    $this->mysql = $mysql;
  }
  
  public function getMysql()
  {
    return $this->mysql;
  }
  
  public function setObjects($objects)
  {
    $this->objects = $objects;
  }
  
  public function getObjects()
  {
    return $this->objects;
  }
  
  public function setPostgresql(PostgreSqlSchemaDetails $postgresql)
  {
    $this->postgresql = $postgresql;
  }
  
  public function getPostgresql()
  {
    return $this->postgresql;
  }
  
  public function setSchemaName($schemaName)
  {
    $this->schemaName = $schemaName;
  }
  
  public function getSchemaName()
  {
    return $this->schemaName;
  }
  
  public function setSqlServer(SqlServerSchemaDetails $sqlServer)
  {
    $this->sqlServer = $sqlServer;
  }
  
  public function getSqlServer()
  {
    return $this->sqlServer;
  }
  
  public function setTablesSizeBytes($tablesSizeBytes)
  {
    $this->tablesSizeBytes = $tablesSizeBytes;
  }
  
  public function getTablesSizeBytes()
  {
    return $this->tablesSizeBytes;
  }
}


class_alias(DatabaseSchema::class, 'Google_Service_MigrationCenterAPI_DatabaseSchema');
