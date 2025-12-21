<?php


namespace Google\Service\Container;

class NodeTaint extends \Google\Model
{
  
  public const EFFECT_EFFECT_UNSPECIFIED = 'EFFECT_UNSPECIFIED';
  
  public const EFFECT_NO_SCHEDULE = 'NO_SCHEDULE';
  
  public const EFFECT_PREFER_NO_SCHEDULE = 'PREFER_NO_SCHEDULE';
  
  public const EFFECT_NO_EXECUTE = 'NO_EXECUTE';
  
  public $effect;
  
  public $key;
  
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
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(NodeTaint::class, 'Google_Service_Container_NodeTaint');
