<?php


namespace Google\Service\Spanner;

class Delete extends \Google\Model
{
  protected $keySetType = KeySet::class;
  protected $keySetDataType = '';
  
  public $table;

  
  public function setKeySet(KeySet $keySet)
  {
    $this->keySet = $keySet;
  }
  
  public function getKeySet()
  {
    return $this->keySet;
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


class_alias(Delete::class, 'Google_Service_Spanner_Delete');
