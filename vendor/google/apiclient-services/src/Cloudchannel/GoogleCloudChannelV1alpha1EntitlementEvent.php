<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1alpha1EntitlementEvent extends \Google\Model
{
  
  public const EVENT_TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const EVENT_TYPE_CREATED = 'CREATED';
  
  public const EVENT_TYPE_PRICE_PLAN_SWITCHED = 'PRICE_PLAN_SWITCHED';
  
  public const EVENT_TYPE_COMMITMENT_CHANGED = 'COMMITMENT_CHANGED';
  
  public const EVENT_TYPE_RENEWED = 'RENEWED';
  
  public const EVENT_TYPE_SUSPENDED = 'SUSPENDED';
  
  public const EVENT_TYPE_ACTIVATED = 'ACTIVATED';
  
  public const EVENT_TYPE_CANCELLED = 'CANCELLED';
  
  public const EVENT_TYPE_SKU_CHANGED = 'SKU_CHANGED';
  
  public const EVENT_TYPE_RENEWAL_SETTING_CHANGED = 'RENEWAL_SETTING_CHANGED';
  
  public const EVENT_TYPE_PAID_SERVICE_STARTED = 'PAID_SERVICE_STARTED';
  
  public const EVENT_TYPE_LICENSE_ASSIGNMENT_CHANGED = 'LICENSE_ASSIGNMENT_CHANGED';
  
  public const EVENT_TYPE_LICENSE_CAP_CHANGED = 'LICENSE_CAP_CHANGED';
  
  public $entitlement;
  
  public $eventType;

  
  public function setEntitlement($entitlement)
  {
    $this->entitlement = $entitlement;
  }
  
  public function getEntitlement()
  {
    return $this->entitlement;
  }
  
  public function setEventType($eventType)
  {
    $this->eventType = $eventType;
  }
  
  public function getEventType()
  {
    return $this->eventType;
  }
}


class_alias(GoogleCloudChannelV1alpha1EntitlementEvent::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1alpha1EntitlementEvent');
