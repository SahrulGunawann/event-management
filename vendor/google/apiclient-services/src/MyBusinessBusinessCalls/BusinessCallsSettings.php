<?php


namespace Google\Service\MyBusinessBusinessCalls;

class BusinessCallsSettings extends \Google\Model
{
  
  public $callsState;
  
  public $consentTime;
  
  public $name;

  
  public function setCallsState($callsState)
  {
    $this->callsState = $callsState;
  }
  
  public function getCallsState()
  {
    return $this->callsState;
  }
  
  public function setConsentTime($consentTime)
  {
    $this->consentTime = $consentTime;
  }
  
  public function getConsentTime()
  {
    return $this->consentTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(BusinessCallsSettings::class, 'Google_Service_MyBusinessBusinessCalls_BusinessCallsSettings');
