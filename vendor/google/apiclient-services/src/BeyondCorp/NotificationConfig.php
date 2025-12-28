<?php


namespace Google\Service\BeyondCorp;

class NotificationConfig extends \Google\Model
{
  protected $pubsubNotificationType = CloudPubSubNotificationConfig::class;
  protected $pubsubNotificationDataType = '';

  
  public function setPubsubNotification(CloudPubSubNotificationConfig $pubsubNotification)
  {
    $this->pubsubNotification = $pubsubNotification;
  }
  
  public function getPubsubNotification()
  {
    return $this->pubsubNotification;
  }
}


class_alias(NotificationConfig::class, 'Google_Service_BeyondCorp_NotificationConfig');
