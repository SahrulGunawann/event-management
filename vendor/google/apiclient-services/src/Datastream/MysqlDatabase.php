<?php


namespace Google\Service\Datastream;

class MysqlDatabase extends \Google\Collection
{
  protected $collection_key = 'mysqlTables';
  
  public $database;
  protected $mysqlTablesType = MysqlTable::class;
  protected $mysqlTablesDataType = 'array';

  
  public function setDatabase($database)
  {
    $this->database = $database;
  }
  
  public function getDatabase()
  {
    return $this->database;
  }
  
  public function setMysqlTables($mysqlTables)
  {
    $this->mysqlTables = $mysqlTables;
  }
  
  public function getMysqlTables()
  {
    return $this->mysqlTables;
  }
}


class_alias(MysqlDatabase::class, 'Google_Service_Datastream_MysqlDatabase');
