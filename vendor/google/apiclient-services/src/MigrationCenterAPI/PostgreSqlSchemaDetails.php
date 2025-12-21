<?php


namespace Google\Service\MigrationCenterAPI;

class PostgreSqlSchemaDetails extends \Google\Collection
{
  protected $collection_key = 'postgresqlExtensions';
  
  public $foreignTablesCount;
  protected $postgresqlExtensionsType = PostgreSqlExtension::class;
  protected $postgresqlExtensionsDataType = 'array';

  
  public function setForeignTablesCount($foreignTablesCount)
  {
    $this->foreignTablesCount = $foreignTablesCount;
  }
  
  public function getForeignTablesCount()
  {
    return $this->foreignTablesCount;
  }
  
  public function setPostgresqlExtensions($postgresqlExtensions)
  {
    $this->postgresqlExtensions = $postgresqlExtensions;
  }
  
  public function getPostgresqlExtensions()
  {
    return $this->postgresqlExtensions;
  }
}


class_alias(PostgreSqlSchemaDetails::class, 'Google_Service_MigrationCenterAPI_PostgreSqlSchemaDetails');
