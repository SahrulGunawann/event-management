<?php


namespace Google\Service\BeyondCorp;

class CloudPubSubNotificationConfig extends \Google\Model
{
  
  public $pubsubSubscription;

  
  public function setPubsubSubscription($pubsubSubscription)
  {
    $this->pubsubSubscription = $pubsubSubscription;
  }
  
  public function getPubsubSubscription()
  {
    return $this->pubsubSubscription;
  }
}


class_alias(CloudPubSubNotificationConfig::class, 'Google_Service_BeyondCorp_CloudPubSubNotificationConfig');
