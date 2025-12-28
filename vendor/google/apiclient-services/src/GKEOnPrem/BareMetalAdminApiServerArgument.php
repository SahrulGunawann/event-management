<?php


namespace Google\Service\GKEOnPrem;

class BareMetalAdminApiServerArgument extends \Google\Model
{
  
  public $argument;
  
  public $value;

  
  public function setArgument($argument)
  {
    $this->argument = $argument;
  }
  
  public function getArgument()
  {
    return $this->argument;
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


class_alias(BareMetalAdminApiServerArgument::class, 'Google_Service_GKEOnPrem_BareMetalAdminApiServerArgument');
