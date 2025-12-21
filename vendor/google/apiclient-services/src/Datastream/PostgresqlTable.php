<?php


namespace Google\Service\Datastream;

class PostgresqlTable extends \Google\Collection
{
  protected $collection_key = 'postgresqlColumns';
  protected $postgresqlColumnsType = PostgresqlColumn::class;
  protected $postgresqlColumnsDataType = 'array';
  
  public $table;

  
  public function setPostgresqlColumns($postgresqlColumns)
  {
    $this->postgresqlColumns = $postgresqlColumns;
  }
  
  public function getPostgresqlColumns()
  {
    return $this->postgresqlColumns;
  }
  
  public function setTable($table)
  {
    $this->table = $table;
  }
  
  public function getTable()
  {
    return $this->table;
  }
}


class_alias(PostgresqlTable::class, 'Google_Service_Datastream_PostgresqlTable');
