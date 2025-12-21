<?php


namespace Google\Service\Monitoring;

class AlertStrategy extends \Google\Collection
{
  protected $collection_key = 'notificationPrompts';
  
  public $autoClose;
  protected $notificationChannelStrategyType = NotificationChannelStrategy::class;
  protected $notificationChannelStrategyDataType = 'array';
  
  public $notificationPrompts;
  protected $notificationRateLimitType = NotificationRateLimit::class;
  protected $notificationRateLimitDataType = '';

  
  public function setAutoClose($autoClose)
  {
    $this->autoClose = $autoClose;
  }
  
  public function getAutoClose()
  {
    return $this->autoClose;
  }
  
  public function setNotificationChannelStrategy($notificationChannelStrategy)
  {
    $this->notificationChannelStrategy = $notificationChannelStrategy;
  }
  
  public function getNotificationChannelStrategy()
  {
    return $this->notificationChannelStrategy;
  }
  
  public function setNotificationPrompts($notificationPrompts)
  {
    $this->notificationPrompts = $notificationPrompts;
  }
  
  public function getNotificationPrompts()
  {
    return $this->notificationPrompts;
  }
  
  public function setNotificationRateLimit(NotificationRateLimit $notificationRateLimit)
  {
    $this->notificationRateLimit = $notificationRateLimit;
  }
  
  public function getNotificationRateLimit()
  {
    return $this->notificationRateLimit;
  }
}


class_alias(AlertStrategy::class, 'Google_Service_Monitoring_AlertStrategy');
