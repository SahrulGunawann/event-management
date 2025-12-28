<?php


namespace Google\Service\CloudFunctions;

class EventFilter extends \Google\Model
{
  
  public $attribute;
  
  public $operator;
  
  public $value;

  
  public function setAttribute($attribute)
  {
    $this->attribute = $attribute;
  }
  
  public function getAttribute()
  {
    return $this->attribute;
  }
  
  public function setOperator($operator)
  {
    $this->operator = $operator;
  }
  
  public function getOperator()
  {
    return $this->operator;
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


class_alias(EventFilter::class, 'Google_Service_CloudFunctions_EventFilter');
