<?php


namespace Google\Service\AndroidEnterprise;

class NotificationSet extends \Google\Collection
{
  protected $collection_key = 'notification';
  protected $notificationType = Notification::class;
  protected $notificationDataType = 'array';
  
  public $notificationSetId;

  
  public function setNotification($notification)
  {
    $this->notification = $notification;
  }
  
  public function getNotification()
  {
    return $this->notification;
  }
  
  public function setNotificationSetId($notificationSetId)
  {
    $this->notificationSetId = $notificationSetId;
  }
  
  public function getNotificationSetId()
  {
    return $this->notificationSetId;
  }
}


class_alias(NotificationSet::class, 'Google_Service_AndroidEnterprise_NotificationSet');
