<?php


namespace Google\Service\Spanner;

class KeySet extends \Google\Collection
{
  protected $collection_key = 'ranges';
  
  public $all;
  
  public $keys;
  protected $rangesType = KeyRange::class;
  protected $rangesDataType = 'array';

  
  public function setAll($all)
  {
    $this->all = $all;
  }
  
  public function getAll()
  {
    return $this->all;
  }
  
  public function setKeys($keys)
  {
    $this->keys = $keys;
  }
  
  public function getKeys()
  {
    return $this->keys;
  }
  
  public function setRanges($ranges)
  {
    $this->ranges = $ranges;
  }
  
  public function getRanges()
  {
    return $this->ranges;
  }
}


class_alias(KeySet::class, 'Google_Service_Spanner_KeySet');
