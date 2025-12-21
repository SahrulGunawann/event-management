<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1UnregisterSubscriberResponse extends \Google\Model
{
  
  public $topic;

  
  public function setTopic($topic)
  {
    $this->topic = $topic;
  }
  
  public function getTopic()
  {
    return $this->topic;
  }
}


class_alias(GoogleCloudChannelV1UnregisterSubscriberResponse::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1UnregisterSubscriberResponse');
