<?php


namespace Google\Service\Datastream;

class SqlServerSchema extends \Google\Collection
{
  protected $collection_key = 'tables';
  
  public $schema;
  protected $tablesType = SqlServerTable::class;
  protected $tablesDataType = 'array';

  
  public function setSchema($schema)
  {
    $this->schema = $schema;
  }
  
  public function getSchema()
  {
    return $this->schema;
  }
  
  public function setTables($tables)
  {
    $this->tables = $tables;
  }
  
  public function getTables()
  {
    return $this->tables;
  }
}


class_alias(SqlServerSchema::class, 'Google_Service_Datastream_SqlServerSchema');
