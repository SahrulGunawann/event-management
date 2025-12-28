<?php


namespace Google\Service\CloudAlloyDBAdmin;

class IntegerRestrictions extends \Google\Model
{
  
  public $maxValue;
  
  public $minValue;

  
  public function setMaxValue($maxValue)
  {
    $this->maxValue = $maxValue;
  }
  
  public function getMaxValue()
  {
    return $this->maxValue;
  }
  
  public function setMinValue($minValue)
  {
    $this->minValue = $minValue;
  }
  
  public function getMinValue()
  {
    return $this->minValue;
  }
}


class_alias(IntegerRestrictions::class, 'Google_Service_CloudAlloyDBAdmin_IntegerRestrictions');
