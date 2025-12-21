<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1SubscriberEvent extends \Google\Model
{
  protected $customerEventType = GoogleCloudChannelV1CustomerEvent::class;
  protected $customerEventDataType = '';
  protected $entitlementEventType = GoogleCloudChannelV1EntitlementEvent::class;
  protected $entitlementEventDataType = '';

  
  public function setCustomerEvent(GoogleCloudChannelV1CustomerEvent $customerEvent)
  {
    $this->customerEvent = $customerEvent;
  }
  
  public function getCustomerEvent()
  {
    return $this->customerEvent;
  }
  
  public function setEntitlementEvent(GoogleCloudChannelV1EntitlementEvent $entitlementEvent)
  {
    $this->entitlementEvent = $entitlementEvent;
  }
  
  public function getEntitlementEvent()
  {
    return $this->entitlementEvent;
  }
}


class_alias(GoogleCloudChannelV1SubscriberEvent::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1SubscriberEvent');
