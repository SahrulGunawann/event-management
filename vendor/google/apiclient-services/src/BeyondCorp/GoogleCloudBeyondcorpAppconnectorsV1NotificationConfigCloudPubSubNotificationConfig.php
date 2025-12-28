<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpAppconnectorsV1NotificationConfigCloudPubSubNotificationConfig extends \Google\Model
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


class_alias(GoogleCloudBeyondcorpAppconnectorsV1NotificationConfigCloudPubSubNotificationConfig::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpAppconnectorsV1NotificationConfigCloudPubSubNotificationConfig');
