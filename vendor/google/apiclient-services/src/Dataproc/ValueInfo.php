<?php


namespace Google\Service\Dataproc;

class ValueInfo extends \Google\Model
{
  
  public $annotation;
  
  public $overriddenValue;
  
  public $value;

  
  public function setAnnotation($annotation)
  {
    $this->annotation = $annotation;
  }
  
  public function getAnnotation()
  {
    return $this->annotation;
  }
  
  public function setOverriddenValue($overriddenValue)
  {
    $this->overriddenValue = $overriddenValue;
  }
  
  public function getOverriddenValue()
  {
    return $this->overriddenValue;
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


class_alias(ValueInfo::class, 'Google_Service_Dataproc_ValueInfo');
