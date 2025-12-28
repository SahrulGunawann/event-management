<?php


namespace Google\Service\PubsubLite;

class PartitionConfig extends \Google\Model
{
  protected $capacityType = Capacity::class;
  protected $capacityDataType = '';
  
  public $count;
  
  public $scale;

  
  public function setCapacity(Capacity $capacity)
  {
    $this->capacity = $capacity;
  }
  
  public function getCapacity()
  {
    return $this->capacity;
  }
  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setScale($scale)
  {
    $this->scale = $scale;
  }
  
  public function getScale()
  {
    return $this->scale;
  }
}


class_alias(PartitionConfig::class, 'Google_Service_PubsubLite_PartitionConfig');
