<?php


namespace Google\Service\Dataflow;

class IntegerGauge extends \Google\Model
{
  
  public $timestamp;
  protected $valueType = SplitInt64::class;
  protected $valueDataType = '';

  
  public function setTimestamp($timestamp)
  {
    $this->timestamp = $timestamp;
  }
  
  public function getTimestamp()
  {
    return $this->timestamp;
  }
  
  public function setValue(SplitInt64 $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(IntegerGauge::class, 'Google_Service_Dataflow_IntegerGauge');
