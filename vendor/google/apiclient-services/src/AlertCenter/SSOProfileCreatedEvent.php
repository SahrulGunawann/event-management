<?php


namespace Google\Service\AlertCenter;

class SSOProfileCreatedEvent extends \Google\Model
{
  
  public $inboundSsoProfileName;

  
  public function setInboundSsoProfileName($inboundSsoProfileName)
  {
    $this->inboundSsoProfileName = $inboundSsoProfileName;
  }
  
  public function getInboundSsoProfileName()
  {
    return $this->inboundSsoProfileName;
  }
}


class_alias(SSOProfileCreatedEvent::class, 'Google_Service_AlertCenter_SSOProfileCreatedEvent');
