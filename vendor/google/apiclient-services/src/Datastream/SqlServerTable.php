<?php


namespace Google\Service\Datastream;

class SqlServerTable extends \Google\Collection
{
  protected $collection_key = 'columns';
  protected $columnsType = SqlServerColumn::class;
  protected $columnsDataType = 'array';
  
  public $table;

  
  public function setColumns($columns)
  {
    $this->columns = $columns;
  }
  
  public function getColumns()
  {
    return $this->columns;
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


class_alias(SqlServerTable::class, 'Google_Service_Datastream_SqlServerTable');
