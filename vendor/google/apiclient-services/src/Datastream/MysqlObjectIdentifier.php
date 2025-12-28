<?php


namespace Google\Service\Datastream;

class MysqlObjectIdentifier extends \Google\Model
{
  
  public $database;
  
  public $table;

  
  public function setDatabase($database)
  {
    $this->database = $database;
  }
  
  public function getDatabase()
  {
    return $this->database;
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


class_alias(MysqlObjectIdentifier::class, 'Google_Service_Datastream_MysqlObjectIdentifier');
