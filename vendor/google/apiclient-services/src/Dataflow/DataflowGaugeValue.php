<?php


namespace Google\Service\Dataflow;

class DataflowGaugeValue extends \Google\Model
{
  
  public $measuredTime;
  
  public $value;

  
  public function setMeasuredTime($measuredTime)
  {
    $this->measuredTime = $measuredTime;
  }
  
  public function getMeasuredTime()
  {
    return $this->measuredTime;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(DataflowGaugeValue::class, 'Google_Service_Dataflow_DataflowGaugeValue');
