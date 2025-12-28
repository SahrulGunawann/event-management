<?php


namespace Google\Service\AlertCenter;

class Settings extends \Google\Collection
{
  protected $collection_key = 'notifications';
  protected $notificationsType = Notification::class;
  protected $notificationsDataType = 'array';

  
  public function setNotifications($notifications)
  {
    $this->notifications = $notifications;
  }
  
  public function getNotifications()
  {
    return $this->notifications;
  }
}


class_alias(Settings::class, 'Google_Service_AlertCenter_Settings');
