<?php


namespace Google\Service\CloudHealthcare;

class ConsentAccessorScope extends \Google\Model
{
  
  public $actor;
  
  public $environment;
  
  public $purpose;

  
  public function setActor($actor)
  {
    $this->actor = $actor;
  }
  
  public function getActor()
  {
    return $this->actor;
  }
  
  public function setEnvironment($environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
  
  public function setPurpose($purpose)
  {
    $this->purpose = $purpose;
  }
  
  public function getPurpose()
  {
    return $this->purpose;
  }
}


class_alias(ConsentAccessorScope::class, 'Google_Service_CloudHealthcare_ConsentAccessorScope');
