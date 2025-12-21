<?php


namespace Google\Service\AlertCenter;

class SSOProfileUpdatedEvent extends \Google\Model
{
  
  public $inboundSsoProfileChanges;
  
  public $inboundSsoProfileName;

  
  public function setInboundSsoProfileChanges($inboundSsoProfileChanges)
  {
    $this->inboundSsoProfileChanges = $inboundSsoProfileChanges;
  }
  
  public function getInboundSsoProfileChanges()
  {
    return $this->inboundSsoProfileChanges;
  }
  
  public function setInboundSsoProfileName($inboundSsoProfileName)
  {
    $this->inboundSsoProfileName = $inboundSsoProfileName;
  }
  
  public function getInboundSsoProfileName()
  {
    return $this->inboundSsoProfileName;
  }
}


class_alias(SSOProfileUpdatedEvent::class, 'Google_Service_AlertCenter_SSOProfileUpdatedEvent');
