<?php


namespace Google\Service\Datastream;

class PostgresqlSchema extends \Google\Collection
{
  protected $collection_key = 'postgresqlTables';
  protected $postgresqlTablesType = PostgresqlTable::class;
  protected $postgresqlTablesDataType = 'array';
  
  public $schema;

  
  public function setPostgresqlTables($postgresqlTables)
  {
    $this->postgresqlTables = $postgresqlTables;
  }
  
  public function getPostgresqlTables()
  {
    return $this->postgresqlTables;
  }
  
  public function setSchema($schema)
  {
    $this->schema = $schema;
  }
  
  public function getSchema()
  {
    return $this->schema;
  }
}


class_alias(PostgresqlSchema::class, 'Google_Service_Datastream_PostgresqlSchema');
