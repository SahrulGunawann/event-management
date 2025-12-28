<?php


namespace Google\Service\Compute;

class AcceleratorTypeAggregatedListWarningData extends \Google\Model
{
  
  public $key;
  
  public $value;

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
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


class_alias(AcceleratorTypeAggregatedListWarningData::class, 'Google_Service_Compute_AcceleratorTypeAggregatedListWarningData');
