<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1alpha1SubscriberEvent extends \Google\Model
{
  protected $channelPartnerEventType = GoogleCloudChannelV1alpha1ChannelPartnerEvent::class;
  protected $channelPartnerEventDataType = '';
  protected $customerEventType = GoogleCloudChannelV1alpha1CustomerEvent::class;
  protected $customerEventDataType = '';
  protected $entitlementEventType = GoogleCloudChannelV1alpha1EntitlementEvent::class;
  protected $entitlementEventDataType = '';
  protected $opportunityEventType = GoogleCloudChannelV1alpha1OpportunityEvent::class;
  protected $opportunityEventDataType = '';

  
  public function setChannelPartnerEvent(GoogleCloudChannelV1alpha1ChannelPartnerEvent $channelPartnerEvent)
  {
    $this->channelPartnerEvent = $channelPartnerEvent;
  }
  
  public function getChannelPartnerEvent()
  {
    return $this->channelPartnerEvent;
  }
  
  public function setCustomerEvent(GoogleCloudChannelV1alpha1CustomerEvent $customerEvent)
  {
    $this->customerEvent = $customerEvent;
  }
  
  public function getCustomerEvent()
  {
    return $this->customerEvent;
  }
  
  public function setEntitlementEvent(GoogleCloudChannelV1alpha1EntitlementEvent $entitlementEvent)
  {
    $this->entitlementEvent = $entitlementEvent;
  }
  
  public function getEntitlementEvent()
  {
    return $this->entitlementEvent;
  }
  
  public function setOpportunityEvent(GoogleCloudChannelV1alpha1OpportunityEvent $opportunityEvent)
  {
    $this->opportunityEvent = $opportunityEvent;
  }
  
  public function getOpportunityEvent()
  {
    return $this->opportunityEvent;
  }
}


class_alias(GoogleCloudChannelV1alpha1SubscriberEvent::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1alpha1SubscriberEvent');
