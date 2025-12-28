<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpAppconnectorsV1NotificationConfig extends \Google\Model
{
  protected $pubsubNotificationType = GoogleCloudBeyondcorpAppconnectorsV1NotificationConfigCloudPubSubNotificationConfig::class;
  protected $pubsubNotificationDataType = '';

  
  public function setPubsubNotification(GoogleCloudBeyondcorpAppconnectorsV1NotificationConfigCloudPubSubNotificationConfig $pubsubNotification)
  {
    $this->pubsubNotification = $pubsubNotification;
  }
  
  public function getPubsubNotification()
  {
    return $this->pubsubNotification;
  }
}


class_alias(GoogleCloudBeyondcorpAppconnectorsV1NotificationConfig::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpAppconnectorsV1NotificationConfig');
