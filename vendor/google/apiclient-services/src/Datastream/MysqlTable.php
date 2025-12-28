<?php


namespace Google\Service\Datastream;

class MysqlTable extends \Google\Collection
{
  protected $collection_key = 'mysqlColumns';
  protected $mysqlColumnsType = MysqlColumn::class;
  protected $mysqlColumnsDataType = 'array';
  
  public $table;

  
  public function setMysqlColumns($mysqlColumns)
  {
    $this->mysqlColumns = $mysqlColumns;
  }
  
  public function getMysqlColumns()
  {
    return $this->mysqlColumns;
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


class_alias(MysqlTable::class, 'Google_Service_Datastream_MysqlTable');
