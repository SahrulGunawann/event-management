<?php


namespace Google\Service\GKEHub;

class PolicyControllerToleration extends \Google\Model
{
  
  public $effect;
  
  public $key;
  
  public $operator;
  
  public $value;

  
  public function setEffect($effect)
  {
    $this->effect = $effect;
  }
  
  public function getEffect()
  {
    return $this->effect;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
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


class_alias(PolicyControllerToleration::class, 'Google_Service_GKEHub_PolicyControllerToleration');
