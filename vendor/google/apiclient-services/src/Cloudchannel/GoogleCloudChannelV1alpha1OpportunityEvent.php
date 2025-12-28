<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1alpha1OpportunityEvent extends \Google\Model
{
  
  public const EVENT_TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const EVENT_TYPE_CREATED = 'CREATED';
  
  public const EVENT_TYPE_UPDATED = 'UPDATED';
  
  public const EVENT_TYPE_PARTNER_DETACHED = 'PARTNER_DETACHED';
  
  public $eventType;
  
  public $opportunity;
  
  public $partner;

  
  public function setEventType($eventType)
  {
    $this->eventType = $eventType;
  }
  
  public function getEventType()
  {
    return $this->eventType;
  }
  
  public function setOpportunity($opportunity)
  {
    $this->opportunity = $opportunity;
  }
  
  public function getOpportunity()
  {
    return $this->opportunity;
  }
  
  public function setPartner($partner)
  {
    $this->partner = $partner;
  }
  
  public function getPartner()
  {
    return $this->partner;
  }
}


class_alias(GoogleCloudChannelV1alpha1OpportunityEvent::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1alpha1OpportunityEvent');
