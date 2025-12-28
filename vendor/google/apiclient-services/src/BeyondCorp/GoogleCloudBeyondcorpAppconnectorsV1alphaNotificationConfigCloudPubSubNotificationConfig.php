<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpAppconnectorsV1alphaNotificationConfigCloudPubSubNotificationConfig extends \Google\Model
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


class_alias(GoogleCloudBeyondcorpAppconnectorsV1alphaNotificationConfigCloudPubSubNotificationConfig::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpAppconnectorsV1alphaNotificationConfigCloudPubSubNotificationConfig');
