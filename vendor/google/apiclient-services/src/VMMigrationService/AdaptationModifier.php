<?php


namespace Google\Service\VMMigrationService;

class AdaptationModifier extends \Google\Model
{
  
  public $modifier;
  
  public $value;

  
  public function setModifier($modifier)
  {
    $this->modifier = $modifier;
  }
  
  public function getModifier()
  {
    return $this->modifier;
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


class_alias(AdaptationModifier::class, 'Google_Service_VMMigrationService_AdaptationModifier');
