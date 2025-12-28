<?php


namespace Google\Service\Monitoring;

class NotificationChannelStrategy extends \Google\Collection
{
  protected $collection_key = 'notificationChannelNames';
  
  public $notificationChannelNames;
  
  public $renotifyInterval;

  
  public function setNotificationChannelNames($notificationChannelNames)
  {
    $this->notificationChannelNames = $notificationChannelNames;
  }
  
  public function getNotificationChannelNames()
  {
    return $this->notificationChannelNames;
  }
  
  public function setRenotifyInterval($renotifyInterval)
  {
    $this->renotifyInterval = $renotifyInterval;
  }
  
  public function getRenotifyInterval()
  {
    return $this->renotifyInterval;
  }
}


class_alias(NotificationChannelStrategy::class, 'Google_Service_Monitoring_NotificationChannelStrategy');
