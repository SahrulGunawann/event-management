<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1alpha1ChannelPartnerEvent extends \Google\Model
{
  
  public const EVENT_TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const EVENT_TYPE_LINK_STATE_CHANGED = 'LINK_STATE_CHANGED';
  
  public const EVENT_TYPE_PARTNER_ADVANTAGE_INFO_CHANGED = 'PARTNER_ADVANTAGE_INFO_CHANGED';
  
  public $channelPartner;
  
  public $eventType;

  
  public function setChannelPartner($channelPartner)
  {
    $this->channelPartner = $channelPartner;
  }
  
  public function getChannelPartner()
  {
    return $this->channelPartner;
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


class_alias(GoogleCloudChannelV1alpha1ChannelPartnerEvent::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1alpha1ChannelPartnerEvent');
