<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonCustomParameter extends \Google\Model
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


class_alias(GoogleAdsSearchads360V0CommonCustomParameter::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonCustomParameter');
