<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpAppconnectorsV1alphaNotificationConfig extends \Google\Model
{
  protected $pubsubNotificationType = GoogleCloudBeyondcorpAppconnectorsV1alphaNotificationConfigCloudPubSubNotificationConfig::class;
  protected $pubsubNotificationDataType = '';
  
  protected $pubsubNotification;

  
  public function setPubsubNotification(GoogleCloudBeyondcorpAppconnectorsV1alphaNotificationConfigCloudPubSubNotificationConfig $pubsubNotification)
  {
    $this->pubsubNotification = $pubsubNotification;
  }
  
  public function getPubsubNotification()
  {
    return $this->pubsubNotification;
  }
}


class_alias(GoogleCloudBeyondcorpAppconnectorsV1alphaNotificationConfig::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpAppconnectorsV1alphaNotificationConfig');
