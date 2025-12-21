<?php


namespace Google\Service\Spanner;

class SplitPoints extends \Google\Collection
{
  protected $collection_key = 'keys';
  
  public $expireTime;
  
  public $index;
  protected $keysType = Key::class;
  protected $keysDataType = 'array';
  
  public $table;

  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
  
  public function setKeys($keys)
  {
    $this->keys = $keys;
  }
  
  public function getKeys()
  {
    return $this->keys;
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


class_alias(SplitPoints::class, 'Google_Service_Spanner_SplitPoints');
