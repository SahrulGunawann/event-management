<?php


namespace Google\Service\Walletobjects;

class Notifications extends \Google\Model
{
  protected $expiryNotificationType = ExpiryNotification::class;
  protected $expiryNotificationDataType = '';
  protected $upcomingNotificationType = UpcomingNotification::class;
  protected $upcomingNotificationDataType = '';

  
  public function setExpiryNotification(ExpiryNotification $expiryNotification)
  {
    $this->expiryNotification = $expiryNotification;
  }
  
  public function getExpiryNotification()
  {
    return $this->expiryNotification;
  }
  
  public function setUpcomingNotification(UpcomingNotification $upcomingNotification)
  {
    $this->upcomingNotification = $upcomingNotification;
  }
  
  public function getUpcomingNotification()
  {
    return $this->upcomingNotification;
  }
}


class_alias(Notifications::class, 'Google_Service_Walletobjects_Notifications');
