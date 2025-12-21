<?php


namespace Google\Service\Fitness;

class Value extends \Google\Collection
{
  protected $collection_key = 'mapVal';
  
  public $fpVal;
  
  public $intVal;
  protected $mapValType = ValueMapValEntry::class;
  protected $mapValDataType = 'array';
  
  public $stringVal;

  public function setFpVal($fpVal)
  {
    $this->fpVal = $fpVal;
  }
  public function getFpVal()
  {
    return $this->fpVal;
  }
  
  public function setIntVal($intVal)
  {
    $this->intVal = $intVal;
  }
  
  public function getIntVal()
  {
    return $this->intVal;
  }
  
  public function setMapVal($mapVal)
  {
    $this->mapVal = $mapVal;
  }
  
  public function getMapVal()
  {
    return $this->mapVal;
  }
  
  public function setStringVal($stringVal)
  {
    $this->stringVal = $stringVal;
  }
  
  public function getStringVal()
  {
    return $this->stringVal;
  }
}


class_alias(Value::class, 'Google_Service_Fitness_Value');
