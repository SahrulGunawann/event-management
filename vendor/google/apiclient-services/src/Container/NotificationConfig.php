<?php


namespace Google\Service\Container;

class NotificationConfig extends \Google\Model
{
  protected $pubsubType = PubSub::class;
  protected $pubsubDataType = '';

  
  public function setPubsub(PubSub $pubsub)
  {
    $this->pubsub = $pubsub;
  }
  
  public function getPubsub()
  {
    return $this->pubsub;
  }
}


class_alias(NotificationConfig::class, 'Google_Service_Container_NotificationConfig');
