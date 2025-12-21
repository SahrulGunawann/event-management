<?php


namespace Google\Service\AlertCenter;

class SSOProfileDeletedEvent extends \Google\Model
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


class_alias(SSOProfileDeletedEvent::class, 'Google_Service_AlertCenter_SSOProfileDeletedEvent');
